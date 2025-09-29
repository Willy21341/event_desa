@extends('layouts.admin')

@section('title', 'Ticket QR Scanner')

@section('page-title', 'Ticket QR Scanner')

@section('head')
<!-- QR Scanner Helper Scripts -->
<script src="{{ asset('js/qrcode/qr-scanner.js') }}"></script>

<script>
    // Simple check for QR library
    document.addEventListener('DOMContentLoaded', function() {
        // Check if the HTML5QrcodeScanner is available from the CDN in admin layout
        setTimeout(function() {
            if (typeof Html5QrcodeScanner !== 'function') {
                // Create error element if it doesn't exist
                var errorElement = document.getElementById('qr-scanner-error');
                if (!errorElement) {
                    errorElement = document.createElement('div');
                    errorElement.id = 'qr-scanner-error';
                    errorElement.className = 'alert alert-danger';
                    var cardBody = document.querySelector('.card-body');
                    if (cardBody) {
                        cardBody.insertBefore(errorElement, cardBody.firstChild);
                    }
                }
                errorElement.style.display = 'block';
                errorElement.innerHTML = `
                        <h5><i class="bi bi-exclamation-triangle"></i> QR Scanner Library Error</h5>
                        <p>The QR scanner library failed to load. Please refresh the page.</p>
                        <button class="btn btn-primary mt-2" onclick="location.reload()">Refresh Page</button>
                    `;
            } else {
                console.log("QR library is available");
                // Enable start scanner button
                var startBtn = document.getElementById('start-scanner');
                if (startBtn) {
                    startBtn.disabled = false;
                }
            }
        }, 500);
    });
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
    #qr-reader {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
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
                    <h4 class="card-title">Ticket QR Scanner</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Ticket Registration Verification</h5>
                        <p>Scan a ticket registration QR code to verify and process the check-in. Alternatively, you can enter a
                            registration number manually.</p>
                        <p><strong>Registration Number Format:</strong> REG-XXXXXXXX-XXXX</p>
                        <p><small>Examples: REG-20250618-ABC123, REG-20250618-XYZ456</small></p>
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
                                        <button type="button" id="start-scanner" class="btn btn-primary btn-lg scanner-button" onclick="startScannerManually()">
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
                                            <label for="registration-number" class="form-label">Registration Number</label>
                                            <input type="text" class="form-control" id="registration-number"
                                                placeholder="Enter registration number (e.g., REG-XXXXXXXX-XXXX)">
                                        </div>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-search"></i> Process Check-in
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

                    <!-- Recent check-ins -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Recent Check-ins</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="recent-checkins">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Registration #</th>
                                            <th>Name</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Check-in records will be added here dynamically -->
                                    </tbody>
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
    // Process QR code from scanner
    function processQRCode(decodedText) {
        console.log("QR code scanned from helper:", decodedText);

        // Safety check to handle null or undefined input
        if (!decodedText) {
            console.error("Received null or undefined decodedText");
            showErrorResult("Invalid QR Code", "The scanned QR code could not be processed. Please try again.");
            return;
        }

        // Clean up the code - remove any whitespace, newlines, quotes
        let cleanText = decodedText.trim().replace(/["'\r\n\t]/g, '');
        console.log("Cleaned QR text:", cleanText);

        // Extract registration number from URL or use as is
        const registrationNumber = cleanText.includes('/') ?
            cleanText.substring(cleanText.lastIndexOf('/') + 1) :
            cleanText;

        processCheckIn(registrationNumber);
    }

    // Function to stop scanner manually
    function stopScannerManually() {
        console.log("Stopping scanner");

        // Clear any existing scanner
        if (window.currentScanner) {
            try {
                window.currentScanner.clear();
                window.currentScanner = null;
            } catch (e) {
                console.error("Error clearing scanner:", e);
            }
        }

        // If QrScannerHelper is available, use it
        if (window.qrHelper) {
            try {
                window.qrHelper.stopScanner();
            } catch (e) {
                console.error("Error stopping qrHelper:", e);
            }
        }

        // Update button states
        const startBtn = document.getElementById('start-scanner');
        const stopBtn = document.getElementById('stop-scanner');
        if (startBtn) startBtn.style.display = 'block';
        if (stopBtn) stopBtn.style.display = 'none';
    }

    // Function to show error in result div
    function showErrorResult(message, isRecoverable = true) {
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');

        if (!resultDiv || !resultContent) {
            alert("Error: " + message);
            return;
        }

        resultDiv.classList.remove('hidden', 'success-result');
        resultDiv.classList.add('error-result');

        const recoveryHtml = isRecoverable ?
            `<button class="btn btn-primary" onclick="startScannerManually()">
                    <i class="bi bi-arrow-repeat"></i> Try Again
                </button>
                <button class="btn btn-secondary ms-2" onclick="document.getElementById('registration-number').focus()">
                    <i class="bi bi-keyboard"></i> Enter Manually
                </button>` :
            `<button class="btn btn-warning" onclick="window.location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Page
                </button>`;

        resultContent.innerHTML = `
                <h4><i class="bi bi-x-circle"></i> Error</h4>
                <p>${message}</p>
                <div class="mt-3">
                    ${recoveryHtml}
                </div>
            `;
    }

    // Fungsi untuk memulai scanner secara manual
    function startScannerManually() {
        console.log("Start scanner button clicked manually");

        try {
            // Check if the QR scanner library is available
            if (typeof Html5QrcodeScanner !== 'function') {
                console.error("QR scanner library is not available");
                showErrorResult("The QR scanner library is not available. Please refresh the page.", false);
                return;
            }

            // Get buttons
            const startBtn = document.getElementById('start-scanner');
            const stopBtn = document.getElementById('stop-scanner');

            // Hide start button and show stop button
            if (startBtn) startBtn.style.display = 'none';
            if (stopBtn) stopBtn.style.display = 'block';

            // If QrScannerHelper is available, use it
            if (window.qrHelper) {
                window.qrHelper.startScanner();
            } else {
                console.log("QrScannerHelper not found, using direct scanner");

                // Create scanner instance directly
                const html5QrcodeScanner = new Html5QrcodeScanner(
                    "qr-reader", {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        },
                        rememberLastUsedCamera: true,
                        showTorchButtonIfSupported: true,
                        formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE]
                    },
                    false
                );

                // Store scanner globally for access from stop button
                window.currentScanner = html5QrcodeScanner;

                // Render scanner
                html5QrcodeScanner.render(function(decodedText) {
                    // Stop scanner after successful scan
                    if (window.currentScanner) {
                        try {
                            window.currentScanner.clear();
                            window.currentScanner = null;
                        } catch (e) {
                            console.error("Error clearing scanner:", e);
                        }
                    }

                    if (startBtn) startBtn.style.display = 'block';
                    if (stopBtn) stopBtn.style.display = 'none';

                    // Process the scan with a small delay to ensure UI updates
                    setTimeout(() => {
                        processQRCode(decodedText);
                    }, 100);
                }, function(error) {
                    console.log("QR Scan Error:", error);
                });
            }
        } catch (error) {
            console.error("Error starting scanner manually:", error);
            showErrorResult("Failed to start the QR scanner: " + error.message, false);
        }
    }

    // Test function removed

    // Process check-in with API
    function processCheckIn(registrationNumber) {
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');

        console.log("Processing check-in for registration number:", registrationNumber);

        // Safety check for null or undefined input
        if (!registrationNumber) {
            showErrorResult("Invalid Input", "Registration number is missing or invalid");
            return;
        }

        // Show loading state
        resultDiv.classList.remove('hidden', 'success-result', 'error-result');
        resultContent.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="spinner-border text-primary me-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h4 class="m-0">Processing check-in...</h4>
                </div>
            `;

        // Debug the URL and request
        const ticketApiUrl = '{{ route("admin.qr-scanner.ticket") }}';
        console.log("Ticket API URL:", ticketApiUrl);
        console.log("Registration number:", registrationNumber);

        // Display request details in the UI for troubleshooting
        resultContent.innerHTML += `
                <div class="small text-muted mt-3">
                    <p>Processing registration: ${registrationNumber}</p>
                    <p>Endpoint: ${ticketApiUrl}</p>
                </div>
            `;

        // Send request to backend with improved error handling
        const ticketRequestBody = {
            registration_number: registrationNumber
        };
        console.log("Sending ticket request:", ticketRequestBody);

        fetch(ticketApiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(ticketRequestBody)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Server response: ${response.status} ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log("Check-in API response:", data);

                if (data.success) {
                    // Show success message
                    resultDiv.classList.remove('error-result');
                    resultDiv.classList.add('success-result');

                    const registration = data.data.registration;
                    const alreadyCheckedIn = registration.checked_in_at !== null;

                    resultContent.innerHTML = `
                        <h4><i class="bi bi-check-circle"></i> ${alreadyCheckedIn ? 'Already Checked In' : 'Check-in Successful'}</h4>
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5 class="card-title">${registration.full_name || 'No Name'}</h5>
                                <p class="card-text"><strong>Registration #:</strong> ${registration.registration_number}</p>
                                <p class="card-text"><strong>Event:</strong> ${registration.event_name || 'Unknown Event'}</p>
                                <p class="card-text"><strong>Ticket:</strong> ${registration.ticket_name || 'Standard Ticket'}</p>
                                <p class="card-text"><strong>Price:</strong> Rp ${registration.ticket_price || '0'}</p>
                                <p class="card-text"><strong>Status:</strong> 
                                    <span class="badge ${alreadyCheckedIn ? 'bg-warning' : 'bg-success'}">
                                        ${alreadyCheckedIn ? 'Already Checked In' : 'Checked In Now'}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3" onclick="resetScannerAfterError()">
                            <i class="bi bi-qr-code-scan"></i> Scan Another Ticket
                        </button>
                    `;
                    // Add to recent check-ins table with error handling
                    try {
                        addToRecentCheckins({
                            time: new Date(),
                            registrationNumber: registration.registration_number,
                            name: registration.full_name || 'No Name',
                            status: alreadyCheckedIn ? 'Already Checked In' : 'Checked In'
                        });
                    } catch (err) {
                        console.error('Error adding to recent check-ins:', err);
                        // Continue execution even if this fails
                    }
                } else {
                    // Show error message
                    resultDiv.classList.remove('success-result');
                    resultDiv.classList.add('error-result');

                    resultContent.innerHTML = `
                        <h4><i class="bi bi-x-circle"></i> ${data.message || 'QR Code Not Recognized'}</h4>
                        <p>Ticket registration not found</p>
                        <p class="small text-muted">Original code: ${registrationNumber}</p>
                        ${data.debug ? `<p class="small text-muted">Normalized code: ${data.debug.normalized_code || 'N/A'}</p>` : ''}
                        <button class="btn btn-primary mt-3" onclick="resetScannerAfterError()">
                            <i class="bi bi-arrow-repeat"></i> Try Again
                        </button>
                    `;
                }
            })
            .catch(error => {
                console.error("Error processing check-in:", error);

                // Show error message
                resultDiv.classList.remove('success-result');
                resultDiv.classList.add('error-result');

                resultContent.innerHTML = `
                    <h4><i class="bi bi-exclamation-triangle"></i> Error</h4>
                    <p>An error occurred while processing the QR code: ${error.message}</p>
                    <div class="alert alert-secondary mt-3">
                        <p><strong>Registration #:</strong> ${registrationNumber}</p>
                        <p><strong>Endpoint:</strong> ${ticketApiUrl}</p>
                    </div>
                    <button class="btn btn-primary mt-2" onclick="resetScannerAfterError()">
                        <i class="bi bi-arrow-repeat"></i> Try Again
                    </button>
                `;
            });
    }

    // Expose the processQRCode function for the QrScannerHelper
    window.processQRCode = processQRCode; // Ensure the addToRecentCheckins function is globally available
    window.addToRecentCheckins = addToRecentCheckins;

    document.addEventListener('DOMContentLoaded', function() {
        const manualForm = document.getElementById('manual-check-in-form');
        const startScannerBtn = document.getElementById('start-scanner');
        const stopScannerBtn = document.getElementById('stop-scanner');
        const recentCheckinsTable = document.getElementById('recent-checkins').querySelector('tbody');
        let scannerErrorElement = document.getElementById('qr-scanner-error');

        // Create error element if it doesn't exist
        if (!scannerErrorElement) {
            scannerErrorElement = document.createElement('div');
            scannerErrorElement.id = 'qr-scanner-error';
            scannerErrorElement.className = 'alert alert-danger';
            scannerErrorElement.style.display = 'none';
            document.querySelector('.card-body').insertBefore(
                scannerErrorElement,
                document.getElementById('qr-reader')
            );
        }

        // Direct check for HTML5QrcodeScanner
        console.log("Checking for Html5QrcodeScanner:", typeof Html5QrcodeScanner);

        // Enable start button explicitly
        if (startScannerBtn) {
            startScannerBtn.disabled = typeof Html5QrcodeScanner !== 'function';
        }

        // Initialize QR scanner helper
        const qrHelper = new QrScannerHelper({
            onScanComplete: processQRCode
        }).init();

        // Store helper globally for other scripts
        window.qrHelper = qrHelper;

        // Manual form submission
        manualForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const registrationNumber = document.getElementById('registration-number').value.trim();
            if (registrationNumber) {
                processCheckIn(registrationNumber);
            } else {
                alert('Please enter a registration number');
            }
        });

        // Add stop button handler
        if (stopScannerBtn) {
            stopScannerBtn.addEventListener('click', function() {
                stopScannerManually();
            });
        } // Store reference to the recent check-ins table
        window.recentCheckinsTableRef = recentCheckinsTable;
    }); // Helper function to format time
    function formatTime(date) {
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    }

    // Function to add to recent check-ins table - defined in global scope
    function addToRecentCheckins(checkIn) {
        try {
            const recentCheckinsTable = window.recentCheckinsTableRef || document.getElementById('recent-checkins')?.querySelector('tbody');
            if (!recentCheckinsTable) {
                console.error("Recent check-ins table not found");
                return;
            }

            const row = document.createElement('tr');
            row.innerHTML = `
                    <td>${formatTime(checkIn.time)}</td>
                    <td>${checkIn.registrationNumber}</td>
                    <td>${checkIn.name}</td>
                    <td>
                        <span class="badge ${checkIn.status.includes('Already') ? 'bg-warning' : 'bg-success'}">
                            ${checkIn.status}
                        </span>
                    </td>
                `;

            // Add to the top of the table
            if (recentCheckinsTable.firstChild) {
                recentCheckinsTable.insertBefore(row, recentCheckinsTable.firstChild);
            } else {
                recentCheckinsTable.appendChild(row);
            }

            // Limit to the last 10 entries
            if (recentCheckinsTable.children.length > 10) {
                recentCheckinsTable.removeChild(recentCheckinsTable.lastChild);
            }
        } catch (error) {
            console.error("Error adding to recent check-ins table:", error);
        }
    }

    // Reset scanner after error or to scan another code
    function resetScannerAfterError() {
        console.log("Resetting scanner");
        const resultDiv = document.getElementById('qr-result');
        if (resultDiv) {
            resultDiv.classList.add('hidden');
            resultDiv.classList.remove('success-result', 'error-result');
        }

        // Start scanner again with a short delay
        setTimeout(() => {
            startScannerManually();
        }, 500);
    }
</script>
@endsection