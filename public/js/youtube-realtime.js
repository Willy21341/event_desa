/**
 * YouTube Real-time Data Manager
 * Automatically syncs video views, likes, and duration from YouTube API
 */
class YouTubeRealTimeManager {
    constructor(options = {}) {
        this.videoId = options.videoId;
        this.eventSlug = options.eventSlug;
        this.autoRefresh = options.autoRefresh !== false; // Default true
        this.refreshInterval = options.refreshInterval || 30000; // 30 seconds
        this.maxRetries = options.maxRetries || 3;
        this.currentRetries = 0;
        this.isRunning = false;
        this.intervalId = null;

        // DOM elements
        this.elements = {
            viewCount: document.querySelector(".video-view-count"),
            likeCount: document.querySelector(".video-like-count"),
            duration: document.querySelector(".video-duration"),
            lastUpdated: document.querySelector(".last-updated"),
            syncButton: document.querySelector(".sync-button"),
            loadingIndicator: document.querySelector(".sync-loading"),
        };

        this.init();
    }

    init() {
        console.log(
            "YouTube Real-time Manager initialized for video:",
            this.videoId
        );

        // Add manual sync button functionality
        if (this.elements.syncButton) {
            this.elements.syncButton.addEventListener("click", () => {
                this.manualSync();
            });
        }

        // Start auto-refresh if enabled
        if (this.autoRefresh) {
            this.startAutoRefresh();
        }

        // Initial data fetch
        this.fetchRealTimeData();
    }

    async fetchRealTimeData() {
        if (!this.videoId || !this.eventSlug) {
            console.error("Video ID or Event Slug not provided");
            return false;
        }

        try {
            this.showLoading();

            const response = await fetch(
                `/events/${this.eventSlug}/video-contest/video/${this.videoId}/real-time-data`,
                {
                    method: "GET",
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                }
            );

            const result = await response.json();

            if (result.success && result.data) {
                this.updateUI(result.data);
                this.currentRetries = 0; // Reset retry count on success

                console.log("Real-time data updated:", result.data);
                return true;
            } else {
                console.warn("Failed to fetch real-time data:", result.message);
                this.currentRetries++;
                return false;
            }
        } catch (error) {
            console.error("Error fetching real-time data:", error);
            this.currentRetries++;
            return false;
        } finally {
            this.hideLoading();
        }
    }

