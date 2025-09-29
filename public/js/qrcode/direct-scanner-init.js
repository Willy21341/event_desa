/**
 * Direct QR Scanner initialization for fallback when QrScannerHelper fails
 * This script should be included at the end of scanner Blade files
 */

// Execute when DOM is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Cache DOM elements
    const startBtn = document.getElementById('start-scanner');
    const stopBtn = document.getElementById('stop-scanner');
    const qrErrorDiv = document.getElementById('qr-scanner-error');
    const qrReader = document.getElementById('qr-reader');
    const resultDiv = document.getElementById('qr-result');
    const resultContent = document.getElementById('result-content');

    // Variable to hold scanner instance
    let directScanner = null;
    
    // Function to create error element if not present
    function getOrCreateErrorElement() {
        // Try to find the error element
        let errorDiv = document.getElementById('qr-scanner-error');
        
        // Create the error element if it doesn't exist
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.id = 'qr-scanner-error';
            errorDiv.className = 'alert alert-danger';
            errorDiv.style.display = 'none';
            
            // Try to find the best place to insert the error message
            const cardBody = document.querySelector('.card-body');
            if (cardBody) {
                // Insert at the beginning of the first card-body
                cardBody.insertBefore(errorDiv, cardBody.firstChild);
            } else {
                // Fallback to adding after the first heading we can find
                const heading = document.querySelector('h4, h5, h3');
                if (heading && heading.parentNode) {
                    heading.parentNode.insertBefore(errorDiv, heading.nextSibling);
                }
            }
        }
        
        return errorDiv;
    }
    
    // Function to display QR library error
    function displayQrLibraryError(message) {
        const errorDiv = getOrCreateErrorElement();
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
        errorDiv.style.display = 'block';
    }
    
    // Function to handle direct start scanner
    function startDirectScanner(processQrCode) {
        // Default callback if not provided
        const onScanComplete = processQrCode || function(code) {
            console.log("QR code scanned but no handler:", code);
            alert("QR Code scanned: " + code);
        };
        
        try {
            // Check library availability directly
            if (typeof Html5QrcodeScanner !== 'function') {
                displayQrLibraryError("The QR scanner library is not available. Please refresh the page or try a different browser.");
                return;
            }
            
            // Hide start button, show stop button
            if (startBtn) startBtn.style.display = 'none';
            if (stopBtn) stopBtn.style.display = 'block';
            
            // Hide any previous error
            if (qrErrorDiv) qrErrorDiv.style.display = 'none';
            
            // Create scanner instance directly
            directScanner = new Html5QrcodeScanner(
                'qr-reader',
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 },
                    rememberLastUsedCamera: true,
                    showTorchButtonIfSupported: true,
                },
                false
            );
            
            // Success handler
            const onScanSuccess = (decodedText) => {
                console.log("Direct scanner success:", decodedText);
                stopDirectScanner();
                
                // Call the provided callback
                onScanComplete(decodedText);
            };
            
            // Render scanner
            directScanner.render(onScanSuccess, (error) => {
                // Don't display every scan error
                console.log("Scan error:", error);
            });
            
        } catch (error) {
            console.error("Error in direct scanner initialization:", error);
            displayQrLibraryError("Failed to start QR scanner: " + error.message);
            if (startBtn) startBtn.style.display = 'block';
            if (stopBtn) stopBtn.style.display = 'none';
        }
    }
    
    // Function to stop the scanner
    function stopDirectScanner() {
        try {
            if (directScanner) {
                directScanner.clear();
                directScanner = null;
            }
            
            if (startBtn) startBtn.style.display = 'block';
            if (stopBtn) stopBtn.style.display = 'none';
        } catch (error) {
            console.error("Error stopping direct scanner:", error);
        }
    }
    
    // Set up direct event listeners
    if (startBtn && !startBtn.hasDirectHandler) {
        startBtn.hasDirectHandler = true; // Mark to avoid duplicate handlers
        
        // Direct start button handler
        startBtn.addEventListener('click', function() {
            // Let the helper handle it first if available
            if (window.qrHelper && window.qrHelper.libraryLoaded) {
                return;
            }
            
            // Get the process function from the page or use a default
            const processFunction = window.processQRCode || function(code) {
                // Default implementation for showing result
                if (resultDiv && resultContent) {
                    resultDiv.classList.remove('hidden');
                    resultContent.innerHTML = `
                        <h4><i class="bi bi-check-circle"></i> QR Code Scanned</h4>
                        <p><strong>Code:</strong> ${code}</p>
                        <p>This is a default handler. The page should define a processQRCode function to handle scanned codes.</p>
                    `;
                } else {
                    alert("QR Code Scanned: " + code);
                }
            };
            
            // Start the direct scanner with the process function
            startDirectScanner(processFunction);
        });
    }
    
    // Set up direct stop button event handler
    if (stopBtn && !stopBtn.hasDirectHandler) {
        stopBtn.hasDirectHandler = true; // Mark to avoid duplicate handlers
        
        stopBtn.addEventListener('click', stopDirectScanner);
    }
    
    // Ensure startBtn is enabled
    if (startBtn) {
        startBtn.disabled = false;
    }
});
