/**
 * Enhanced QR Scanner Helper Library
 * Provides unified scanner functionality across all scanner pages
 */
class QrScannerHelper {
    constructor(options = {}) {
        // Configuration with default values
        this.config = {
            elementId: "qr-reader",
            fps: 10,
            qrbox: { width: 250, height: 250 },
            rememberLastUsedCamera: true,
            showTorchButtonIfSupported: true,
            formatsToSupport: [0], // Default QR_CODE format (0)
            scannerErrorElementId: "qr-scanner-error",
            startButtonId: "start-scanner",
            stopButtonId: "stop-scanner",
            resultElementId: "qr-result",
            resultContentElementId: "result-content",
            ...options,
        };

        // Scanner instance
        this.scanner = null;

        // DOM elements
        this.elements = {};

        // Loading state
        this.libraryLoaded = false;

        // Verificar imediatamente se a biblioteca está disponível
        this.libraryLoaded = typeof Html5QrcodeScanner === "function";

        // Enable start button immediately if library is loaded
        const startBtn = document.getElementById(this.config.startButtonId);
        if (startBtn) {
            startBtn.disabled = !this.libraryLoaded;
            console.log(
                "Start button enabled status:",
                !this.libraryLoaded ? "disabled" : "enabled"
            );
        }

        if (!this.libraryLoaded) {
            this.loadLibrary();
        }
    }

    /**
     * Load the QR code library if it's not available
     */
    loadLibrary() {
        console.log("Attempting to load QR library");
        const script = document.createElement("script");
        script.src = "https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js";
        script.onload = () => {
            console.log("QR library loaded successfully");
            this.libraryLoaded = true;
            const startBtn = document.getElementById(this.config.startButtonId);
            if (startBtn) startBtn.disabled = false;
        };
        script.onerror = (error) => {
            console.error("Failed to load QR library:", error);
            this.displayLibraryError(
                "Failed to load the QR scanner library. Please try refreshing the page."
            );
        };
        document.head.appendChild(script);
    }

    /**
     * Check if the QR library is loaded and available
     * @returns {boolean} True if library is loaded
     */
    isLibraryLoaded() {
        // Check for both existence of the class and that it's a function
        return typeof Html5QrcodeScanner === "function";
    }

    /**
     * Create an error element or return existing one
     * @returns {HTMLElement} The error element
     * @private
     */
    _getOrCreateErrorElement() {
        // Try to find the error element
        let errorDiv = document.getElementById(
            this.config.scannerErrorElementId
        );

        // Create the error element if it doesn't exist
        if (!errorDiv) {
            errorDiv = document.createElement("div");
            errorDiv.id = this.config.scannerErrorElementId;
            errorDiv.className = "alert alert-danger";
            errorDiv.style.display = "none";

            // Try to find the best place to insert the error message
            const cardBody = document.querySelector(".card-body");
            if (cardBody) {
                // Insert at the beginning of the first card-body
                cardBody.insertBefore(errorDiv, cardBody.firstChild);
            } else {
                // Fallback to adding after the first heading we can find
                const heading = document.querySelector("h4, h5, h3");
                if (heading && heading.parentNode) {
                    heading.parentNode.insertBefore(
                        errorDiv,
                        heading.nextSibling
                    );
                }
            }
        }

        return errorDiv;
    }

    /**
     * Initialize the scanner with DOM elements
     */
    init() {
        try {
            // Cache DOM elements
            this.elements = {
                scannerContainer: document.getElementById(
                    this.config.elementId
                ),
                startBtn: document.getElementById(this.config.startButtonId),
                stopBtn: document.getElementById(this.config.stopButtonId),
                resultDiv: document.getElementById(this.config.resultElementId),
                resultContent: document.getElementById(
                    this.config.resultContentElementId
                ),
                errorDiv: this._getOrCreateErrorElement(),
            };

            // Check library status with delay to ensure all scripts had a chance to load
            setTimeout(() => {
                this.libraryLoaded = this.isLibraryLoaded();
                if (!this.libraryLoaded) {
                    this.loadLibrary();
                } else {
                    console.log("QR Scanner library loaded successfully!");
                    if (this.elements.errorDiv)
                        this.elements.errorDiv.style.display = "none";
                    if (this.elements.startBtn)
                        this.elements.startBtn.disabled = false;
                }

                // Always setup direct event listeners to ensure button works
                this._setupDirectEventListeners();
            }, 1000);

            // Set up regular event listeners
            this._setupEventListeners();

            return this;
        } catch (error) {
            console.error("Error initializing QR Scanner Helper:", error);
            // Set up direct event listeners as fallback
            this._setupDirectEventListeners();
            return this;
        }
    }