    async manualSync() {
        if (!this.videoId || !this.eventSlug) {
            console.error("Video ID or Event Slug not provided");
            return false;
        }

        try {
            this.showLoading();

            // Add CSRF token for POST request
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");

            const response = await fetch(
                `/events/${this.eventSlug}/video-contest/video/${this.videoId}/sync-data`,
                {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                    },
                }
            );

            const result = await response.json();

            if (result.success && result.data) {
                this.updateUI(result.data.new_data);
                this.showSyncSuccess(result.data.changes);

                console.log("Manual sync completed:", result.data);
                return true;
            } else {
                this.showSyncError(
                    result.message || "Gagal menyinkronisasi data"
                );
                return false;
            }
        } catch (error) {
            console.error("Error during manual sync:", error);
            this.showSyncError("Terjadi kesalahan saat menyinkronisasi");
            return false;
        } finally {
            this.hideLoading();
        }
    }

    updateUI(data) {
        // Update view count with animation
        if (this.elements.viewCount && data.view_count !== undefined) {
            this.animateNumber(this.elements.viewCount, data.view_count);
        }

        // Update like count with animation
        if (this.elements.likeCount && data.like_count !== undefined) {
            this.animateNumber(this.elements.likeCount, data.like_count);
        }

        // Update duration
        if (this.elements.duration && data.duration_formatted) {
            this.elements.duration.textContent = data.duration_formatted;
        }

        // Update last updated timestamp
        if (this.elements.lastUpdated) {
            const now = new Date();
            this.elements.lastUpdated.textContent = `Terakhir diperbarui: ${now.toLocaleTimeString(
                "id-ID"
            )}`;
            this.elements.lastUpdated.style.opacity = "1";
        }

        // Add flash effect to updated elements
        this.flashElement(this.elements.viewCount);
        this.flashElement(this.elements.likeCount);
    }

    animateNumber(element, newValue) {
        if (!element) return;

        const currentValue =
            parseInt(element.textContent.replace(/[^\d]/g, "")) || 0;
        const difference = newValue - currentValue;

        if (difference === 0) return;

        // Animate the number change
        const duration = 1000; // 1 second
        const steps = 20;
        const stepValue = difference / steps;
        const stepDuration = duration / steps;

        let currentStep = 0;
        const interval = setInterval(() => {
            currentStep++;
            const value = Math.round(currentValue + stepValue * currentStep);
            element.textContent = this.formatNumber(value);

            if (currentStep >= steps) {
                clearInterval(interval);
                element.textContent = this.formatNumber(newValue);
            }
        }, stepDuration);
    }

    formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + "M";
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + "K";
        }
        return num.toString();
    }

    flashElement(element) {
        if (!element) return;

        element.style.transition = "background-color 0.3s ease";
        element.style.backgroundColor = "#fbbf24"; // Yellow flash

        setTimeout(() => {
            element.style.backgroundColor = "";
        }, 300);
    }

    showLoading() {
        if (this.elements.loadingIndicator) {
            this.elements.loadingIndicator.style.display = "inline-block";
        }
        if (this.elements.syncButton) {
            this.elements.syncButton.disabled = true;
        }
    }

    hideLoading() {
        if (this.elements.loadingIndicator) {
            this.elements.loadingIndicator.style.display = "none";
        }
        if (this.elements.syncButton) {
            this.elements.syncButton.disabled = false;
        }
    }

    showSyncSuccess(changes) {
        if (changes && (changes.views_diff > 0 || changes.likes_diff > 0)) {
            const message = `✓ Data diperbarui! Views: +${changes.views_diff}, Likes: +${changes.likes_diff}`;
            this.showNotification(message, "success");
        }
    }

    showSyncError(message) {
        this.showNotification(`✗ ${message}`, "error");
    }

    showNotification(message, type = "info") {
        // Create or update notification element
        let notification = document.querySelector(".youtube-sync-notification");
        if (!notification) {
            notification = document.createElement("div");
            notification.className = "youtube-sync-notification";
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 16px;
                border-radius: 6px;
                color: white;
                font-weight: 500;
                z-index: 9999;
                transition: opacity 0.3s ease;
            `;
            document.body.appendChild(notification);
        }

        // Set type-specific styles
        const colors = {
            success: "#10b981",
            error: "#ef4444",
            info: "#3b82f6",
        };
        notification.style.backgroundColor = colors[type] || colors.info;
        notification.textContent = message;
        notification.style.opacity = "1";

        // Auto-hide after 3 seconds
        setTimeout(() => {
            notification.style.opacity = "0";
        }, 3000);
    }

    startAutoRefresh() {
        if (this.isRunning) return;

        this.isRunning = true;
        this.intervalId = setInterval(() => {
            // Stop if too many retries
            if (this.currentRetries >= this.maxRetries) {
                console.warn("Max retries reached, stopping auto-refresh");
                this.stopAutoRefresh();
                this.showNotification(
                    "Auto-refresh dihentikan karena terlalu banyak error",
                    "error"
                );
                return;
            }

            this.fetchRealTimeData();
        }, this.refreshInterval);

        console.log(
            `Auto-refresh started with ${this.refreshInterval / 1000}s interval`
        );
    }

    stopAutoRefresh() {
        if (this.intervalId) {
            clearInterval(this.intervalId);
            this.intervalId = null;
        }
        this.isRunning = false;
        console.log("Auto-refresh stopped");
    }

    destroy() {
        this.stopAutoRefresh();

        // Remove event listeners
        if (this.elements.syncButton) {
            this.elements.syncButton.removeEventListener(
                "click",
                this.manualSync
            );
        }

        // Remove notification if exists
        const notification = document.querySelector(
            ".youtube-sync-notification"
        );
        if (notification) {
            notification.remove();
        }

        console.log("YouTube Real-time Manager destroyed");
    }
}

// Auto-initialize if data attributes are present
document.addEventListener("DOMContentLoaded", function () {
    const videoElement = document.querySelector("[data-youtube-video-id]");
    const eventElement = document.querySelector("[data-event-slug]");

    if (videoElement && eventElement) {
        const videoId = videoElement.getAttribute("data-youtube-video-id");
        const eventSlug = eventElement.getAttribute("data-event-slug");

        if (videoId && eventSlug) {
            window.youtubeRealTimeManager = new YouTubeRealTimeManager({
                videoId: videoId,
                eventSlug: eventSlug,
                autoRefresh: true,
                refreshInterval: 30000, // 30 seconds
            });
        }
    }
});

// Export for manual usage
window.YouTubeRealTimeManager = YouTubeRealTimeManager;
