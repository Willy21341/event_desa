/**
 * Simplified QR Scanner Implementation
 * Works with HTML5-QRCode library (multiple versions)
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('Simple QR Scanner loaded');
    
    // Try to detect which QR library is available
    function detectQRLibrary() {
        if (typeof Html5Qrcode === 'function') {
            console.log('Html5Qrcode detected');
            return 'Html5Qrcode';
        } else if (typeof Html5QrcodeScanner === 'function') {
            console.log('Html5QrcodeScanner detected');
            return 'Html5QrcodeScanner';
        } else {
            console.error('No QR library detected');
            return null;
        }
    }
    
    // Initialize Simple QR Scanner
    class SimpleQRScanner {
        constructor(elementId) {
            this.elementId = elementId;
            this.scanner = null;
            this.libraryType = detectQRLibrary();
            this.isScanning = false;
        }
        
        // Start scanning
        start(onSuccess, onError) {
            if (this.isScanning) {
                return Promise.reject('Already scanning');
            }
            
            try {
                if (this.libraryType === 'Html5Qrcode') {
                    // Use Html5Qrcode directly
                    this.scanner = new Html5Qrcode(this.elementId);
                    
                    return this._startWithCameraApi(onSuccess, onError);
                } else if (this.libraryType === 'Html5QrcodeScanner') {
                    // Use Html5QrcodeScanner
                    this.scanner = new Html5QrcodeScanner(
                        this.elementId, 
                        { fps: 10, qrbox: 250 }, 
                        false // verbose
                    );
                    
                    this.scanner.render(onSuccess, onError);
                    this.isScanning = true;
                    return Promise.resolve();
                } else {
                    return Promise.reject('No QR library available');
                }
            } catch (error) {
                console.error('Failed to start scanner:', error);
                return Promise.reject(error);
            }
        }
        
        // Start using Camera API
        _startWithCameraApi(onSuccess, onError) {
            return Html5Qrcode.getCameras()
                .then(cameras => {
                    if (cameras && cameras.length > 0) {
                        return this.scanner.start(
                            cameras[0].id, 
                            { fps: 10, qrbox: 250 },
                            onSuccess,
                            onError
                        )
                        .then(() => {
                            this.isScanning = true;
                        });
                    } else {
                        return Promise.reject('No cameras available');
                    }
                });
        }
        
        // Stop scanning
        stop() {
            if (!this.isScanning || !this.scanner) {
                return Promise.resolve();
            }
            
            try {
                if (this.libraryType === 'Html5Qrcode') {
                    return this.scanner.stop()
                        .then(() => {
                            this.isScanning = false;
                        })
                        .catch(err => {
                            console.error('Error stopping scanner:', err);
                        });
                } else if (this.libraryType === 'Html5QrcodeScanner') {
                    this.scanner.clear();
                    this.isScanning = false;
                    return Promise.resolve();
                }
            } catch (error) {
                console.error('Error stopping scanner:', error);
            }
            
            return Promise.resolve();
        }
    }
    
    // Make available globally
    window.SimpleQRScanner = SimpleQRScanner;
    
    // Auto-initialize if there's an element with id "qr-reader"
    const qrReaderElement = document.getElementById('qr-reader');
    if (qrReaderElement) {
        // Setup UI elements
        const startButton = document.getElementById('start-scanner');
        const stopButton = document.getElementById('stop-scanner');
        const resultDiv = document.getElementById('qr-result');
        const resultContent = document.getElementById('result-content');
        
        if (startButton && stopButton && resultDiv) {
            // Create scanner
            const scanner = new SimpleQRScanner('qr-reader');
            
            // Setup start button
            startButton.addEventListener('click', function() {
                console.log('Start button clicked');
                startButton.style.display = 'none';
                stopButton.style.display = 'block';
                
                scanner.start(
                    function(decodedText) {
                        console.log('QR code detected:', decodedText);
                        
                        scanner.stop().then(() => {
                            startButton.style.display = 'block';
                            stopButton.style.display = 'none';
                            
                            // Process QR code
                            resultDiv.classList.remove('hidden');
                            resultContent.innerHTML = "<h4>Processing QR Code...</h4><p>" + decodedText + "</p>";
                            
                            // Get the route from a data attribute
                            const processRoute = startButton.getAttribute('data-process-route');
                            const csrfToken = startButton.getAttribute('data-csrf-token');
                            
                            if (processRoute) {
                                console.log('Processing QR code at:', processRoute);
                                
                                fetch(processRoute, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken
                                    },
                                    body: JSON.stringify({
                                        code: decodedText
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        resultDiv.className = "mt-4 success-result";
                                        
                                        let resultHtml = "";
                                        
                                        if (data.type === 'ticket') {
                                            resultHtml = `
                                                <h4 class="text-success"><i class="bi bi-check-circle"></i> Ticket Valid</h4>
                                                <p>Registration Number: ${data.data.registration.registration_number}</p>
                                                <p>Name: ${data.data.registration.name || ''}</p>
                                                <p>Email: ${data.data.registration.email || ''}</p>
                                                <a href="${data.data.redirect}" class="btn btn-primary mt-2">View Details</a>
                                            `;
                                        } else if (data.type === 'form') {
                                            resultHtml = `
                                                <h4 class="text-success"><i class="bi bi-check-circle"></i> Form Response Valid</h4>
                                                <p>Form Response ID: ${data.data.response.id}</p>
                                                <a href="${data.data.redirect}" class="btn btn-primary mt-2">View Details</a>
                                            `;
                                        } else if (data.type === 'stand') {
                                            resultHtml = `
                                                <h4 class="text-success"><i class="bi bi-check-circle"></i> Stand Booking Valid</h4>
                                                <p>Booking Number: ${data.data.booking.booking_number}</p>
                                                <a href="${data.data.redirect}" class="btn btn-primary mt-2">View Details</a>
                                            `;
                                        }
                                        
                                        resultContent.innerHTML = resultHtml;
                                    } else {
                                        resultDiv.className = "mt-4 error-result";
                                        resultContent.innerHTML = `
                                            <h4 class="text-danger"><i class="bi bi-x-circle"></i> Invalid QR Code</h4>
                                            <p>${data.message}</p>
                                        `;
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    resultDiv.className = "mt-4 error-result";
                                    resultContent.innerHTML = `
                                        <h4 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Error</h4>
                                        <p>There was an error processing the QR code. Please try again.</p>
                                    `;
                                });
                            }
                        });
                    },
                    function(error) {
                        console.error('QR scan error:', error);
                    }
                ).catch(error => {
                    console.error('Failed to start scanner:', error);
                    document.getElementById('camera-permission-error').style.display = 'block';
                    startButton.style.display = 'block';
                    stopButton.style.display = 'none';
                });
            });
            
            // Setup stop button
            stopButton.addEventListener('click', function() {
                console.log('Stop button clicked');
                scanner.stop().then(() => {
                    startButton.style.display = 'block';
                    stopButton.style.display = 'none';
                });
            });
        }
    }
});
