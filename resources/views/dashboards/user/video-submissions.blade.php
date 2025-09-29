@extends('layouts.app')

@section('title', 'My Video Submissions - Event Desa')

@push('styles')
<style>
    .video-submissions-container {
        padding: 1rem;
        background-color: #f8f9fa;
    }

    /* Header Section */
    .page-header {
        margin-bottom: 1.5rem;
    }

    .page-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #495057;
        margin-bottom: 0.25rem;
    }

    .page-header p {
        color: #6c757d;
        margin: 0;
        font-size: 0.9rem;
    }

    /* Stats Cards */
    .stats-row {
        margin-bottom: 1.5rem;
    }

    .stat-card {
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
        color: white;
        border: none;
    }

    .stat-card h2 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.25rem;
    }

    .stat-card small {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    .stat-card.bg-primary {
        background-color: #6f7ba4 !important;
    }

    .stat-card.bg-warning {
        background-color: #f1c40f !important;
        color: #2c3e50 !important;
    }

    .stat-card.bg-success {
        background-color: #27ae60 !important;
    }

    .stat-card.bg-danger {
        background-color: #e74c3c !important;
    }

    /* Filter Controls */
    .filter-controls {
        margin-bottom: 1.5rem;
    }

    .filter-controls .form-control {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }

    .filter-controls .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Video Cards */
    .video-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease-in-out;
        border: 1px solid #dee2e6;
        overflow: hidden;
        margin-bottom: 2rem;
        height: 100%;
    }

    .video-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .video-thumbnail {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f8f9fa;
    }

    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.3s;
    }

    .video-card:hover .video-thumbnail img {
        opacity: 0.9;
    }

    .play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s;
    }

    .video-card:hover .play-overlay {
        transform: translate(-50%, -50%) scale(1.1);
        background: rgba(0, 0, 0, 0.8);
    }

    .status-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: #ffc107;
        color: #000;
    }

    .status-approved {
        background: #28a745;
        color: white;
    }

    .status-rejected {
        background: #dc3545;
        color: white;
    }

    .video-info {
        padding: 1.25rem;
    }

    .video-title {
        font-size: 1rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-clamp: 2;
        overflow: hidden;
    }

    .video-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
        font-size: 0.8rem;
        color: #6c757d;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .meta-item i {
        color: #007bff;
        font-size: 0.75rem;
    }

    .video-stats {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1rem;
        font-size: 0.8rem;
    }

    .stat-item {
        background: #f8f9fa;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        border: 1px solid #e9ecef;
    }

    .stat-item i {
        color: #007bff;
        font-size: 0.75rem;
    }

    .video-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.5rem;
    }

    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-weight: 500;
        border: 1px solid transparent;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0069d9;
        border-color: #0062cc;
        color: white;
    }

    .btn-outline-primary {
        background-color: transparent;
        border-color: #007bff;
        color: #007bff;
    }

    .btn-outline-primary:hover {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .admin-notes {
        background: #f8d7da;
        border-left: 4px solid #dc3545;
        padding: 0.75rem;
        margin-top: 0.75rem;
        border-radius: 0 4px 4px 0;
        font-size: 0.8rem;
        color: #721c24;
    }

    .admin-notes strong {
        color: #dc3545;
        display: block;
        margin-bottom: 0.25rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: 1px solid #dee2e6;
    }

    .empty-state i {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: #495057;
        margin-bottom: 0.75rem;
        font-weight: 600;
        font-size: 1.25rem;
    }

    .empty-state p {
        color: #6c757d;
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .video-submissions-container {
            padding: 0.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-card h2 {
            font-size: 1.5rem;
        }

        .video-thumbnail {
            height: 160px;
        }

        .filter-controls .row>div {
            margin-bottom: 0.75rem;
        }
    }
</style>
@endpush

@section('content')
<div class="video-submissions-container">
    <div class="container-fluid px-4">
        <!-- Header -->
        <div class="page-header">
            <h1>🎥 My Video Submissions</h1>
            <p>Kelola video submission dengan mudah</p>
        </div>

        <!-- Quick Stats -->
        <div class="row stats-row">
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body">
                        <h2>{{ $submissions->count() }}</h2>
                        <small>Total Videos</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-warning text-dark">
                    <div class="card-body">
                        <h2>{{ $submissions->where('status', 'pending')->count() }}</h2>
                        <small>Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body">
                        <h2>{{ $submissions->where('status', 'approved')->count() }}</h2>
                        <small>Approved</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="card-body">
                        <h2>{{ $submissions->where('status', 'rejected')->count() }}</h2>
                        <small>Rejected</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filter-controls">
            <div class="row">
                <div class="col-md-4">
                    <select class="form-control" id="eventFilter" onchange="filterVideos()">
                        <option value="">🎯 All Events</option>
                        @foreach($submissions->groupBy('event_title') as $eventTitle => $group)
                        <option value="{{ $eventTitle }}">{{ $eventTitle }}</option>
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
        </div>

        <!-- Video Submissions Grid -->
        <div id="videoContainer">
            @if($submissions->count() > 0)
            <div class="row g-4" id="videoGrid">
                @foreach($submissions as $submission)
                <div class="col-lg-4 col-md-6 mb-4 video-item"
                    data-event="{{ $submission['event_title'] }}"
                    data-status="{{ $submission['status'] }}"
                    data-title="{{ strtolower($submission['title']) }}">

                    <div class="card video-card h-100 shadow-sm">
                        <!-- Video Thumbnail -->
                        <div class="video-thumbnail">
                            @if($submission['thumbnail_url'])
                            <img src="{{ $submission['thumbnail_url'] }}" class="card-img-top" alt="{{ $submission['title'] }}">
                            @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                <i class="fas fa-video fa-3x text-muted opacity-50"></i>
                            </div>
                            @endif

                            <!-- Status Badge -->
                            <span class="status-badge status-{{ $submission['status'] }}">
                                @if($submission['status'] === 'pending')
                                ⏱️ Pending
                                @elseif($submission['status'] === 'approved')
                                ✅ Approved
                                @elseif($submission['status'] === 'rejected')
                                ❌ Rejected
                                @endif
                            </span>

                            <!-- Play Button Overlay -->
                            <div class="play-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body d-flex flex-column p-0">
                            <div class="video-info">
                                <h6 class="video-title">{{ Str::limit($submission['title'], 50) }}</h6>

                                <!-- Meta Info -->
                                <div class="video-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>{{ \Carbon\Carbon::parse($submission['created_at'])->format('M d, Y') }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-trophy"></i>
                                        <span>{{ Str::limit($submission['event_title'], 20) }}</span>
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="video-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-eye"></i>
                                        <span>{{ number_format($submission['view_count'] ?? 0) }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-heart"></i>
                                        <span>{{ number_format($submission['like_count'] ?? 0) }}</span>
                                    </div>
                                </div>

                                <!-- Admin Notes -->
                                @if($submission['admin_notes'] && $submission['status'] === 'rejected')
                                <div class="admin-notes">
                                    <strong><i class="fas fa-exclamation-triangle me-1"></i>Admin Notes:</strong>
                                    {{ $submission['admin_notes'] }}
                                </div>
                                @endif

                                <!-- Quick Actions -->
                                <div class="video-actions">
                                    @if($submission['status'] === 'approved' && $submission['video_url'])
                                    <a href="{{ $submission['video_url'] }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-play"></i> Watch
                                    </a>
                                    @endif
                                    @if($submission['youtube_url'])
                                    <a href="{{ $submission['youtube_url'] }}" target="_blank" class="btn btn-danger btn-sm">
                                        <i class="fab fa-youtube"></i> YouTube
                                    </a>
                                    @endif
                                    @if($submission['contest_url'])
                                    <a href="{{ $submission['contest_url'] }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-trophy"></i> Contest
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <i class="fas fa-video-slash"></i>
                <h3>No Video Submissions Yet</h3>
                <p>You haven't submitted any videos to video contests yet.<br>Start participating in video contests to see your submissions here!</p>
                <a href="{{ route('home') }}#video-contests" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i>
                    Browse Video Contests
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Filter videos function
    function filterVideos() {
        const eventFilter = document.getElementById('eventFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const searchText = document.getElementById('searchBox').value.toLowerCase();

        const cards = document.querySelectorAll('.video-item');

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
                if (!title.includes(searchText)) {
                    show = false;
                }
            }

            card.style.display = show ? 'block' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Video card hover effects
        const videoCards = document.querySelectorAll('.video-card');
        videoCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Click to play video
        document.querySelectorAll('.video-thumbnail').forEach(thumbnail => {
            thumbnail.style.cursor = 'pointer';

            thumbnail.addEventListener('click', function() {
                const card = this.closest('.video-card');
                const watchBtn = card.querySelector('.btn-success');
                const youtubeBtn = card.querySelector('.btn-danger');

                if (watchBtn) {
                    window.location.href = watchBtn.href;
                } else if (youtubeBtn) {
                    window.open(youtubeBtn.href, '_blank');
                }
            });
        });

        // Initialize hover effects for play overlay
        document.querySelectorAll('.play-overlay').forEach(overlay => {
            const card = overlay.closest('.video-card');

            card.addEventListener('mouseenter', function() {
                overlay.style.transform = 'translate(-50%, -50%) scale(1.1)';
            });

            card.addEventListener('mouseleave', function() {
                overlay.style.transform = 'translate(-50%, -50%) scale(1)';
            });
        });
    });
</script>
@endsection