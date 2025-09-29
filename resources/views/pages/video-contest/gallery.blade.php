@extends('layouts.app')

@section('title', 'Lomba Video - Daftar Video')

@section('styles')
<style>
    /* Video Grid Layout Fix */
    .video-gallery-row {
        display: flex;
        flex-wrap: wrap;
        margin-left: -15px;
        margin-right: -15px;
    }

    .video-gallery-row>[class*="col-"] {
        display: flex;
        padding-left: 15px;
        padding-right: 15px;
    }

    /* Video Contest Gallery Styles */
    .video-contest-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .video-contest-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .video-contest-header .container {
        position: relative;
        z-index: 2;
    }

    .video-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        border-radius: 20px;
        overflow: hidden;
        background: white;
        position: relative;
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
        margin-bottom: 30px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .video-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .video-thumbnail {
        position: relative;
        height: 220px;
        overflow: hidden;
        cursor: pointer;
    }

    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .video-card:hover .video-thumbnail img {
        transform: scale(1.05);
    }

    .video-play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: all 0.3s ease;
    }

    .video-card:hover .video-play-overlay {
        background: rgba(255, 0, 0, 0.9);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-status {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-approved {
        background: #28a745;
        color: white;
    }

    .status-pending {
        background: #ffc107;
        color: #212529;
    }

    .status-rejected {
        background: #dc3545;
        color: white;
    }

    .video-info {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .video-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
        line-height: 1.4;
        height: 2.8em;
        /* Fixed height for 2 lines */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .video-description {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
        line-height: 1.5;
        height: 3em;
        /* Fixed height for 2 lines */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        flex-grow: 1;
    }

    .video-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #eee;
        margin-top: auto;
        /* Push to bottom */
    }

    .video-likes {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
    }

    .video-likes i {
        color: #e74c3c;
        font-size: 16px;
    }

    .video-author {
        font-size: 13px;
        color: #888;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 120px;
    }

    .filter-tabs {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 8px;
        margin-bottom: 30px;
    }

    .filter-tabs .nav-link {
        border: none;
        border-radius: 10px;
        padding: 12px 24px;
        font-weight: 500;
        color: #666;
        transition: all 0.3s ease;
        margin: 0 4px;
    }

    .filter-tabs .nav-link.active {
        background: #667eea;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .submit-video-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        margin-right: 15px;
    }

    .submit-video-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .leaderboard-btn {
        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        border: 2px solid #fcb69f;
        padding: 12px 30px;
        border-radius: 25px;
        color: #d67e2c;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .leaderboard-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(252, 182, 159, 0.4);
        color: #d67e2c;
        text-decoration: none;
    }

    .contest-info {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .contest-stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
        margin-top: 20px;
    }

    .contest-stat {
        flex: 1;
    }

    .contest-stat h3 {
        color: #667eea;
        margin-bottom: 5px;
    }

    .contest-stat p {
        color: #666;
        margin: 0;
        font-size: 14px;
    }

    .search-form {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .search-form .form-control {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 15px;
    }

    .search-form .btn {
        border-radius: 10px;
        padding: 12px 24px;
    }

    .pagination {
        justify-content: center;
        margin-top: 40px;
    }

    .pagination .page-link {
        border: none;
        border-radius: 10px;
        margin: 0 4px;
        padding: 10px 16px;
        color: #667eea;
        font-weight: 500;
    }

    .pagination .page-link:hover {
        background: #667eea;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: #667eea;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    /* Animation delays */
    .video-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .video-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .video-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .video-card:nth-child(4) {
        animation-delay: 0.4s;
    }

    .video-card:nth-child(5) {
        animation-delay: 0.5s;
    }

    .video-card:nth-child(6) {
        animation-delay: 0.6s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .video-contest-header {
            padding: 60px 0;
        }

        .contest-stats {
            flex-direction: column;
            gap: 20px;
        }

        .filter-tabs .nav-link {
            font-size: 14px;
            padding: 10px 16px;
        }

        .video-card {
            margin-bottom: 20px;
        }

        .video-thumbnail {
            height: 200px;
        }

        .video-title {
            font-size: 16px;
            height: 2.4em;
        }

        .video-description {
            font-size: 13px;
            height: 2.6em;
        }

        .video-author {
            max-width: 100px;
        }
    }

    /* Enhanced YouTube Integrated Like Button */
    .youtube-integrated-like {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .youtube-integrated-like.processing {
        pointer-events: none;
    }

    .youtube-integrated-like.processing::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: shimmer 1s infinite;
    }

    .youtube-integrated-like.youtube-liked {
        background: linear-gradient(135deg, #ff0000, #cc0000) !important;
        border-color: #ff0000 !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }

    .youtube-integrated-like.youtube-liked i {
        color: white !important;
    }

    .youtube-integrated-like:not(.youtube-liked):hover {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        border-color: #ff0000;
        color: white;
    }

    .youtube-integrated-like:not(.youtube-liked):hover i {
        color: white !important;
    }

    @keyframes heartPulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }

    .youtube-integrated-like.liked i.fa-heart {
        animation: heartPulse 0.6s ease-in-out;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }
</style>
@endsection

@section('content')
<!-- Video Contest Header -->
<div class="video-contest-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 font-weight-bold mb-4">{{ $event->title }}</h1>
                <p class="lead mb-4">{{ $event->description }}</p>
                <div class="button-group">
                    @if($event->submission_open)
                    <a href="{{ route('video-contest.submit', $event) }}" class="submit-video-btn">
                        <i class="fas fa-video mr-2"></i> Submit Video Anda
                    </a>
                    @endif
                    <a href="{{ route('video-contest.leaderboard', $event) }}" class="leaderboard-btn">
                        <i class="fas fa-trophy mr-2"></i> Lihat Leaderboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- Contest Info -->
    <div class="contest-info">
        <div class="row">
            <div class="col-md-8">
                <h3 class="mb-3">Informasi Lomba</h3>
                <div class="row">
                    <div class="col-sm-6">
                        <p><strong>Periode Submisi:</strong><br>
                            @if($event->submission_start_date && $event->submission_end_date)
                            {{ $event->submission_start_date->format('d M Y') }} - {{ $event->submission_end_date->format('d M Y') }}
                            @else
                            <span class="text-muted">Belum ditentukan</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong>Periode Voting:</strong><br>
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i>
                                Aktif sampai event berakhir
                            </span>
                            <small class="d-block text-muted">Voting langsung aktif setelah video disetujui</small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contest-stats">
                    <div class="contest-stat">
                        <h3>{{ $totalVideos }}</h3>
                        <p>Total Video</p>
                    </div>
                    <div class="contest-stat">
                        <h3>{{ $totalLikes }}</h3>
                        <p>Total Likes</p>
                    </div>
                    <div class="contest-stat">
                        <h3>{{ $totalParticipants }}</h3>
                        <p>Peserta</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="search-form">
        <form method="GET" action="{{ route('video-contest.gallery', $event) }}">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari video..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search mr-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-tabs filter-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ request('sort') == 'latest' || !request('sort') ? 'active' : '' }}"
                href="{{ route('video-contest.gallery', $event) }}?sort=latest">
                Terbaru
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('sort') == 'popular' ? 'active' : '' }}"
                href="{{ route('video-contest.gallery', $event) }}?sort=popular">
                Terpopuler
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('sort') == 'most_liked' ? 'active' : '' }}"
                href="{{ route('video-contest.gallery', $event) }}?sort=most_liked">
                Paling Disukai
            </a>
        </li>
    </ul>

    <!-- Videos Grid -->
    <div class="row video-gallery-row">
        @forelse($videos as $video)
        <div class="col-lg-4 col-md-6 mb-4 d-flex">
            <div class="video-card w-100">
                <div class="video-thumbnail" onclick="openVideoModal('{{ $video->youtube_url }}', '{{ $video->title }}')">
                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}">
                    <div class="video-play-overlay">
                        <i class="fas fa-play"></i>
                    </div>
                    <div class="video-status status-{{ $video->status }}">
                        @if($video->status == 'approved')
                        Disetujui
                        @elseif($video->status == 'pending')
                        Menunggu
                        @else
                        Ditolak
                        @endif
                    </div>
                </div>
                <div class="video-info">
                    <h5 class="video-title">{{ $video->title }}</h5>
                    <p class="video-description">{{ Str::limit($video->description, 100) }}</p>
                    <div class="video-stats">
                        <div class="video-likes">
                            <i class="fas fa-heart"></i>
                            <span>{{ $video->like_count }}</span>
                        </div>
                        <div class="video-author">
                            oleh {{ $video->participant_name ?? 'Peserta' }}
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('video-contest.detail', [$event, $video]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye mr-1"></i> Lihat Detail
                        </a>
                        @if($video->status == 'approved' && $event->voting_open)
                        <button class="btn btn-sm btn-outline-danger like-btn youtube-integrated-like"
                            data-video-id="{{ $video->id }}"
                            data-youtube-id="{{ $video->youtube_id }}"
                            data-liked="{{ $video->user_liked ? 'true' : 'false' }}">
                            <i class="fas fa-heart {{ $video->user_liked ? 'text-danger' : '' }}"></i>
                            <span class="like-count">{{ $video->like_count }}</span>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-video fa-3x text-muted mb-3"></i>
                <h4>Belum ada video</h4>
                <p class="text-muted">Belum ada video yang disubmit untuk lomba ini.</p>
                @if($event->submission_open)
                <a href="{{ route('video-contest.submit', $event) }}" class="submit-video-btn">
                    <i class="fas fa-plus mr-2"></i> Jadilah yang pertama!
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($videos->hasPages())
    <div class="d-flex justify-content-center">
        {{ $videos->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalLabel">Video Player</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" id="videoFrame" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/video-utils-smart.js') }}"></script>
<script>
    // Video Modal functionality
    function openVideoModal(youtubeUrl, title) {
        const modal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');
        const modalTitle = document.getElementById('videoModalLabel');

        // Set title
        modalTitle.textContent = title;

        // Convert YouTube URL to embed URL
        let embedUrl = '';
        if (youtubeUrl.includes('youtube.com/watch?v=')) {
            const videoId = youtubeUrl.split('v=')[1].split('&')[0];
            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        } else if (youtubeUrl.includes('youtu.be/')) {
            const videoId = youtubeUrl.split('youtu.be/')[1].split('?')[0];
            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        } else {
            embedUrl = youtubeUrl;
        }

        // Set iframe source
        videoFrame.src = embedUrl;

        // Show modal
        $('#videoModal').modal('show');
    }

    // Close modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const videoModal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');

        // Handle modal close events
        $('#videoModal').on('hidden.bs.modal', function() {
            // Stop video by clearing src
            videoFrame.src = '';
        });

        // Handle close button click
        const closeButtons = videoModal.querySelectorAll('[data-dismiss="modal"], .close');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                $('#videoModal').modal('hide');
            });
        });

        // Handle escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && $('#videoModal').hasClass('show')) {
                $('#videoModal').modal('hide');
            }
        });
    });

    // YouTube Integrated Like functionality
    document.addEventListener('DOMContentLoaded', function() {
        const likeButtons = document.querySelectorAll('.youtube-integrated-like');

        likeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const videoId = this.dataset.videoId;
                const youtubeId = this.dataset.youtubeId;
                const isLiked = this.dataset.liked === 'true';

                // Add processing state
                this.classList.add('processing');

                // First, do local like
                fetch(`{{ route('video-contest.like', $event) }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            video_id: videoId,
                            action: isLiked ? 'unlike' : 'like'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const heartIcon = this.querySelector('.fas.fa-heart');
                            const likeCount = this.querySelector('.like-count');

                            if (data.liked) {
                                heartIcon.classList.add('text-danger');
                                this.dataset.liked = 'true';
                                this.classList.add('liked');

                                // If liked, also try to like on YouTube
                                this.tryYouTubeLike(youtubeId);
                            } else {
                                heartIcon.classList.remove('text-danger');
                                this.dataset.liked = 'false';
                                this.classList.remove('liked');
                                this.classList.remove('youtube-liked');
                            }

                            likeCount.textContent = data.like_count;
                        } else {
                            // Handle authentication error from backend
                            if (data.auth_url) {
                                // Redirect to Google login with return URL
                                window.location.href = data.auth_url;
                            } else if (data.message && data.message.includes('Google')) {
                                // Fallback: redirect to general Google auth with return URL
                                const returnUrl = encodeURIComponent(window.location.href);
                                window.location.href = `{{ route('auth.google') }}?return_url=${returnUrl}`;
                            } else {
                                alert(data.message || 'Terjadi kesalahan');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan jaringan');
                    })
                    .finally(() => {
                        this.classList.remove('processing');
                    });
            });

            // Add YouTube like method to button
            button.tryYouTubeLike = function(youtubeId) {
                // Try to like on YouTube via API
                fetch('/api/youtube/like', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            video_id: youtubeId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.classList.add('youtube-liked');
                            showToast('Berhasil like di YouTube juga! ❤️', 'success');
                        } else {
                            showToast('Like lokal berhasil. YouTube like gagal, tapi tidak masalah!', 'info');
                        }
                    })
                    .catch(error => {
                        console.error('YouTube like error:', error);
                        showToast('Like lokal berhasil. YouTube like tidak tersedia saat ini.', 'info');
                    });
            };
        });
    });

    // Toast notification function
    function showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `gallery-toast gallery-toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        // Add styles
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
            color: white;
            padding: 12px 16px;
            border-radius: 5px;
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
            max-width: 280px;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        `;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        }, 100);

        // Remove after delay
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    document.body.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }
</script>
@endsection