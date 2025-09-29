// Simple QR Scanner implementation
var qrScanner = {
    init: function(elementId, options = {}) {
        this.elementId = elementId;
        this.options = {
            fps: 10,
            qrbox: 250,
            ...options
        };
        this.onScanSuccess = null;
        this.onScanError = null;
        this.scanner = null;
        
        console.log("QR Scanner initialized for element: " + elementId);
        return this;
    },
    
    start: function(successCallback, errorCallback) {
        this.onScanSuccess = successCallback;
        this.onScanError = errorCallback || function() {};
        
        try {
            if (typeof Html5Qrcode !== 'function') {
                console.error("Html5Qrcode not found");
                if (errorCallback) errorCallback("QR Scanner library not found");
                return Promise.reject("QR Scanner library not found");
            }
            
            this.scanner = new Html5Qrcode(this.elementId);
            
            return Html5Qrcode.getCameras()
                .then(devices => {
                    if (!devices || devices.length === 0) {
                        const error = "No cameras found";
                        if (errorCallback) errorCallback(error);
                        return Promise.reject(error);
                    }
                    
                    return this.scanner.start(
                        devices[0].id,
                        {
                            fps: this.options.fps,
                            qrbox: this.options.qrbox
                        },
                        (decodedText, decodedResult) => {
                            if (successCallback) successCallback(decodedText, decodedResult);
                        },
                        (errorMessage) => {
                            console.log("QR Scan Error:", errorMessage);
                            if (errorCallback) errorCallback(errorMessage);
                        }
                    );
                })
                .catch(err => {
                    console.error("Error starting QR Scanner:", err);
                    if (errorCallback) errorCallback(err.toString());
                    return Promise.reject(err);
                });
        } catch (err) {
            console.error("Error creating QR Scanner:", err);
            if (errorCallback) errorCallback(err.toString());
            return Promise.reject(err);
        }
    },
    
    stop: function() {
        if (this.scanner) {
            return this.scanner.stop()
                .catch(err => {
                    console.error("Error stopping QR Scanner:", err);
                    return Promise.reject(err);
                });
        }
        return Promise.resolve();
    }
};