    /**
     * Set up direct event listeners as fallback when class fails
     * @private
     */
    _setupDirectEventListeners() {
        const startBtn = document.getElementById(this.config.startButtonId);
        const stopBtn = document.getElementById(this.config.stopButtonId);

        if (startBtn) {
            // Make sure button is enabled if library is available
            if (this.isLibraryLoaded()) {
                startBtn.disabled = false;
            }

            console.log("Setting up direct event listener for start button");

            // Remove any existing event listeners to prevent duplicates
            const newStartBtn = startBtn.cloneNode(true);
            if (startBtn.parentNode) {
                startBtn.parentNode.replaceChild(newStartBtn, startBtn);
            }

            // Add direct event listener to the clean button
            newStartBtn.addEventListener("click", (e) => {
                console.log("Start scanner button clicked!");
                e.preventDefault();

                // If our helper is working, use it
                if (this.libraryLoaded) {
                    this.startScanner();
                    return;
                }

                // Direct implementation as fallback
                try {
                    // Check library availability directly
                    if (typeof Html5QrcodeScanner !== "function") {
                        console.error("HTML5QrcodeScanner is not available");
                        this.loadLibrary();
                        return;
                    }

                    console.log("Creating scanner instance");

                    // Hide start button and show stop button
                    newStartBtn.style.display = "none";
                    if (stopBtn) stopBtn.style.display = "block";

                    // Clear QR reader element first
                    const qrReaderElement = document.getElementById(
                        this.config.elementId
                    );
                    if (qrReaderElement) {
                        qrReaderElement.innerHTML = "";
                    }

                    try {
                        // Create scanner instance directly
                        const scanner = new Html5QrcodeScanner(
                            this.config.elementId,
                            {
                                fps: 10,
                                qrbox: { width: 250, height: 250 },
                                rememberLastUsedCamera: true,
                                showTorchButtonIfSupported: true,
                            },
                            false
                        );

                        // Store scanner instance
                        this.scanner = scanner;
                        window.currentScanner = scanner; // Store globally for emergency access

                        // Simple success handler
                        const onScanSuccess = (decodedText) => {
                            console.log("Direct scanner success:", decodedText);
                            if (stopBtn) stopBtn.click();

                            // Use the config callback if available
                            if (
                                this.config.onScanComplete &&
                                typeof this.config.onScanComplete === "function"
                            ) {
                                this.config.onScanComplete(decodedText, null);
                            }
                        };

                        // Render scanner
                        console.log("Rendering scanner");
                        scanner.render(onScanSuccess, (error) => {
                            // Don't display every scan error
                            console.log("Scan error:", error);
                        });
                    } catch (err) {
                        console.error("Error creating scanner instance:", err);
                        throw err;
                    }
                } catch (error) {
                    console.error(
                        "Error in direct scanner initialization:",
                        error
                    );
                    this.displayLibraryError(
                        "Failed to start QR scanner: " + error.message
                    );
                    if (newStartBtn) newStartBtn.style.display = "block";
                    if (stopBtn) stopBtn.style.display = "none";
                }
            });
        } else {
            console.error("Start scanner button not found!");
        }

        // Add direct stop button listener
        if (stopBtn) {
            // Clear any existing event listeners
            const newStopBtn = stopBtn.cloneNode(true);
            if (stopBtn.parentNode) {
                stopBtn.parentNode.replaceChild(newStopBtn, stopBtn);
            }

            newStopBtn.addEventListener("click", () => {
                try {
                    if (this.scanner) {
                        this.scanner.clear();
                        this.scanner = null;
                    }

                    if (window.currentScanner) {
                        window.currentScanner.clear();
                        window.currentScanner = null;
                    }

                    const startBtn = document.getElementById(
                        this.config.startButtonId
                    );
                    if (startBtn) startBtn.style.display = "block";
                    newStopBtn.style.display = "none";
                } catch (error) {
                    console.error("Error stopping scanner:", error);
                }
            });
        }
    }

