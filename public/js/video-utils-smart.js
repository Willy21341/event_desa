/**
 * Video Utility Functions dengan Smart Fallback
 * Handles YouTube video embedding dengan deteksi embed restrictions
 */

/**
 * Extract YouTube video ID from various URL formats
 */
function extractYouTubeVideoId(url) {
    if (!url) return null;

    // youtu.be/VIDEO_ID format
    const youtuBeMatch = url.match(/youtu\.be\/([^?&\n]+)/);
    if (youtuBeMatch) {
        return youtuBeMatch[1].split("&")[0].split("?")[0];
    }

    // youtube.com/watch?v=VIDEO_ID format
    const youtubeMatch = url.match(/[?&]v=([^?&\n]+)/);
    if (youtubeMatch) {
        return youtubeMatch[1].split("&")[0].split("?")[0];
    }

    // youtube.com/embed/VIDEO_ID format
    const embedMatch = url.match(/embed\/([^?&\n]+)/);
    if (embedMatch) {
        return embedMatch[1].split("&")[0].split("?")[0];
    }

    return null;
}

/**
 * Generate different embed URL attempts
 */
function generateEmbedUrls(videoId) {
    return [
        // Standard with minimal params
        `https://www.youtube.com/embed/${videoId}?rel=0&modestbranding=1`,
        // NoCoookies domain
        `https://www.youtube-nocookie.com/embed/${videoId}?rel=0`,
        // With origin parameter
        `https://www.youtube.com/embed/${videoId}?rel=0&origin=${encodeURIComponent(
            window.location.origin
        )}`,
        // Maximum compatibility
        `https://www.youtube-nocookie.com/embed/${videoId}?controls=1&fs=0&rel=0&disablekb=1`,
        // Basic fallback
        `https://www.youtube.com/embed/${videoId}`,
    ];
}

/**
 * Create thumbnail fallback when embed fails
 */
function createThumbnailFallback(videoId, title, originalUrl) {
    const thumbnailUrl = `https://i.ytimg.com/vi/${videoId}/hqdefault.jpg`;
    const watchUrl = `https://www.youtube.com/watch?v=${videoId}`;

    return `
        <div class="youtube-embed-fallback" style="
            position: relative;
            width: 100%;
            height: 100%;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 8px;
            overflow: hidden;
        " onclick="window.open('${watchUrl}', '_blank')">
            <img src="${thumbnailUrl}" style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                opacity: 0.8;
            " alt="${title}" />
            <div style="
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0,0,0,0.8);
                color: white;
                padding: 15px 20px;
                border-radius: 10px;
                text-align: center;
                backdrop-filter: blur(5px);
            ">
                <div style="font-size: 24px; margin-bottom: 8px;">▶️</div>
                <div style="font-weight: bold; margin-bottom: 5px;">Video tidak dapat di-embed</div>
                <div style="font-size: 14px; opacity: 0.9;">Klik untuk menonton di YouTube</div>
            </div>
        </div>
    `;
}

/**
 * Smart embed with automatic fallback
 */
function smartEmbedVideo(iframe, videoId, title, originalUrl) {
    const embedUrls = generateEmbedUrls(videoId);
    let currentAttempt = 0;
    let embedSuccessful = false;

    function tryNextEmbed() {
        if (currentAttempt >= embedUrls.length) {
            // All embed attempts failed, show thumbnail fallback
            console.log("All embed methods failed, showing thumbnail fallback");
            iframe.style.display = "none";
            iframe.insertAdjacentHTML(
                "afterend",
                createThumbnailFallback(videoId, title, originalUrl)
            );
            return;
        }

        const currentUrl = embedUrls[currentAttempt];
        console.log(
            `Attempting embed ${currentAttempt + 1}/${
                embedUrls.length
            }: ${currentUrl}`
        );

        // Set up error handler for this attempt
        iframe.onerror = function () {
            console.log(`Embed attempt ${currentAttempt + 1} failed`);
            currentAttempt++;
            setTimeout(tryNextEmbed, 500); // Small delay before next attempt
        };

        // Set up load handler to detect embed restrictions
        iframe.onload = function () {
            setTimeout(() => {
                // Check if iframe is showing "Video unavailable" or similar
                try {
                    // We can't access iframe content due to CORS, but successful load usually means working embed
                    if (!embedSuccessful) {
                        embedSuccessful = true;
                        console.log(
                            `Embed successful with method ${currentAttempt + 1}`
                        );
                    }
                } catch (e) {
                    // CORS error is normal and indicates successful embed
                    if (!embedSuccessful) {
                        embedSuccessful = true;
                        console.log(
                            `Embed successful with method ${
                                currentAttempt + 1
                            } (CORS blocked)`
                        );
                    }
                }
            }, 1000);
        };

        // Try the current URL
        iframe.src = currentUrl;

        // Set up timeout for this attempt
        setTimeout(() => {
            if (!embedSuccessful && currentAttempt < embedUrls.length) {
                console.log(
                    `Embed attempt ${
                        currentAttempt + 1
                    } timeout, trying next method`
                );
                currentAttempt++;
                tryNextEmbed();
            }
        }, 3000);
    }

    // Start the embedding process
    tryNextEmbed();
}

/**
 * Open video in modal with smart embedding
 */
function openVideoModal(youtubeUrl, title) {
    console.log("Opening video modal for URL:", youtubeUrl);

    const videoId = extractYouTubeVideoId(youtubeUrl);
    console.log("Extracted video ID:", videoId);

    if (videoId) {
        const videoFrame = document.getElementById("videoFrame");
        const modalLabel = document.getElementById("videoModalLabel");

        if (videoFrame) {
            // Clear previous content
            videoFrame.src = "";
            videoFrame.style.display = "block";

            // Remove any previous fallback content
            const existingFallback = videoFrame.parentNode.querySelector(
                ".youtube-embed-fallback"
            );
            if (existingFallback) {
                existingFallback.remove();
            }

            // Set title
            if (modalLabel) {
                modalLabel.textContent = title;
            }

            // Start smart embedding
            setTimeout(() => {
                smartEmbedVideo(videoFrame, videoId, title, youtubeUrl);
            }, 100);
        }

        // Show modal
        if (typeof bootstrap !== "undefined") {
            const modal = new bootstrap.Modal(
                document.getElementById("videoModal")
            );
            modal.show();
        } else if (typeof $ !== "undefined") {
            $("#videoModal").modal("show");
        }
    } else {
        console.error("Could not extract video ID from URL:", youtubeUrl);
        alert("Tidak dapat memuat video. URL tidak valid.");
    }
}

/**
 * Close video modal and cleanup
 */
function closeVideoModal() {
    const videoFrame = document.getElementById("videoFrame");
    if (videoFrame) {
        videoFrame.src = "";
        videoFrame.onerror = null;
        videoFrame.onload = null;
        videoFrame.style.display = "block";

        // Remove any fallback content
        const existingFallback = videoFrame.parentNode.querySelector(
            ".youtube-embed-fallback"
        );
        if (existingFallback) {
            existingFallback.remove();
        }
    }
}

// Auto-setup modal close handlers when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
    const videoModal = document.getElementById("videoModal");
    if (videoModal) {
        // Bootstrap 5 event
        videoModal.addEventListener("hidden.bs.modal", closeVideoModal);

        // Bootstrap 4/jQuery event
        if (typeof $ !== "undefined") {
            $("#videoModal").on("hidden.bs.modal", closeVideoModal);
        }
    }
});
