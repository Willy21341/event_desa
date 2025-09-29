/**
 * Form Email Detection Enhancement
 * This script improves email detection in forms
 * It prioritizes the 'email' field and synchronizes all email-like fields
 */
(function () {
    // Execute when DOM is fully loaded
    document.addEventListener("DOMContentLoaded", function () {
        console.log("Email detection enhancement loaded");

        // Find all form elements
        const forms = document.querySelectorAll("form");

        forms.forEach(function (form) {
            console.log("Enhancing form:", form);

            // Find all email input fields
            const emailFields = Array.from(
                form.querySelectorAll(
                    'input[type="email"], input[name*="email"], input[id*="email"]'
                )
            );

            // If email fields are found, enhance them
            if (emailFields.length > 0) {
                console.log("Found email fields:", emailFields.length);

                // If there's no direct 'email' field, create one
                let primaryEmailField = form.querySelector(
                    'input[name="email"]'
                );

                if (!primaryEmailField && emailFields.length > 0) {
                    // Create hidden email field
                    primaryEmailField = document.createElement("input");
                    primaryEmailField.type = "hidden";
                    primaryEmailField.name = "email";
                    form.appendChild(primaryEmailField);
                    console.log(
                        "Created primary email field:",
                        primaryEmailField
                    );
                }

                // Sync all email fields
                emailFields.forEach(function (field) {
                    field.addEventListener("input", function () {
                        // Update primary email field
                        if (primaryEmailField && field !== primaryEmailField) {
                            primaryEmailField.value = field.value;
                        }

                        // Log email value for debugging
                        console.log("Email value updated:", field.value);
                    });
                });

                // Add form submission handler
                form.addEventListener("submit", function (e) {
                    // Ensure email field has a value if available
                    if (primaryEmailField) {
                        // If primary email is empty but another email field has a value
                        if (!primaryEmailField.value) {
                            // Try to get value from any email field
                            for (let i = 0; i < emailFields.length; i++) {
                                if (emailFields[i].value) {
                                    primaryEmailField.value =
                                        emailFields[i].value;
                                    break;
                                }
                            }
                        }

                        console.log(
                            "Submitting form with email:",
                            primaryEmailField.value
                        );
                    }
                });
            }

            // Add form submission tracking
            form.addEventListener("submit", function (e) {
                // Create a copy of form data for debugging
                const formData = new FormData(this);

                // Send form data to debug script
                fetch("/form-field-debug.php", {
                    method: "POST",
                    body: formData,
                }).catch(function (error) {
                    console.log("Form debug data sent");
                });

                // Display submission message
                localStorage.setItem("form_submitted", "true");
            });
        }); // Show submission message if coming back from submission
        // Check URL for the 'success' parameter which will be set only after genuine form submission
        const urlParams = new URLSearchParams(window.location.search);
        const submissionSuccess = urlParams.get("submission_success");

        if (
            localStorage.getItem("form_submitted") === "true" &&
            submissionSuccess === "true"
        ) {
            // Clear the flag
            localStorage.removeItem("form_submitted");

            // Create and show message
            const messageDiv = document.createElement("div");
            messageDiv.className = "alert alert-success my-3";
            messageDiv.innerHTML =
                '<i class="fa fa-check-circle me-2"></i> Formulir telah berhasil dikirim. Silakan periksa email Anda untuk konfirmasi.';

            // Find a good place to show the message
            const container =
                document.querySelector(".container") || document.body;
            container.insertBefore(messageDiv, container.firstChild);

            // Remove after 10 seconds
            setTimeout(function () {
                messageDiv.remove();
            }, 10000);

            // Clean up the URL to prevent showing the message again on page refresh
            window.history.replaceState(
                {},
                document.title,
                window.location.pathname
            );
        }
    });
})();
