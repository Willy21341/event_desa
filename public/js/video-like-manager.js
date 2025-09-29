/**
 * Video Like System - Enhanced with Better Error Handling
 * This script improves the video like/unlike functionality
 */

class VideoLikeManager {
    constructor() {
        this.processing = new Set(); // Track which videos are being processed
        this.retryAttempts = new Map(); // Track retry attempts
        this.maxRetries = 3;
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        // Handle like button clicks
        document.addEventListener("click", (e) => {
            if (e.target.matches(".like-button, .like-button *")) {
                e.preventDefault();
                const button = e.target.closest(".like-button");
                if (button) {
                    this.handleLikeClick(button);
                }
            }
        });
    }

    async handleLikeClick(button) {
        const videoId = button.dataset.videoId;

        if (!videoId) {
            console.error("No video ID found on like button");
            return;
        }

        // Prevent multiple simultaneous requests for the same video
        if (this.processing.has(videoId)) {
            console.log("Like request already in progress for video", videoId);
            return;
        }

        try {
            this.processing.add(videoId);
            this.setButtonLoading(button, true);

            const response = await this.toggleLike(videoId);

            if (response.success) {
                this.updateLikeButton(
                    button,
                    response.liked,
                    response.like_count
                );
                this.showSuccessMessage(response.message);

                // Reset retry count on success
                this.retryAttempts.delete(videoId);
            } else {
                throw new Error(response.message || "Unknown error occurred");
            }
        } catch (error) {
            console.error("Error toggling like:", error);
            await this.handleLikeError(button, videoId, error);
        } finally {
            this.processing.delete(videoId);
            this.setButtonLoading(button, false);
        }
    }

    async toggleLike(videoId) {
        const response = await fetch(
            "/video-like/videos/" + videoId + "/toggle",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN":
                        document
                            .querySelector('meta[name="csrf-token"]')
                            ?.getAttribute("content") || "",
                    Accept: "application/json",
                },
                body: JSON.stringify({ video_id: videoId }),
            }
        );

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        return await response.json();
    }

    async handleLikeError(button, videoId, error) {
        const retryCount = this.retryAttempts.get(videoId) || 0;

        if (retryCount < this.maxRetries && this.shouldRetry(error)) {
            this.retryAttempts.set(videoId, retryCount + 1);
            console.log(
                `Retrying like request for video ${videoId} (attempt ${
                    retryCount + 1
                })`
            );

            // Wait a bit before retrying
            await this.delay(1000 * Math.pow(2, retryCount)); // Exponential backoff

            // Retry the request
            setTimeout(() => this.handleLikeClick(button), 100);
        } else {
            // Show error to user
            this.showErrorMessage(
                "Gagal memproses like. Silakan coba lagi nanti."
            );

            // Reset button state
            this.resetButtonState(button);
        }
    }

    shouldRetry(error) {
        // Retry on network errors or server errors, but not on client errors
        const message = error.message.toLowerCase();
        return (
            message.includes("network") ||
            message.includes("500") ||
            message.includes("502") ||
            message.includes("503") ||
            message.includes("504")
        );
    }

    setButtonLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.classList.add("loading");

            // Store original content
            if (!button.dataset.originalContent) {
                button.dataset.originalContent = button.innerHTML;
            }

            // Show loading state
            const icon = button.querySelector("i");
            if (icon) {
                icon.className = "fas fa-spinner fa-spin";
            }
        } else {
            button.disabled = false;
            button.classList.remove("loading");

            // Restore original content if available
            if (button.dataset.originalContent) {
                button.innerHTML = button.dataset.originalContent;
            }
        }
    }

    updateLikeButton(button, isLiked, likeCount) {
        // Update like count
        const countElement = button.querySelector(".like-count");
        if (countElement) {
            countElement.textContent = likeCount || 0;
        }

        // Update button state
        const icon = button.querySelector("i");
        if (icon) {
            if (isLiked) {
                icon.className = "fas fa-heart text-danger";
                button.classList.add("liked");
            } else {
                icon.className = "far fa-heart";
                button.classList.remove("liked");
            }
        }

        // Update aria label for accessibility
        button.setAttribute(
            "aria-label",
            isLiked ? "Unlike video" : "Like video"
        );
    }

    resetButtonState(button) {
        // Get current state from server
        const videoId = button.dataset.videoId;
        if (videoId) {
            fetch(`/video-like/videos/${videoId}/status`)
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        this.updateLikeButton(
                            button,
                            data.has_liked,
                            data.like_count
                        );
                    }
                })
                .catch((error) => {
                    console.error("Failed to refresh button state:", error);
                });
        }
    }

    showSuccessMessage(message) {
        if (typeof toastr !== "undefined") {
            toastr.success(message);
        } else {
            console.log("Success:", message);
        }
    }

    showErrorMessage(message) {
        if (typeof toastr !== "undefined") {
            toastr.error(message);
        } else {
            alert("Error: " + message);
        }
    }

    delay(ms) {
        return new Promise((resolve) => setTimeout(resolve, ms));
    }
}

// Initialize the like manager when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
    window.videoLikeManager = new VideoLikeManager();
    console.log("Video Like Manager initialized");
});

// Also provide global function for backwards compatibility
window.toggleVideoLike = function (videoId) {
    const button = document.querySelector(`[data-video-id="${videoId}"]`);
    if (button && window.videoLikeManager) {
        window.videoLikeManager.handleLikeClick(button);
    }
};
