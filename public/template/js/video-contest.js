// Video Contest Modal Functions

// Function to show user's video submissions
function showMyVideoSubmissions() {
    if (!window.isAuthenticated) {
        window.location.href = window.loginUrl;
        return;
    }

    // Redirect to dedicated video submissions page
    window.location.href = "/dashboard/video-submissions";
}

function showVideoSubmissionsModal(title, content) {
    // Remove existing modal if any
    const existingModal = document.getElementById("videoSubmissionsModal");
    if (existingModal) {
        existingModal.remove();
    }

    // Create modal HTML
    const modalHtml =
        '<div class="modal fade" id="videoSubmissionsModal" tabindex="-1" aria-labelledby="videoSubmissionsModalLabel" aria-hidden="true">' +
        '<div class="modal-dialog modal-lg">' +
        '<div class="modal-content">' +
        '<div class="modal-header">' +
        '<h5 class="modal-title" id="videoSubmissionsModalLabel">' +
        title +
        "</h5>" +
        '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
        "</div>" +
        '<div class="modal-body" id="videoSubmissionsContent">' +
        content +
        "</div>" +
        "</div>" +
        "</div>" +
        "</div>";

    // Add modal to page
    document.body.insertAdjacentHTML("beforeend", modalHtml);

    // Show modal
    const modal = new bootstrap.Modal(
        document.getElementById("videoSubmissionsModal")
    );
    modal.show();

    // Remove modal from DOM when hidden
    document
        .getElementById("videoSubmissionsModal")
        .addEventListener("hidden.bs.modal", function () {
            this.remove();
        });
}

function displayVideoSubmissions(submissions) {
    let html = "";

    if (submissions.length === 0) {
        html =
            '<div class="text-center py-4">' +
            '<i class="fas fa-video fa-3x text-muted mb-3"></i>' +
            "<h5>No Video Submissions</h5>" +
            '<p class="text-muted">You haven\'t submitted any videos yet.</p>' +
            '<a href="/events" class="btn btn-primary">Browse Video Contests</a>' +
            "</div>";
    } else {
        html = '<div class="list-group">';
        submissions.forEach((submission) => {
            const statusClass =
                submission.status === "approved"
                    ? "success"
                    : submission.status === "rejected"
                    ? "danger"
                    : "warning";
            const statusText =
                submission.status.charAt(0).toUpperCase() +
                submission.status.slice(1);

            html +=
                '<div class="list-group-item">' +
                '<div class="d-flex justify-content-between align-items-start">' +
                '<div class="flex-grow-1">' +
                '<h6 class="mb-1">' +
                submission.title +
                "</h6>" +
                '<p class="mb-1 text-muted">Event: ' +
                submission.event_name +
                "</p>" +
                '<small class="text-muted">Submitted: ' +
                new Date(submission.created_at).toLocaleDateString() +
                "</small>" +
                "</div>" +
                '<div class="text-end">' +
                '<span class="badge bg-' +
                statusClass +
                '">' +
                statusText +
                "</span>" +
                '<div class="mt-1">' +
                '<a href="' +
                submission.youtube_url +
                '" target="_blank" class="btn btn-sm btn-outline-primary">' +
                '<i class="fas fa-external-link-alt"></i> View' +
                "</a>" +
                "</div>" +
                "</div>" +
                "</div>" +
                "</div>";
        });
        html += "</div>";
    }

    document.getElementById("videoSubmissionsContent").innerHTML = html;
}
