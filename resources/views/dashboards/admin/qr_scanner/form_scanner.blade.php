@extends('layouts.admin')

@section('title', 'Form Response QR Scanner')

@section('page-title', 'Form Response QR Scanner')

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
                    <h4 class="card-title">Form Response QR Scanner</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Form Response Verification</h5>
                        <p>Scan a form response QR code to verify and process the submission. Alternatively, you can enter a
                            registration number manually.</p>
                        <p><strong>Registration Number Format:</strong> FORM-XXXXXXXX-XXXX</p>
                        <p><small>Examples: FORM-20250618-ABC123, FORM-20250618-XYZ456</small></p>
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
                                            <label for="registration-number" class="form-label">Form Registration Number</label>
                                            <input type="text" class="form-control" id="registration-number"
                                                placeholder="Enter form registration number (e.g., FORM-XXXXXXXX-XXXX)">
                                        </div>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-search"></i> Process Form Response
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
                                            <th>Registration #</th>
                                            <th>Form Template</th>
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
<script type="text/javascript">
    // Initialize QR scanner helper when page loads
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM loaded, initializing QR helper");

        // Initialize QR scanner helper
        const qrHelper = new QrScannerHelper({
            onScanComplete: processQRCode
        }).init();

        // Store helper globally for other scripts
        window.qrHelper = qrHelper;

        // Initialize form submission handler
        const manualForm = document.getElementById('manual-check-in-form');
        if (manualForm) {
            manualForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const registrationNumber = document.getElementById('registration-number').value.trim();
                if (registrationNumber) {
                    processCheckIn(registrationNumber);
                } else {
                    alert('Please enter a registration number');
                }
            });
        }
    });

    // Function to start scanner manually
    function startScannerManually() {
        console.log("Start scanner function called");

        try {
            // Get buttons
            const startBtn = document.getElementById('start-scanner');
            const stopBtn = document.getElementById('stop-scanner');
            const qrReaderElement = document.getElementById('qr-reader');

            // Clear the qr-reader element before initializing
            if (qrReaderElement) {
                qrReaderElement.innerHTML = '';
            }

            // Hide start button and show stop button
            if (startBtn) startBtn.style.display = 'none';
            if (stopBtn) stopBtn.style.display = 'block';

            // Check if the QR scanner library is available
            if (typeof Html5QrcodeScanner !== 'function') {
                console.error("QR scanner library is not available");
                showErrorResult("The QR scanner library is not available. Please refresh the page.", false);
                return;
            }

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

    // Process QR code from scanner
    function processQRCode(decodedText) {
        console.log("QR code scanned:", decodedText);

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

        // Normalize form registration number if needed
        let normalizedNumber = registrationNumber;

        // If it's a raw form code without dashes, try to format it
        if (registrationNumber.toUpperCase().startsWith('FORM') && !registrationNumber.includes('-')) {
            const formPart = registrationNumber.substring(0, 4).toUpperCase();
            const remaining = registrationNumber.substring(4);

            // If we have at least 8 digits after FORM, use that as the numeric part
            if (remaining.length >= 8) {
                const numericPart = remaining.substring(0, 8);
                const lastPart = remaining.substring(8);
                normalizedNumber = `${formPart}-${numericPart}-${lastPart}`;
                console.log("Normalized form code:", normalizedNumber);
            }
        }

        processCheckIn(normalizedNumber);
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
                </button>` :
            `<button class="btn btn-primary" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Page
                </button>`;

        resultContent.innerHTML = `
                <h5><i class="bi bi-exclamation-triangle-fill text-danger"></i> Error</h5>
                <p>${message}</p>
                ${recoveryHtml}
            `;
    }

    // Function to handle check-in
    function processCheckIn(registrationNumber) {
        console.log("Processing check-in for:", registrationNumber);

        if (!registrationNumber) {
            showErrorResult("Please enter a valid registration number");
            return;
        }

        // Show loading
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');
        if (resultDiv && resultContent) {
            resultDiv.classList.remove('hidden', 'error-result', 'success-result');
            resultContent.innerHTML = `
                    <div class="d-flex align-items-center">
                        <div class="spinner-border spinner-border-sm me-3" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <span>Processing form response...</span>
                    </div>
                `;
        }

        // Make AJAX request
        fetch('{{ route("admin.qr-scanner.form-response") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    qr_code: registrationNumber
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log("Server response:", data);

                if (data.success) {
                    showSuccessResult(data);
                    addToRecentScans({
                        time: new Date(),
                        registrationNumber: registrationNumber,
                        formTemplate: data.form_template || 'N/A',
                        status: data.message || 'Processed'
                    });
                } else {
                    showErrorResult(data.message || 'Processing failed');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                showErrorResult("Network error: " + error.message);
            });
    }

    // Function to show success message
    function showSuccessResult(data) {
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');

        if (resultDiv && resultContent) {
            resultDiv.classList.remove('hidden', 'error-result');
            resultDiv.classList.add('success-result');

            resultContent.innerHTML = `
                    <h5><i class="bi bi-check-circle-fill text-success"></i> Form Response Processed</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Registration Number:</strong> ${data.registration_number || ''}</p>
                            <p><strong>Form Template:</strong> ${data.form_template || 'N/A'}</p>
                            <p><strong>Status:</strong> <span class="badge bg-success">${data.message || 'Processed'}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Processed At:</strong> ${new Date().toLocaleString()}</p>
                            ${data.additional_info ? `<p><strong>Details:</strong> ${data.additional_info}</p>` : ''}
                        </div>
                    </div>
                `;
        }
    }

    // Format time helper
    function formatTime(date) {
        return date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }

    // Add to recent scans table
    function addToRecentScans(scan) {
        const recentScansTable = document.getElementById('recent-scans').querySelector('tbody');
        if (!recentScansTable) return;

        const row = document.createElement('tr');
        row.innerHTML = `
                <td>${formatTime(scan.time)}</td>
                <td>${scan.registrationNumber}</td>
                <td>${scan.formTemplate}</td>
                <td>
                    <span class="badge ${scan.status.includes('Already') ? 'bg-warning' : 'bg-success'}">
                        ${scan.status}
                    </span>
                </td>
            `;

        // Add to the top of the table
        if (recentScansTable.firstChild) {
            recentScansTable.insertBefore(row, recentScansTable.firstChild);
        } else {
            recentScansTable.appendChild(row);
        }

        // Limit to the last 10 entries
        if (recentScansTable.children.length > 10) {
            recentScansTable.removeChild(recentScansTable.lastChild);
        }
    }

    // Expose the processQRCode function for the QrScannerHelper
    window.processQRCode = processQRCode;
    window.addToRecentScans = addToRecentScans;
</script>
@endsection