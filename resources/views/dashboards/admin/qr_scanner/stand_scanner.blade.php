@extends('layouts.admin')

@section('title', 'Stand Booking QR Scanner')

@section('page-title', 'Stand Booking QR Scanner')

@section('head')
<!-- CSRF Token (Direct meta tag) -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- HTML5 QR Code Scanner Library (Direct import) -->
<script src="{{ asset('js/qrcode/html5-qrcode.min.js') }}"></script>

<script>
    // Make sure CSRF token is properly set for AJAX calls
    var csrfToken = '{{ csrf_token() }}';
    console.log("CSRF Token from inline variable:", csrfToken);
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
    #qr-reader {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }

    #qr-reader__status_span {
        text-align: center;
        margin: 10px 0;
        font-style: italic;
        color: #6c757d;
    }

    #qr-result {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 15px;
        margin-top: 20px;
    }

    .success-result {
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .error-result {
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    .hidden {
        display: none;
    }

    /* Add custom button style for extra visibility */
    .scanner-button {
        font-weight: bold !important;
        font-size: 1.1rem !important;
        padding: 12px 20px !important;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Stand Booking QR Scanner</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Stand Booking Verification</h5>
                        <p>Scan a stand booking QR code to verify the booking details. Alternatively, you can enter a
                            booking number manually.</p>
                        <p><strong>Booking Number Format:</strong> STAND-XXXXXXXX-XXXX or STD-XXXXXXXX-XXXX</p>
                        <p><small>Examples: STAND-20250618-ABC123, STD-20250618-XYZ456</small></p>
                    </div>

                    <div id="qr-scanner-error" class="alert alert-danger" style="display:none;"></div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Scan QR Code</h5>
                                </div>
                                <div class="card-body">
                                    <div id="qr-reader"></div>
                                    <div class="text-center mt-4">
                                        <button type="button" id="start-scanner" class="btn btn-primary btn-lg scanner-button pulse-button" onclick="startQRScanner()">
                                            <i class="bi bi-camera"></i> MULAI SCANNER
                                        </button>
                                        <button type="button" id="stop-scanner" class="btn btn-danger btn-lg scanner-button" style="display:none;" onclick="stopScannerManually()">
                                            <i class="bi bi-stop-circle"></i> STOP SCANNER
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Manual Entry</h5>
                                </div>
                                <div class="card-body">
                                    <form id="manual-check-in-form">
                                        <div class="mb-3">
                                            <label for="booking-number" class="form-label">Booking Number</label>
                                            <input type="text" class="form-control" id="booking-number"
                                                placeholder="Enter booking number (e.g., STAND-20250612-ABC123)">
                                        </div>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-box-arrow-in-right"></i> Verify Booking
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="qr-result" class="mt-4 hidden">
                        <div id="result-content"></div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Recent Scans</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="recent-scans">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Booking #</th>
                                            <th>Stand</th>
                                            <th>Event</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    // Global variables
    let qrScanner = null;
    let normalizedBookingNumber = '';

    // Function to start QR scanner
    function startQRScanner() {
        try {
            console.log("Starting scanner...");

            // Check if HTML5QrcodeScanner is available
            if (typeof Html5QrcodeScanner !== 'function') {
                showError("QR scanner library is not available. Please refresh the page.", false);
                return;
            }

            // Get buttons
            const startButton = document.getElementById('start-scanner');
            const stopButton = document.getElementById('stop-scanner');
            const qrReader = document.getElementById('qr-reader');

            // Update UI
            startButton.style.display = 'none';
            stopButton.style.display = 'inline-block';

            // Clear any previous scanner
            if (qrScanner) {
                try {
                    qrScanner.clear();
                    qrScanner = null;
                } catch (e) {
                    console.error("Error clearing previous scanner:", e);
                }
            }

            // Clear any results
            const resultDiv = document.getElementById('qr-result');
            if (resultDiv) resultDiv.classList.add('hidden');

            // Create scanner
            qrScanner = new Html5QrcodeScanner(
                "qr-reader", {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    },
                    rememberLastUsedCamera: true,
                    showTorchButtonIfSupported: true
                },
                false
            );

            // Success callback
            const onScanSuccess = (decodedText) => {
                console.log("QR Code scanned:", decodedText);

                // Stop scanner
                stopQRScanner();

                // Process the scanned code
                try {
                    // Clean up the code
                    let cleanText = decodedText.trim().replace(/["'\r\n\t]/g, '');

                    // Check if confirmation URL
                    if (isConfirmationUrl(cleanText)) {
                        console.log("Detected confirmation URL");
                        normalizedBookingNumber = 'confirmation';
                        processBooking('confirmation');
                        return;
                    }

                    // Extract and normalize booking number
                    const rawBookingNumber = cleanText.includes('/') ?
                        cleanText.substring(cleanText.lastIndexOf('/') + 1) :
                        cleanText;

                    const bookingNumber = normalizeStandBookingNumber(rawBookingNumber);
                    normalizedBookingNumber = bookingNumber;

                    // Process booking
                    processBooking(bookingNumber);
                } catch (error) {
                    console.error("Error processing QR code:", error);
                    showError("Failed to process QR code: " + error.message);
                }
            };

            // Render scanner
            qrScanner.render(onScanSuccess, (error) => {
                // Don't show every scan error
                console.log("QR scan error:", error);
            });

            console.log("Scanner started successfully!");

        } catch (error) {
            console.error("Error starting QR scanner:", error);
            showError("Failed to start scanner: " + error.message, false);

            // Reset buttons
            const startButton = document.getElementById('start-scanner');
            const stopButton = document.getElementById('stop-scanner');
            if (startButton) startButton.style.display = 'inline-block';
            if (stopButton) stopButton.style.display = 'none';
        }
    }

    // Function to stop QR scanner
    function stopScannerManually() {
        if (qrScanner) {
            try {
                qrScanner.clear();
                qrScanner = null;
                console.log("Scanner stopped");
            } catch (e) {
                console.error("Error stopping scanner:", e);
            }
        }

        // Update buttons
        const startButton = document.getElementById('start-scanner');
        const stopButton = document.getElementById('stop-scanner');
        if (startButton) startButton.style.display = 'inline-block';
        if (stopButton) stopButton.style.display = 'none';
    }

    // Function to stop QR scanner (alias for backward compatibility)
    function stopQRScanner() {
        stopScannerManually();
    }

    // Setup page when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM loaded - setting up event listeners");

        // Check if HTML5QrcodeScanner is available
        setTimeout(() => {
            if (typeof Html5QrcodeScanner !== 'function') {
                console.log("HTML5QrcodeScanner not found, adding script tag");
                const script = document.createElement('script');
                script.src = "{{ asset('js/qrcode/html5-qrcode.min.js') }}";
                document.head.appendChild(script);
            } else {
                console.log("HTML5QrcodeScanner is available");
            }
        }, 500);

        // Setup form submit handler
        const manualForm = document.getElementById('manual-check-in-form');
        if (manualForm) {
            manualForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const bookingNumberInput = document.getElementById('booking-number');
                const bookingNumber = bookingNumberInput ? bookingNumberInput.value.trim() : '';

                if (!bookingNumber) {
                    showError("Please enter a booking number");
                    return;
                }

                // Process the booking
                processBooking(normalizeStandBookingNumber(bookingNumber));
            });
        }
    });

    // Function to normalize stand booking numbers
    function normalizeStandBookingNumber(code) {
        if (!code) return '';

        // For confirmation keyword
        if (code.toLowerCase() === 'confirmation') {
            return 'confirmation';
        }

        // If already in correct format, return as is
        if (code.match(/^(?:STAND|STD)-\d{8}-[A-Z0-9]+$/i)) {
            return code;
        }

        // Handle STAND or STD prefix without dashes
        if (code.toUpperCase().startsWith('STAND') || code.toUpperCase().startsWith('STD')) {
            const isStand = code.toUpperCase().startsWith('STAND');
            const prefix = isStand ? 'STAND' : 'STD';
            const startPos = isStand ? 5 : 3;

            const remaining = code.substring(startPos);
            if (remaining.length >= 9) { // At least 8 digits + some ID
                const numPart = remaining.substring(0, 8);
                const idPart = remaining.substring(8);
                return `${prefix}-${numPart}-${idPart}`;
            }
        }

        // Return original if no patterns match
        return code;
    }

    // Function to check if a URL is a confirmation URL
    function isConfirmationUrl(text) {
        if (!text) return false;

        const cleanText = text.trim().toLowerCase();
        return (
            cleanText === 'confirmation' ||
            cleanText.includes('/confirmation') ||
            cleanText.includes('booking/confirmation') ||
            cleanText.includes('stand-booking') ||
            cleanText.includes('stand_booking') ||
            cleanText.includes('booking.confirmation')
        );
    }
    // Helper function to display errors consistently
    function showError(message, isRecoverable = true) {
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');

        if (!resultDiv || !resultContent) {
            alert("Error: " + message);
            return;
        }

        resultDiv.classList.remove('hidden', 'success-result');
        resultDiv.classList.add('error-result');

        const recoveryHtml = isRecoverable ?
            `<button class="btn btn-primary" onclick="startQRScanner()">
                    <i class="bi bi-arrow-repeat"></i> Try Again
                </button>
                <button class="btn btn-secondary ms-2" onclick="document.getElementById('booking-number').focus()">
                    <i class="bi bi-keyboard"></i> Enter Manually
                </button>` :
            `<button class="btn btn-warning" onclick="window.location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Page
                </button>
                <a href="{{ route('admin.stand-bookings.index') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Back to Stand Bookings
                </a>`;

        resultContent.innerHTML = `
                <h4><i class="bi bi-x-circle"></i> Error</h4>
                <p>${message}</p>
                <div class="mt-3">
                    ${recoveryHtml}
                </div>
            `;

        resultDiv.classList.remove('hidden');
    }

    // Format current time for display
    function formatTime(date) {
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    }

    // Toggle debug information visibility
    function toggleDebugInfo() {
        const debugInfo = document.getElementById('advanced-debug-info');
        if (debugInfo) {
            const isHidden = debugInfo.style.display === 'none';
            debugInfo.style.display = isHidden ? 'block' : 'none';

            // Update button text
            const button = event.target;
            if (button && button.tagName === 'BUTTON') {
                button.innerHTML = isHidden ?
                    '<i class="bi bi-bug"></i> Hide Debug Info' :
                    '<i class="bi bi-bug"></i> Show Debug Info';
            }
        }
    }

    // Helper function to extract event name from different response structures
    function getEventName(data) {
        console.log("Data passed to getEventName:", JSON.stringify(data, null, 2));

        // Check if the event name is directly in the booking
        if (data.data && data.data.booking && data.data.booking.event_name) {
            return data.data.booking.event_name;
        }

        // Check for event object with title
        if (data.data && data.data.event && data.data.event.title) {
            return data.data.event.title;
        }

        // Fall back to event.name if title is not available (backward compatibility)
        if (data.data && data.data.event && data.data.event.name) {
            return data.data.event.name;
        }

        // Try getting from booking if it exists
        const booking = data.data ? data.data.booking : null;
        if (booking) {
            // Check for direct property
            if (booking.event_name) {
                return booking.event_name;
            }

            // Check for nested event
            if (booking.event && booking.event.title) {
                return booking.event.title;
            }

            // Fall back to event.name if title is not available (backward compatibility)
            if (booking.event && booking.event.name) {
                return booking.event.name;
            }
        }

        return 'N/A';
    }

    // Process QR code from scanner
    function processQRCode(decodedText) {
        console.log("QR code scanned from helper:", decodedText);

        try {
            // Clean up the code - remove any whitespace, newlines, quotes
            let cleanText = decodedText.trim().replace(/["'\r\n\t]/g, '');
            console.log("Cleaned QR text:", cleanText);

            // Check if this is a confirmation URL
            if (isConfirmationUrl(cleanText)) {
                console.log("Detected confirmation URL pattern");
                // Use 'confirmation' as the booking number for special processing
                window.normalizedBookingNumber = 'confirmation';
                processBooking('confirmation');
                return;
            }

            // Extract code number from URL or use as is
            const rawBookingNumber = cleanText.includes('/') ?
                cleanText.substring(cleanText.lastIndexOf('/') + 1) :
                cleanText;
            // Normalize the code for stand bookings (add dashes if missing)
            const normalizedNumber = normalizeStandBookingNumber(rawBookingNumber);
            console.log("Normalized booking number:", normalizedNumber);

            // Save normalized number for debugging
            window.normalizedBookingNumber = normalizedNumber;

            processBooking(normalizedNumber);
        } catch (error) {
            console.error("Error processing QR code:", error);
            showError(`QR Code Processing Error: ${error.message}`, true);
        }
    }

    // Function to normalize stand booking numbers
    function normalizeStandBookingNumber(code) {
        console.log("Normalizing stand booking number:", code);

        // If already in correct format (STAND-XXXXXXXX-XXXX or STD-XXXXXXXX-XXXX), return as is
        if (code.match(/^(?:STAND|STD)-\d{8}-[A-Z0-9]+$/i)) {
            return code;
        }

        // Handle STAND or STD prefix without dashes
        if (code && (code.toUpperCase().startsWith('STAND') || code.toUpperCase().startsWith('STD'))) {
            console.log("Detected STAND/STD prefix without dashes");
            const isStand = code.toUpperCase().startsWith('STAND');
            const prefix = isStand ? 'STAND' : 'STD';
            const startPos = isStand ? 5 : 3;

            // Extract the next 8 digits and the rest if available
            const match = code.substring(startPos).match(/^(\d{8})([A-Z0-9]+)$/i);

            if (match) {
                const numericPart = match[1];
                const remainingPart = match[2];

                return `${prefix}-${numericPart}-${remainingPart}`;
            } else {
                // Try a more liberal approach for stand codes
                console.log("Trying position-based normalization for STAND/STD code");
                const codeWithoutPrefix = code.substring(startPos);

                // Try different split patterns based on length
                if (codeWithoutPrefix.length > 2) {
                    // If length is odd, put longer part first
                    const splitPoint = Math.floor(codeWithoutPrefix.length / 2);
                    const firstPart = codeWithoutPrefix.substring(0, splitPoint);
                    const secondPart = codeWithoutPrefix.substring(splitPoint);

                    return `${prefix}-${firstPart}-${secondPart}`;
                }
            }
        }
        // For confirmation URLs or special handling (ensure we return just 'confirmation')
        if (code === 'confirmation' || code.includes('confirmation')) {
            console.log("Detected confirmation code, using special handling");
            return 'confirmation';
        }

        // If all else fails, return the original code
        return code;
    }

    // Legacy function kept for compatibility
    function showError(title, message) {
        // If second parameter is boolean, it was called from the new function
        if (typeof message === 'boolean' || message === undefined) {
            // Call the unified showError function with title as message
            window.showError(title);
            return;
        }

        // Otherwise use the unified showError function with both parameters
        window.showError(`${title}: ${message}`);
    } // Function to start scanner manually
    function startScannerManually() {
        console.log("Start scanner button clicked manually");

        try {
            // Check if the QR scanner library is available
            if (typeof Html5QrcodeScanner !== 'function') {
                console.error("QR scanner library is not available");

                // Show error message
                const errorElement = document.getElementById('qr-scanner-error');
                if (errorElement) {
                    errorElement.innerHTML = `
                            <h5><i class="bi bi-exclamation-triangle"></i> QR Scanner Library Error</h5>
                            <p>The QR scanner library is not available. Please refresh the page or try a different browser.</p>
                            <button class="btn btn-primary mt-2" onclick="location.reload()">Refresh Page</button>
                        `;
                    errorElement.style.display = 'block';
                }

                return;
            }

            // Clear any previous error
            const errorElement = document.getElementById('qr-scanner-error');
            if (errorElement) {
                errorElement.style.display = 'none';
            }

            // Get buttons
            const startBtn = document.getElementById('start-scanner');
            const stopBtn = document.getElementById('stop-scanner');

            // Hide start button and show stop button
            if (startBtn) startBtn.style.display = 'none';
            if (stopBtn) stopBtn.style.display = 'block';

            // Clear any previous scanner instance
            if (window.currentScanner) {
                try {
                    window.currentScanner.clear();
                    window.currentScanner = null;
                } catch (e) {
                    console.error("Error clearing previous scanner:", e);
                }
            }

            // Reset any previous results
            const resultDiv = document.getElementById('qr-result');
            if (resultDiv) {
                resultDiv.classList.add('hidden');
            }

            // If QrScannerHelper is available and working, use it
            if (window.qrHelper && typeof window.qrHelper.startScanner === 'function') {
                try {
                    console.log("Using QrScannerHelper to start scanner");
                    window.qrHelper.startScanner();
                    return; // Exit if successful
                } catch (e) {
                    console.error("Error using QrScannerHelper:", e);
                    // Continue to fallback method
                }
            }

            // Fallback: Create scanner instance directly
            console.log("Using direct scanner implementation");

            // Create configuration
            const config = {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                },
                rememberLastUsedCamera: true,
                showTorchButtonIfSupported: true
            };

            // Check if QR_CODE format is available
            if (Html5QrcodeSupportedFormats && Html5QrcodeSupportedFormats.QR_CODE !== undefined) {
                config.formatsToSupport = [Html5QrcodeSupportedFormats.QR_CODE];
            }

            // Create scanner instance
            const html5QrcodeScanner = new Html5QrcodeScanner(
                "qr-reader",
                config,
                false // verbose mode off
            );

            // Store scanner globally for access from stop button
            window.currentScanner = html5QrcodeScanner;

            // Render scanner
            html5QrcodeScanner.render(function(decodedText) {
                // Success callback
                console.log("QR code scanned directly:", decodedText);

                // Stop scanner after successful scan
                if (window.currentScanner) {
                    try {
                        window.currentScanner.clear();
                        window.currentScanner = null;
                    } catch (e) {
                        console.error("Error clearing scanner:", e);
                    }
                }

                // Update button visibility
                if (startBtn) startBtn.style.display = 'block';
                if (stopBtn) stopBtn.style.display = 'none';

                // Process the scan with a small delay to ensure UI updates
                setTimeout(() => {
                    try {
                        // Clean up the code - remove any whitespace, newlines, quotes
                        let cleanText = decodedText.trim().replace(/["'\r\n\t]/g, '');
                        console.log("Cleaned QR text:", cleanText);

                        // Use our normalization method to get the formatted booking number
                        const normalizedNumber = normalizeStandBookingNumber(cleanText);

                        // Save normalized number for debugging
                        window.normalizedBookingNumber = normalizedNumber;

                        // Process the booking
                        processBooking(normalizedNumber);
                    } catch (e) {
                        console.error("Error processing scanned QR code:", e);
                        showError("Failed to process QR code: " + e.message);
                    }
                }, 100);
            }, function(error) {
                // Error callback - only log, don't show to user
                console.log("QR Scan Error:", error);
            });

            // Add direct listener for stop button
            if (stopBtn) {
                // Remove existing event listeners
                const newStopBtn = stopBtn.cloneNode(true);
                if (stopBtn.parentNode) {
                    stopBtn.parentNode.replaceChild(newStopBtn, stopBtn);
                }

                // Add new listener
                newStopBtn.addEventListener('click', function() {
                    if (window.currentScanner) {
                        try {
                            window.currentScanner.clear();
                            window.currentScanner = null;
                        } catch (e) {
                            console.error("Error clearing scanner:", e);
                        }
                    }

                    if (startBtn) startBtn.style.display = 'block';
                    newStopBtn.style.display = 'none';
                });
            }
        } catch (error) {
            console.error("Error starting scanner manually:", error);

            // Show error in UI
            const errorElement = document.getElementById('qr-scanner-error');
            if (errorElement) {
                errorElement.innerHTML = `
                        <h5><i class="bi bi-exclamation-triangle"></i> Scanner Error</h5>
                        <p>Failed to start QR scanner: ${error.message}</p>
                        <button class="btn btn-primary mt-2" onclick="location.reload()">Refresh Page</button>
                    `;
                errorElement.style.display = 'block';
            } else {
                // Fallback to alert if error div doesn't exist
                alert("Failed to start the QR scanner: " + error.message);
            }

            // Reset button states
            const startBtn = document.getElementById('start-scanner');
            const stopBtn = document.getElementById('stop-scanner');
            if (startBtn) startBtn.style.display = 'block';
            if (stopBtn) stopBtn.style.display = 'none';
        }
    } // Process booking verification with API
    function processBooking(bookingNumber) {
        // Safety check
        if (!bookingNumber) {
            showError("No booking number provided");
            return;
        }

        // Show loading state
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');

        resultDiv.classList.remove('hidden', 'success-result', 'error-result');
        resultContent.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="spinner-border text-primary me-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h4 class="m-0">Processing booking verification...</h4>
                </div>
            `;

        console.log("Processing booking:", bookingNumber);
        // Get CSRF token
        const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const inlineToken = '{{ csrf_token() }}';
        const csrfToken = metaToken || inlineToken;

        console.log("CSRF token from meta tag:", metaToken);
        console.log("CSRF token from inline PHP:", inlineToken);
        console.log("Using CSRF token:", csrfToken);

        if (!csrfToken) {
            showError("Your session appears to have expired. Please refresh the page.");
            return;
        } // Send request to backend with explicit URL to avoid route confusion
        fetch("{{ route('admin.qr-scanner.stand') }}", {
                method: 'POST',
                credentials: 'same-origin', // include session cookies
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    booking_number: bookingNumber
                })
            })
            .then(response => { // Log the response for debugging
                console.log("Response status:", response.status);
                console.log("Response headers:",
                    Array.from(response.headers.entries())
                    .map(([key, value]) => `${key}: ${value}`)
                    .join('\n')
                );

                // Handle non-JSON responses
                const responseClone = response.clone();

                // Check for HTTP error status codes
                if (!response.ok) {
                    console.error(`HTTP error: ${response.status} ${response.statusText}`);
                }

                return response.json().catch(async error => {
                    const rawText = await responseClone.text();
                    console.error("Failed to parse response as JSON:", error);
                    console.log("Raw response preview:", rawText.substring(0, 500));

                    if (rawText.includes('<!DOCTYPE html>') || rawText.includes('<html')) {
                        console.error("HTML response detected, CSRF token might be invalid or session expired");
                        throw new Error('Server returned HTML instead of JSON. The session may have expired.');
                    }

                    throw new Error('Invalid server response format');
                });
            })
            .then(data => {
                console.log("Server response:", data);

                if (data.success) {
                    // Success case
                    resultDiv.classList.add('success-result');

                    const booking = data.data.booking;
                    const stand = data.data.stand;
                    const event = data.data.event;

                    resultContent.innerHTML = `
                        <h4><i class="bi bi-check-circle"></i> Booking Verified</h4>
                        <p><strong>Booking #:</strong> ${booking.booking_number}</p>
                        <p><strong>Stand:</strong> ${stand?.name || 'N/A'}</p>
                        <p><strong>Event:</strong> ${event?.title || 'N/A'}</p>
                        <p><strong>Booking Date:</strong> ${booking.created_at ? new Date(booking.created_at).toLocaleDateString() : 'N/A'}</p>
                        <div class="mt-3">
                            <a href="{{ url('admin/stand-bookings') }}/${booking.id}" class="btn btn-primary">
                                <i class="bi bi-eye"></i> View Booking Details
                            </a>
                            <button class="btn btn-secondary ms-2" onclick="startQRScanner()">
                                <i class="bi bi-camera"></i> Scan Another
                            </button>
                        </div>
                    `;

                    // Add to recent scans table
                    addScanToTable(booking.booking_number,
                        stand?.name || 'N/A',
                        event?.title || 'N/A',
                        true);
                } else {
                    // Error case
                    resultDiv.classList.add('error-result');

                    // Add to recent scans table with error status
                    addScanToTable(bookingNumber, 'N/A', 'N/A', false);

                    // Create debug HTML
                    let debugHtml = '';
                    if (data.debug) {
                        debugHtml = `
                            <div class="mt-3 p-3 border rounded bg-light">
                                <h5>Debug Information:</h5>
                                <p><strong>Original input:</strong> ${data.debug.original_input || data.debug.booking_number || 'N/A'}</p>
                                ${data.debug.alt_searches ? '<p><strong>Alternative search attempts:</strong> ' + 
                                    JSON.stringify(data.debug.alt_searches) + '</p>' : ''}
                                <p><strong>Raw request data:</strong> ${JSON.stringify(data.debug.request_data || {})}</p>
                            </div>
                        `;
                    } else {
                        debugHtml = `
                            <div class="mt-3 p-3 border rounded bg-light">
                                <h5>Client-side Information:</h5>
                                <p><strong>Booking number sent:</strong> ${bookingNumber}</p>
                                <p><strong>Normalized booking number:</strong> ${normalizedBookingNumber || bookingNumber}</p>
                            </div>
                        `;
                    }

                    resultContent.innerHTML = `
                        <h4><i class="bi bi-x-circle"></i> Verification Failed</h4>
                        <p class="alert alert-danger">${data.message || 'Stand booking not found in the system'}</p>
                        <div class="alert alert-warning">
                            <p><strong>Sent booking number:</strong> <code>${bookingNumber}</code></p>
                            ${normalizedBookingNumber !== bookingNumber ? 
                                `<p><strong>Normalized to:</strong> <code>${normalizedBookingNumber}</code></p>` : ''}
                            ${bookingNumber === 'confirmation' ? 
                                `<p class="mt-2 text-info"><i class="bi bi-info-circle"></i> <strong>Note:</strong> The "confirmation" keyword will attempt to look up the most recent stand booking.</p>` : ''}
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-primary" onclick="startQRScanner()">
                                <i class="bi bi-arrow-repeat"></i> Try Again
                            </button>
                            <button class="btn btn-secondary ms-2" onclick="document.getElementById('booking-number').focus()">
                                <i class="bi bi-keyboard"></i> Enter Manually
                            </button>
                            <button class="btn btn-outline-secondary ms-2" onclick="toggleDebugInfo()">
                                <i class="bi bi-bug"></i> Show Debug Info
                            </button>
                        </div>
                        
                        <div id="advanced-debug-info" style="display:none">
                            ${debugHtml}
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error("API call error:", error);

                resultDiv.classList.add('error-result');

                let errorDetails = '';
                if (error.message.includes('HTML instead of JSON')) {
                    errorDetails = `
                        <div class="alert alert-warning mt-3">
                            <strong>Server Error Details:</strong> The server returned an HTML error page instead of JSON. 
                            This usually indicates a PHP error or an expired session.
                            <ul class="mt-2 mb-0">
                                <li>Try refreshing the page</li>
                                <li>Log out and log back in</li>
                                <li>Contact support if the issue persists</li>
                            </ul>
                        </div>
                    `;
                }

                resultContent.innerHTML = `
                    <h4><i class="bi bi-x-circle"></i> Communication Error</h4>
                    <p>An error occurred while communicating with the server: ${error.message}</p>
                    ${errorDetails}
                    <div class="mt-3">
                        <button class="btn btn-primary" onclick="window.location.reload()">
                            <i class="bi bi-arrow-repeat"></i> Refresh Page
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ms-2">
                            <i class="bi bi-house"></i> Return to Dashboard
                        </a>
                    </div>
                `;
            });
    }

    // Add a scan to the recent scans table
    function addScanToTable(bookingNumber, standName, eventName, isSuccess) {
        try {
            const recentScansTable = document.getElementById('recent-scans')?.querySelector('tbody');
            if (!recentScansTable) return;

            const newRow = recentScansTable.insertRow(0);
            newRow.innerHTML = `
                    <td>${formatTime(new Date())}</td>
                    <td>${bookingNumber || 'Unknown'}</td>
                    <td>${standName || 'N/A'}</td>
                    <td>${eventName || 'N/A'}</td>
                    <td><span class="badge ${isSuccess ? 'bg-success' : 'bg-danger'}">${isSuccess ? 'Verified' : 'Failed'}</span></td>
                `;
        } catch (error) {
            console.error("Error updating recent scans table:", error);
        }
    }
</script>
@endsection

@section('styles')
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection