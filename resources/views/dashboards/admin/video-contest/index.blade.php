@extends('layouts.admin')

@section('title', 'Video Contest')

@section('styles')
<style>
    .video-card {
        transition: transform 0.2s ease-in-out;
    }

    .video-card:hover {
        transform: translateY(-2px);
    }

    .card-img-top {
        transition: opacity 0.3s;
    }

    .card:hover .card-img-top {
        opacity: 0.9;
    }

    .play-overlay {
        transition: all 0.3s;
    }

    .card:hover .play-overlay {
        transform: translate(-50%, -50%) scale(1.1);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">🎥 Video Contest</h1>
            <p class="text-muted mb-0">Kelola video submission dengan mudah</p>
        </div>
        <button class="btn btn-primary" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white text-center">
                <div class="card-body">
                    <h2>{{ $totalVideos }}</h2><small>Total Videos</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark text-center">
                <div class="card-body">
                    <h2>{{ $pendingVideos }}</h2><small>Pending</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white text-center">
                <div class="card-body">
                    <h2>{{ $approvedVideos }}</h2><small>Approved</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white text-center">
                <div class="card-body">
                    <h2>{{ $rejectedVideos }}</h2><small>Rejected</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Filter and Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <select class="form-control" id="eventFilter" onchange="filterVideos()">
                <option value="">🎯 All Events</option>
                @foreach($events as $event)
                <option value="{{ $event->id }}">{{ $event->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select class="form-control" id="statusFilter" onchange="filterVideos()">
                <option value="">📊 All Status</option>
                <option value="pending">⏱️ Pending</option>
                <option value="approved">✅ Approved</option>
                <option value="rejected">❌ Rejected</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control" id="searchBox" placeholder="🔍 Search videos..." onkeyup="filterVideos()">
        </div>
    </div>

    <!-- Simple Video Grid -->
    <div class="row" id="videoGrid">
        @foreach($videos as $video)
        <div class="col-lg-4 col-md-6 mb-4 video-card"
            data-event="{{ $video->event_id }}"
            data-status="{{ $video->status }}"
            data-title="{{ strtolower($video->title) }}"
            data-participant="{{ strtolower($video->participant_name ?? '') }}">

            <div class="card h-100 shadow-sm">
                <!-- Video Thumbnail -->
                <div class="position-relative">
                    <img src="{{ $video->thumbnail_url }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $video->title }}">

                    <!-- Status Badge -->
                    <span class="position-absolute top-0 end-0 m-2 badge 
                        @if($video->status === 'approved') bg-success
                        @elseif($video->status === 'rejected') bg-danger
                        @else bg-warning @endif">
                        @if($video->status === 'approved') ✅ Approved
                        @elseif($video->status === 'rejected') ❌ Rejected
                        @else ⏱️ Pending @endif
                    </span>

                    <!-- Play Button Overlay -->
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <button class="btn btn-light btn-lg rounded-circle opacity-75"
                            onclick="playVideo('{{ $video->youtube_id }}', '{{ $video->title }}', '{{ $video->youtube_url }}')">
                            <i class="bi bi-play-fill text-danger"></i>
                        </button>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title">{{ Str::limit($video->title, 50) }}</h6>

                    <div class="mb-2">
                        <small class="text-muted">
                            👤 {{ $video->participant_name ?? 'Unknown' }}<br>
                            🎯 {{ $video->event->title ?? 'No Event' }}<br>
                            📅 {{ $video->created_at->format('d M Y') }}
                        </small>
                    </div>

                    <div class="mb-2">
                        <small class="text-info">
                            👁️ {{ number_format($video->view_count) }} views •
                            ❤️ {{ number_format($video->like_count) }} likes
                        </small>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-auto">
                        <div class="btn-group w-100">
                            @if($video->status === 'pending')
                            <button class="btn btn-success btn-sm" data-action="approve" data-video-id="{{ $video->id }}">
                                ✅ Approve
                            </button>
                            <button class="btn btn-danger btn-sm" data-action="reject" data-video-id="{{ $video->id }}">
                                ❌ Reject
                            </button>
                            @else
                            <button class="btn btn-outline-info btn-sm" data-action="details" data-video-id="{{ $video->id }}">
                                📋 Details
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" data-action="change-status" data-video-id="{{ $video->id }}">
                                🔄 Change Status
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Load More Button -->
    @if($videos->hasMorePages())
    <div class="text-center mb-4">
        <button class="btn btn-outline-primary" onclick="loadMore()">
            Load More Videos
        </button>
    </div>
    @endif
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoTitle">Video Player</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9" id="videoContainer">
                    <!-- Video will be loaded here -->
                </div>
                <div class="mt-3 text-center">
                    <a id="youtubeLink" href="#" target="_blank" class="btn btn-danger">
                        <i class="bi bi-youtube"></i> Watch on YouTube
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Modal -->
<div class="modal fade" id="actionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="actionTitle">Quick Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="actionForm">
                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <textarea class="form-control" id="actionNotes" rows="3" placeholder="Add notes for this action..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmAction()">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Video Details Modal -->
<div class="modal fade" id="videoDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📋 Video Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="videoDetailsContent">
                <!-- Video details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let currentVideoId = null;
    let currentAction = null;

    // Initialize event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Action button listeners
        document.addEventListener('click', function(e) {
            if (e.target.hasAttribute('data-action')) {
                const action = e.target.getAttribute('data-action');
                const videoId = e.target.getAttribute('data-video-id');

                switch (action) {
                    case 'approve':
                        quickApprove(videoId);
                        break;
                    case 'reject':
                        quickReject(videoId);
                        break;
                    case 'details':
                        showDetails(videoId);
                        break;
                    case 'change-status':
                        changeStatus(videoId);
                        break;
                }
            }
        });
    });

    // Filter videos
    function filterVideos() {
        const eventFilter = document.getElementById('eventFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const searchText = document.getElementById('searchBox').value.toLowerCase();

        const cards = document.querySelectorAll('.video-card');

        cards.forEach(card => {
            let show = true;

            // Event filter
            if (eventFilter && card.dataset.event !== eventFilter) {
                show = false;
            }

            // Status filter
            if (statusFilter && card.dataset.status !== statusFilter) {
                show = false;
            }

            // Search filter
            if (searchText) {
                const title = card.dataset.title;
                const participant = card.dataset.participant;
                if (!title.includes(searchText) && !participant.includes(searchText)) {
                    show = false;
                }
            }

            card.style.display = show ? 'block' : 'none';
        });
    }

    // Play video with fallback
    function playVideo(youtubeId, title, youtubeUrl) {
        document.getElementById('videoTitle').textContent = title;
        document.getElementById('youtubeLink').href = youtubeUrl;

        const container = document.getElementById('videoContainer');

        // Try to load YouTube embed
        container.innerHTML = `
        <iframe src="https://www.youtube.com/embed/${youtubeId}?autoplay=1" 
                frameborder="0" allowfullscreen>
        </iframe>
    `;

        // Show modal
        new bootstrap.Modal(document.getElementById('videoModal')).show();

        // Fallback after 5 seconds if embed fails
        setTimeout(() => {
            const iframe = container.querySelector('iframe');
            if (iframe && iframe.style.display !== 'none') {
                // Check if iframe loaded
                try {
                    if (!iframe.contentDocument && !iframe.contentWindow) {
                        showVideoFallback(youtubeUrl, title);
                    }
                } catch (e) {
                    // Cross-origin restriction means it's probably loading
                }
            }
        }, 5000);
    }

    function showVideoFallback(youtubeUrl, title) {
        const container = document.getElementById('videoContainer');
        container.innerHTML = `
        <div class="text-center p-5 bg-light rounded">
            <i class="bi bi-youtube text-danger" style="font-size: 4rem;"></i>
            <h5 class="mt-3">YouTube Not Available</h5>
            <p class="text-muted">Click the button below to watch on YouTube</p>
            <a href="${youtubeUrl}" target="_blank" class="btn btn-danger btn-lg">
                <i class="bi bi-play-fill"></i> Watch on YouTube
            </a>
        </div>
    `;
    }

    // Quick approve
    function quickApprove(videoId) {
        currentVideoId = videoId;
        currentAction = 'approved';
        document.getElementById('actionTitle').textContent = '✅ Approve Video';
        new bootstrap.Modal(document.getElementById('actionModal')).show();
    }

    // Quick reject
    function quickReject(videoId) {
        currentVideoId = videoId;
        currentAction = 'rejected';
        document.getElementById('actionTitle').textContent = '❌ Reject Video';
        new bootstrap.Modal(document.getElementById('actionModal')).show();
    }

    // Show details
    function showDetails(videoId) {
        // Show loading state
        const content = document.getElementById('videoDetailsContent');
        content.innerHTML = `
            <div class="text-center p-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading video details...</p>
            </div>
        `;

        // Show modal immediately with loading
        new bootstrap.Modal(document.getElementById('videoDetailsModal')).show();

        // Fetch video details
        fetch(`/admin/video-contest/videos/${videoId}/details`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showVideoDetailsModal(data.video);
                } else {
                    content.innerHTML = `
                    <div class="alert alert-danger">
                        <h6>Error Loading Details</h6>
                        <p>${data.message || 'Failed to load video details'}</p>
                    </div>
                `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                content.innerHTML = `
                <div class="alert alert-danger">
                    <h6>Network Error</h6>
                    <p>Unable to connect to server. Please check your connection and try again.</p>
                    <button class="btn btn-sm btn-outline-danger" onclick="showDetails(${videoId})">
                        <i class="bi bi-arrow-clockwise"></i> Retry
                    </button>
                </div>
            `;
            });
    }

    // Show video details modal
    function showVideoDetailsModal(video) {
        const content = document.getElementById('videoDetailsContent');

        content.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <img src="${video.thumbnail_url || '/img/no-image.png'}" class="img-fluid rounded" alt="${video.title}" style="max-height: 200px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="text-center">
                        <a href="${video.youtube_url}" target="_blank" class="btn btn-danger">
                            <i class="bi bi-youtube"></i> Watch on YouTube
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6><strong>📹 Title:</strong></h6>
                    <p>${video.title || 'No Title'}</p>
                    
                    <h6><strong>👤 Participant:</strong></h6>
                    <p>${video.participant_name || 'Unknown'}</p>
                    
                    <h6><strong>🎯 Event:</strong></h6>
                    <p>${video.event?.title || 'No Event'}</p>
                    
                    <h6><strong>📊 Status:</strong></h6>
                    <span class="badge ${getStatusClass(video.status)}">${video.status.charAt(0).toUpperCase() + video.status.slice(1)}</span>
                    
                    <h6 class="mt-3"><strong>📅 Submitted:</strong></h6>
                    <p>${new Date(video.created_at).toLocaleDateString('id-ID')}</p>
                    
                    <h6><strong>📈 Statistics:</strong></h6>
                    <p>👁️ ${formatNumber(video.view_count)} views • ❤️ ${formatNumber(video.like_count)} likes</p>
                </div>
            </div>
            
            ${video.description ? `
            <div class="row mt-3">
                <div class="col-12">
                    <h6><strong>📝 Description:</strong></h6>
                    <p class="text-muted">${video.description}</p>
                </div>
            </div>
            ` : ''}
            
            ${video.admin_notes ? `
            <div class="row mt-3">
                <div class="col-12">
                    <h6><strong>📋 Admin Notes:</strong></h6>
                    <div class="alert alert-info">${video.admin_notes}</div>
                </div>
            </div>
            ` : ''}
        `;

        // Modal sudah dibuka sebelumnya dengan loading state
    }

    // Helper functions
    function getStatusClass(status) {
        switch (status) {
            case 'approved':
                return 'bg-success';
            case 'rejected':
                return 'bg-danger';
            default:
                return 'bg-warning';
        }
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num || 0);
    }

    // Change status
    function changeStatus(videoId) {
        const card = document.querySelector(`[data-video-id="${videoId}"]`).closest('.video-card');
        const currentStatus = card ? card.dataset.status : 'pending';

        let newStatus = 'pending';
        if (currentStatus === 'pending') newStatus = 'approved';
        else if (currentStatus === 'approved') newStatus = 'rejected';
        else if (currentStatus === 'rejected') newStatus = 'approved';

        currentVideoId = videoId;
        currentAction = newStatus;
        document.getElementById('actionTitle').textContent = `🔄 Change to ${newStatus.charAt(0).toUpperCase() + newStatus.slice(1)}`;
        new bootstrap.Modal(document.getElementById('actionModal')).show();
    }

    // Confirm action
    function confirmAction() {
        if (!currentVideoId || !currentAction) return;

        const notes = document.getElementById('actionNotes').value;
        const formData = new FormData();
        formData.append('status', currentAction);
        if (notes) formData.append('admin_notes', notes);

        fetch(`/admin/video-contest/${currentVideoId}/update-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('✅ Success', data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('❌ Error', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('❌ Error', 'Network error occurred', 'error');
            });

        bootstrap.Modal.getInstance(document.getElementById('actionModal')).hide();
    }

    // Simple toast notification
    function showToast(title, message, type) {
        const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}:</strong> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }

        container.insertAdjacentHTML('beforeend', toastHtml);
        const toast = container.lastElementChild;
        new bootstrap.Toast(toast).show();

        toast.addEventListener('hidden.bs.toast', () => toast.remove());
    }

    // Export data
    function exportData() {
        const eventFilter = document.getElementById('eventFilter').value;
        if (!eventFilter) {
            showToast('⚠️ Warning', 'Please select an event first', 'warning');
            return;
        }

        const event = document.querySelector(`#eventFilter option[value="${eventFilter}"]`);
        const eventSlug = event ? event.textContent.toLowerCase().replace(/\s+/g, '-') : 'videos';

        // Simple export - just download as CSV
        const url = `/admin/video-contest/events/${eventSlug}/export?format=csv`;
        window.open(url, '_blank');
    }

    // Refresh data
    function refreshData() {
        location.reload();
    }
</script>
@endsection