    /**
     * Set up event listeners for scanner buttons
     * @private
     */
    _setupEventListeners() {
        // Start scanner button
        if (this.elements.startBtn) {
            this.elements.startBtn.addEventListener("click", () => {
                this.startScanner();
            });
        }

        // Stop scanner button
        if (this.elements.stopBtn) {
            this.elements.stopBtn.addEventListener("click", () => {
                this.stopScanner();
            });
        }
    }

    /**
     * Start the QR code scanner
     */
    startScanner() {
        // Double check library before starting
        if (!this.isLibraryLoaded()) {
            this.loadLibrary();
            this.displayLibraryError(
                "A biblioteca do scanner QR está sendo carregada. Por favor, tente novamente em alguns segundos."
            );
            return;
        }

        // Get fresh references to buttons
        const startBtn = document.getElementById(this.config.startButtonId);
        const stopBtn = document.getElementById(this.config.stopButtonId);

        if (startBtn) startBtn.style.display = "none";
        if (stopBtn) stopBtn.style.display = "block";

        // Hide error message if any is showing
        const errorDiv = document.getElementById(
            this.config.scannerErrorElementId
        );
        if (errorDiv) errorDiv.style.display = "none";

        // Clear QR reader element first
        const qrReaderElement = document.getElementById(this.config.elementId);
        if (qrReaderElement) {
            qrReaderElement.innerHTML = "";
        }

        try {
            // Create scanner with configuration
            this.scanner = new Html5QrcodeScanner(
                this.config.elementId,
                {
                    fps: this.config.fps,
                    qrbox: this.config.qrbox,
                    rememberLastUsedCamera: this.config.rememberLastUsedCamera,
                    showTorchButtonIfSupported:
                        this.config.showTorchButtonIfSupported,
                    formatsToSupport: this.config.formatsToSupport,
                },
                /* verbose= */ false
            );

            // Store scanner for global access
            window.currentScanner = this.scanner;

            // Render scanner with callbacks
            this.scanner.render(
                this.onScanSuccess.bind(this),
                this.onScanError.bind(this)
            );
        } catch (error) {
            console.error("Error initializing scanner:", error);
            this.handleScannerError(error);
        }
    }

    /**
     * Stop the QR code scanner
     */
    stopScanner() {
        if (this.scanner) {
            try {
                this.scanner.clear();
            } catch (e) {
                console.error("Error stopping scanner:", e);
            }
            this.scanner = null;
        }

        // Get fresh references to buttons
        const startBtn = document.getElementById(this.config.startButtonId);
        const stopBtn = document.getElementById(this.config.stopButtonId);

        if (startBtn) startBtn.style.display = "block";
        if (stopBtn) stopBtn.style.display = "none";
    }

    /**
     * Handle successful QR code scan
     * @param {string} decodedText - The decoded QR code text
     * @param {object} decodedResult - The full decoded result
     */
    onScanSuccess(decodedText, decodedResult) {
        console.log("QR code scanned successfully:", decodedText);

        // Stop scanner after successful scan
        this.stopScanner();

        // Process scanned code if callback is provided
        if (
            this.config.onScanComplete &&
            typeof this.config.onScanComplete === "function"
        ) {
            console.log("Calling scan complete callback with:", decodedText);
            setTimeout(() => {
                this.config.onScanComplete(decodedText, decodedResult);
            }, 100); // Small delay to ensure UI updates first
        } else {
            console.warn("No onScanComplete callback provided");
        }
    }

    /**
     * Handle QR scanning errors
     * @param {string} errorMessage - Error message from scanner
     */
    onScanError(errorMessage) {
        console.error("QR Scan Error:", errorMessage);
        // We don't need to show errors for each scan attempt
    }

    /**
     * Handle scanner initialization errors
     * @param {Error} error - The error object
     */
    handleScannerError(error) {
        // Get fresh references to buttons
        const startBtn = document.getElementById(this.config.startButtonId);
        const stopBtn = document.getElementById(this.config.stopButtonId);

        if (startBtn) startBtn.style.display = "block";
        if (stopBtn) stopBtn.style.display = "none";

        const errorMessage =
            error.toString() || "Failed to initialize the QR scanner";
        this.displayLibraryError(errorMessage);
    }

    /**
     * Display an error message specifically about the QR library
     * @param {string} message - The error message to display
     */
    displayLibraryError(message) {
        console.error(message);

        // Get or create error element
        const errorDiv = this._getOrCreateErrorElement();
        if (!errorDiv) return;

        errorDiv.innerHTML = `
            <h5><i class="bi bi-exclamation-triangle"></i> QR Scanner Library Error</h5>
            <p>${message}</p>
            <hr>
            <p class="mb-0">Try these solutions:</p>
            <ul>
                <li>Make sure you're using a modern browser (Chrome, Firefox, Edge)</li>
                <li>Clear your browser cache and refresh the page</li>
                <li>Allow camera permissions when prompted</li>
                <li>Try a different device if available</li>
            </ul>
            <button class="btn btn-primary mt-2" onclick="location.reload()">Refresh Page</button>
        `;
        errorDiv.style.display = "block";

        // Don't disable the start button - we want users to be able to try again
        const startBtn = document.getElementById(this.config.startButtonId);
        if (startBtn) {
            startBtn.disabled = false;
        }
    }

    /**
     * Show a loading message in the result div
     * @param {string} message - Optional message to display
     */
    showLoading(message = "Processing...") {
        const resultDiv = document.getElementById(this.config.resultElementId);
        const resultContent = document.getElementById(
            this.config.resultContentElementId
        );

        if (!resultDiv || !resultContent) return;

        resultDiv.classList.remove("hidden");
        resultContent.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="spinner-border text-primary me-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h4 class="m-0">${message}</h4>
            </div>
        `;
    }

    /**
     * Show a success message in the result div
     * @param {string} content - HTML content to display
     */
    showSuccess(content) {
        const resultDiv = document.getElementById(this.config.resultElementId);
        const resultContent = document.getElementById(
            this.config.resultContentElementId
        );

        if (!resultDiv || !resultContent) return;

        resultDiv.classList.remove("hidden", "error-result");
        resultDiv.classList.add("success-result");
        resultContent.innerHTML = content;
    }

    /**
     * Show an error message in the result div
     * @param {string} content - HTML content to display
     */
    showResultError(content) {
        const resultDiv = document.getElementById(this.config.resultElementId);
        const resultContent = document.getElementById(
            this.config.resultContentElementId
        );

        if (!resultDiv || !resultContent) return;

        resultDiv.classList.remove("hidden", "success-result");
        resultDiv.classList.add("error-result");
        resultContent.innerHTML = content;
    }
}

/**
 * Helper functions for QR library loading detection
 */
// Global variable to track if any QR library loaded successfully
window.qrLibraryLoaded = false;

// Function to mark library as loaded
function markQrLibraryAsLoaded() {
    window.qrLibraryLoaded = true;
    console.log("QR library successfully loaded");
    // Dispatch an event that other scripts can listen for
    document.dispatchEvent(new CustomEvent("qrLibraryLoaded"));
}

// Error handler for script loading
function handleScriptError(scriptSrc) {
    console.error(`Failed to load QR library from: ${scriptSrc}`);
    // Dispatch an event for the failure from this source
    document.dispatchEvent(
        new CustomEvent("qrLibraryError", { detail: { source: scriptSrc } })
    );
}

// Format current time for display in tables
function formatTime(date) {
    return date.toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
    });
}
