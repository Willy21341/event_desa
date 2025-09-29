@extends('layouts.app')

@section('title', $video->title . ' - ' . $event->title)

@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta property="og:title" content="{{ $video->title }}">
<meta property="og:description" content="{{ $video->description }}">
<meta property="og:image" content="{{ $video->thumbnail_url }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="video.other">
<meta name="twitter:card" content="summary_large_image">
@endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    .video-detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        position: relative;
        overflow: hidden;
    }

    .video-detail-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .video-detail-header .container {
        position: relative;
        z-index: 2;
    }

    .video-player-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        margin-top: -30px;
        position: relative;
        z-index: 3;
    }

    .video-player {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio */
        overflow: hidden;
    }

    .video-player iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .video-info {
        padding: 30px;
    }

    .video-title {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .video-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .video-author {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .author-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .author-info h6 {
        margin: 0;
        font-weight: 600;
        color: #333;
    }

    .author-info small {
        color: #666;
    }

    .video-stats {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .video-stat {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .video-stat i {
        color: #667eea;
    }

    .video-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-approved {
        background: #d4edda;
        color: #155724;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .video-description {
        color: #555;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .video-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }

    .like-btn {
        background: white;
        border: 2px solid #e9ecef;
        color: #666;
        padding: 12px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .like-btn:hover {
        border-color: #e74c3c;
        color: #e74c3c;
        text-decoration: none;
    }

    .like-btn.liked {
        background: #e74c3c;
        border-color: #e74c3c;
        color: white;
    }

    .like-btn.liked:hover {
        background: #c0392b;
    }

    .youtube-like-btn {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .youtube-like-btn:hover {
        background: linear-gradient(135deg, #cc0000, #aa0000);
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
    }

    .youtube-like-btn i.fab {
        font-size: 16px;
    }

    .youtube-like-btn i.fas {
        font-size: 14px;
        margin-left: -4px;
    }

    .youtube-like-btn.processing {
        opacity: 0.7;
        pointer-events: none;
    }

    .youtube-like-btn.processing:after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .share-btn {
        background: white;
        border: 2px solid #e9ecef;
        color: #666;
        padding: 12px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .share-btn:hover {
        border-color: #3498db;
        color: #3498db;
        text-decoration: none;
    }

    .watch-on-youtube {
        background: #ff0000;
        color: white;
        padding: 12px 20px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .watch-on-youtube:hover {
        background: #cc0000;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .contest-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .contest-info h5 {
        color: #667eea;
        margin-bottom: 15px;
    }

    .more-videos {
        margin-top: 50px;
    }

    .more-videos h4 {
        color: #333;
        margin-bottom: 30px;
    }

    .video-card-small {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .video-card-small:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .video-card-small .video-thumbnail {
        height: 120px;
        overflow: hidden;
        position: relative;
    }

    .video-card-small .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-card-small .video-info {
        padding: 15px;
    }

    .video-card-small .video-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        line-height: 1.3;
    }

    .video-card-small .video-stats {
        font-size: 13px;
        color: #666;
        gap: 15px;
    }

    .social-share {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .social-share h6 {
        margin-bottom: 15px;
        color: #333;
    }

    .social-share-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .social-share-btn {
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .social-share-btn.facebook {
        background: #3b5998;
        color: white;
    }

    .social-share-btn.twitter {
        background: #1da1f2;
        color: white;
    }

    .social-share-btn.whatsapp {
        background: #25d366;
        color: white;
    }

    .social-share-btn.telegram {
        background: #0088cc;
        color: white;
    }

    .social-share-btn:hover {
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }

    .back-to-gallery {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 20px;
        margin-right: 15px;
        transition: all 0.3s ease;
    }

    .back-to-gallery:hover {
        color: #5a6fd8;
        text-decoration: none;
        transform: translateX(-5px);
    }

    .leaderboard-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #f39c12;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .leaderboard-link:hover {
        color: #e67e22;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .video-detail-header {
            padding: 40px 0;
        }

        .video-title {
            font-size: 24px;
        }

        .video-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .video-actions {
            flex-direction: column;
        }

        .like-btn,
        .share-btn,
        .watch-on-youtube {
            justify-content: center;
        }

        .social-share-buttons {
            justify-content: center;
        }
    }

    /* Like Button Styles - matching desa system */
    .like-button {
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        border: 2px solid #e9ecef;
        color: #666;
        padding: 12px 20px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .like-button:hover {
        transform: scale(1.05);
        border-color: #ff0000;
        color: #ff0000;
        text-decoration: none;
    }

    .like-button.liked {
        background: #ff0000;
        border-color: #ff0000;
        color: white;
        animation: likeEffect 0.4s ease;
    }

    .like-button.liked .bi-heart-fill {
        color: white !important;
    }

    .like-button.liked:hover {
        background: #cc0000;
        border-color: #cc0000;
    }

    @keyframes likeEffect {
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

    /* Like Animation Styles - matching desa system */
    @keyframes likeAnimation {
        0% {
            transform: scale(1);
        }

        25% {
            transform: scale(1.2);
        }

        50% {
            transform: scale(0.95);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes popAnimation {
        0% {
            transform: translateY(0);
            opacity: 1;
        }

        100% {
            transform: translateY(-20px);
            opacity: 0;
        }
    }

    .like-button.animate i {
        animation: likeAnimation 0.5s ease forwards;
    }

    .like-pop {
        position: absolute;
        color: #ff0000;
        font-size: 1.2rem;
        pointer-events: none;
        z-index: 1000;
    }

    .like-pop.animate {
        animation: popAnimation 0.8s ease-out forwards;
    }

    .like-button.processing {
        opacity: 0.7;
        pointer-events: none;
    }

    .like-button.processing::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: shimmer 1s infinite;
    }

    /* Enhanced YouTube Integrated Like Button for Detail */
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
        box-shadow: 0 8px 20px rgba(255, 0, 0, 0.4);
        transform: translateY(-2px);
    }

    .youtube-integrated-like.youtube-liked i {
        color: white !important;
    }

    .youtube-integrated-like.youtube-liked span {
        color: white !important;
    }

    .youtube-integrated-like:not(.youtube-liked):hover {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        border-color: #ff0000;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
    }

    .youtube-integrated-like:not(.youtube-liked):hover i,
    .youtube-integrated-like:not(.youtube-liked):hover span {
        color: white !important;
    }

    @keyframes heartBeat {

        0%,
        100% {
            transform: scale(1);
        }

        25% {
            transform: scale(1.1);
        }

        50% {
            transform: scale(1.2);
        }

        75% {
            transform: scale(1.1);
        }
    }

    .youtube-integrated-like.liked i.fa-heart {
        animation: heartBeat 0.8s ease-in-out;
    }

    /* Like Animation Styles - matching desa system */
    @keyframes likeAnimation {
        0% {
            transform: scale(1);
        }

        25% {
            transform: scale(1.2);
        }

        50% {
            transform: scale(0.95);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes popAnimation {
        0% {
            transform: translateY(0);
            opacity: 1;
        }

        100% {
            transform: translateY(-20px);
            opacity: 0;
        }
    }

    .youtube-integrated-like.animate i {
        animation: likeAnimation 0.5s ease forwards;
    }

    .like-pop {
        position: absolute;
        color: #e74c3c;
        font-size: 1.2rem;
        pointer-events: none;
        z-index: 1000;
    }

    .like-pop.animate {
        animation: popAnimation 0.8s ease-out forwards;
    }

    /* Enhanced like button hover effects */
    .youtube-integrated-like:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
    }

    .youtube-integrated-like.processing {
        opacity: 0.7;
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

    /* Real-time data styles */
    .video-stat {
        transition: all 0.3s ease;
    }

    .video-stat.updating {
        color: #667eea;
        transform: scale(1.05);
    }

    .video-stat .sync-icon {
        animation: none;
        transition: all 0.3s ease;
    }

    .video-stat.syncing .sync-icon {
        animation: spin 1s linear infinite;
        color: #667eea;
    }

    .last-updated {
        transition: opacity 0.3s ease;
    }

    .last-updated.fresh {
        color: #28a745 !important;
        font-weight: 500;
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes numberUpdate {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
            color: #667eea;
        }

        100% {
            transform: scale(1);
        }
    }

    .number-updating {
        animation: numberUpdate 0.5s ease;
    }

    .sync-status {
        font-size: 11px;
        opacity: 0.7;
    }

    .realtime-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        animation: pulse 2s infinite;
        margin-left: 5px;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }

        100% {
            opacity: 1;
        }
    }
</style>
@endsection

@section('content')
<!-- Video Detail Header -->
<div class="video-detail-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <a href="{{ route('video-contest.gallery', $event) }}" class="back-to-gallery">
                    <i class="fas fa-arrow-left"></i> Kembali ke Galeri
                </a>
                <a href="{{ route('video-contest.leaderboard', $event) }}" class="leaderboard-link">
                    <i class="fas fa-trophy"></i> Lihat Leaderboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Video Player -->
            <div class="video-player-container">
                <div class="video-player">
                    <iframe src="{{ $video->embed_url }}"
                        allowfullscreen></iframe>
                </div>

                <div class="video-info">
                    <h1 class="video-title">{{ $video->title }}</h1>

                    <div class="video-meta">
                        <div class="video-author">
                            <div class="author-avatar">
                                {{ strtoupper(substr($video->participant_name ?? 'P', 0, 1)) }}
                            </div>
                            <div class="author-info">
                                <h6>{{ $video->participant_name ?? 'Peserta' }}</h6>
                                <small>{{ $video->created_at->format('d M Y') }}</small>
                            </div>
                        </div>

                        <div class="video-stats">
                            <div class="video-stat">
                                <i class="fas fa-heart"></i>
                                <span class="video-like-count" data-original="{{ $video->like_count }}">{{ $video->like_count }}</span>
                                <span> likes</span>
                            </div>
                            <div class="video-stat">
                                <i class="fas fa-eye"></i>
                                <span class="video-view-count" data-original="{{ $video->view_count }}">{{ number_format($video->view_count) }}</span>
                                <span> views</span>
                            </div>
                            <div class="video-stat">
                                <i class="fas fa-clock"></i>
                                <span class="video-duration" data-original="{{ $video->getFormattedDurationAttribute() }}">{{ $video->getFormattedDurationAttribute() }}</span>
                            </div>
                            <div class="video-stat sync-status">
                                <i class="fas fa-sync-alt sync-icon"></i>
                                <span class="last-updated" style="font-size: 11px; color: #999;"></span>
                            </div>
                        </div>

                        <div class="video-status status-{{ $video->status }}">
                            @if($video->status == 'approved')
                            <i class="fas fa-check-circle"></i> Disetujui
                            @elseif($video->status == 'pending')
                            <i class="fas fa-clock"></i> Menunggu Review
                            @else
                            <i class="fas fa-times-circle"></i> Ditolak
                            @endif
                        </div>
                    </div>

                    @if($video->description)
                    <div class="video-description">
                        {!! nl2br(e($video->description)) !!}
                    </div>
                    @endif

                    <div class="video-actions">
                        @if($video->status == 'approved')
                        @if(session('google_user'))
                        <div class="like-btn like-button {{ $hasLiked ? 'liked' : '' }}"
                            data-video-id="{{ $video->id }}"
                            data-youtube-id="{{ $video->youtube_id }}">
                            <i class="bi {{ $hasLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            <span class="like-count">{{ number_format($video->like_count) }}</span>
                        </div>
                        @else
                        <a href="{{ route('auth.google', ['return_url' => url()->current()]) }}" class="like-btn">
                            <i class="bi bi-heart"></i>
                            <span>{{ $video->like_count }}</span>
                            <span>Login dengan Google untuk Like</span>
                        </a>
                        @endif
                        @endif

                        <button class="share-btn" onclick="toggleShareMenu()">
                            <i class="fas fa-share"></i>
                            <span>Share</span>
                        </button>

                        <a href="{{ $video->youtube_url }}" target="_blank" class="watch-on-youtube">
                            <i class="fab fa-youtube"></i>
                            <span>Tonton di YouTube</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Contest Info -->
            <div class="contest-info">
                <h5><i class="fas fa-trophy mr-2"></i> {{ $event->title }}</h5>
                <p class="mb-3">{{ $event->description }}</p>

                @if($event->voting_open)
                <div class="alert alert-info mb-3">
                    <i class="fas fa-vote-yea mr-2"></i>
                    <strong>Voting sedang berlangsung!</strong><br>
                    @if($event->voting_end_date)
                    Berakhir: {{ $event->voting_end_date->format('d M Y H:i') }}
                    @endif
                </div>
                @endif

                <div class="row text-center">
                    <div class="col-6">
                        <h6 class="text-primary">{{ $event->videos()->approved()->count() }}</h6>
                        <small>Video</small>
                    </div>
                    <div class="col-6">
                        <h6 class="text-primary">{{ $event->videos()->approved()->sum('like_count') }}</h6>
                        <small>Total Likes</small>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('video-contest.leaderboard', $event) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-trophy mr-2"></i> Lihat Leaderboard
                    </a>
                </div>
            </div>

            <!-- Social Share -->
            <div class="social-share" id="shareMenu" style="display: none;">
                <h6><i class="fas fa-share-alt mr-2"></i> Bagikan Video</h6>
                <div class="social-share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                        target="_blank" class="social-share-btn facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($video->title) }}"
                        target="_blank" class="social-share-btn twitter">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($video->title . ' - ' . url()->current()) }}"
                        target="_blank" class="social-share-btn whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($video->title) }}"
                        target="_blank" class="social-share-btn telegram">
                        <i class="fab fa-telegram"></i> Telegram
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- More Videos -->
    <div class="more-videos">
        <h4><i class="fas fa-play-circle mr-2"></i> Video Lainnya</h4>
        <div class="row">
            @foreach($moreVideos as $moreVideo)
            <div class="col-md-6 col-lg-3">
                <div class="video-card-small">
                    <div class="video-thumbnail">
                        <a href="{{ route('video-contest.detail', [$event, $moreVideo]) }}">
                            <img src="{{ $moreVideo->thumbnail_url }}" alt="{{ $moreVideo->title }}">
                        </a>
                    </div>
                    <div class="video-info">
                        <h6 class="video-title">
                            <a href="{{ route('video-contest.detail', [$event, $moreVideo]) }}" class="text-decoration-none">
                                {{ Str::limit($moreVideo->title, 50) }}
                            </a>
                        </h6>
                        <div class="video-stats">
                            <div><i class="fas fa-heart"></i> {{ $moreVideo->like_count }}</div>
                            <div><i class="fas fa-user"></i> {{ $moreVideo->participant_name ?? 'Peserta' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize toastr with defaults
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };

        // Like Button functionality - matching desa system
        const likeBtn = document.querySelector('.like-button[data-video-id]');

        if (likeBtn) {
            likeBtn.addEventListener('click', async function(e) {
                e.stopPropagation();
                e.preventDefault();

                const videoId = this.dataset.videoId;
                const youtubeId = this.dataset.youtubeId;
                if (!videoId) {
                    console.error('No video ID found');
                    return;
                }

                const heartIcon = this.querySelector('.bi');
                const likeCountElement = this.querySelector('.like-count');
                const currentCount = parseInt(likeCountElement.textContent.replace(/,/g, ''));
                const isLiked = this.classList.contains('liked');

                // Animasi synchronous untuk heart icon dan count - matching desa system
                const animateLike = () => {
                    if (!isLiked) {
                        // Like animation
                        this.classList.add('liked', 'animate');
                        heartIcon.classList.remove('bi-heart');
                        heartIcon.classList.add('bi-heart-fill');

                        // Update count dengan animasi
                        likeCountElement.style.transition = 'all 0.3s ease';
                        likeCountElement.style.transform = 'scale(1.2)';
                        likeCountElement.style.color = '#ff0000';
                        setTimeout(() => {
                            likeCountElement.textContent = (currentCount + 1).toLocaleString();
                            likeCountElement.style.transform = 'scale(1)';
                        }, 150);

                        // Floating hearts animation - matching desa system
                        const rect = this.getBoundingClientRect();
                        for (let i = 0; i < 3; i++) {
                            const heart = document.createElement('i');
                            heart.className = 'bi bi-heart-fill like-pop';
                            heart.style.cssText = `
                                position: fixed;
                                left: ${rect.left + Math.random() * rect.width}px;
                                top: ${rect.top + rect.height / 2}px;
                                color: #ff0000;
                                font-size: 1.2rem;
                                pointer-events: none;
                                z-index: 1000;
                                opacity: 1;
                                transform: translateY(0);
                                transition: all 0.8s ease-out;
                            `;
                            document.body.appendChild(heart);

                            setTimeout(() => {
                                heart.classList.add('animate');
                                setTimeout(() => heart.remove(), 800);
                            }, i * 100);
                        }
                    } else {
                        // Unlike animation
                        this.classList.remove('liked', 'animate');
                        heartIcon.classList.remove('bi-heart-fill');
                        heartIcon.classList.add('bi-heart');
                        likeCountElement.textContent = (currentCount - 1).toLocaleString();
                        likeCountElement.style.color = '';
                    }
                };

                // Add processing state
                this.classList.add('processing');

                try {
                    // Trigger animasi sebelum API call - matching desa system
                    animateLike();

                    const response = await fetch(`{{ route('video-contest.like', $event) }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            video_id: videoId
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        // Update dengan real count dari server setelah delay
                        setTimeout(() => {
                            if (data.like_count !== undefined) {
                                likeCountElement.textContent = parseInt(data.like_count).toLocaleString();
                                likeCountElement.style.color = '';
                            }
                        }, 1500);

                        if (data.youtube_synced) {
                            toastr.success('Video berhasil dilike di YouTube juga! ❤️🎬');
                        } else {
                            toastr.success(data.message || 'Video berhasil dilike!');

                            // Try YouTube API like in background - matching desa system
                            if (!isLiked && youtubeId) {
                                tryYouTubeLike(youtubeId, videoId);
                            }
                        }

                        // Refresh real-time data after like
                        setTimeout(() => {
                            realTimeData.fetchRealTimeData();
                        }, 2000);
                    } else {
                        // Revert animations if error - matching desa system
                        if (!isLiked) {
                            this.classList.remove('liked', 'animate');
                            heartIcon.classList.remove('bi-heart-fill');
                            heartIcon.classList.add('bi-heart');
                            likeCountElement.textContent = currentCount.toLocaleString();
                        } else {
                            this.classList.add('liked', 'animate');
                            heartIcon.classList.remove('bi-heart');
                            heartIcon.classList.add('bi-heart-fill');
                            likeCountElement.textContent = currentCount.toLocaleString();
                        }
                        likeCountElement.style.color = '';
                        likeCountElement.style.transform = '';

                        if (response.status === 401) {
                            if (data && data.auth_url) {
                                window.location.href = data.auth_url;
                            } else {
                                window.location.href = '{{ route("login") }}';
                            }
                        } else {
                            throw new Error(data.error || 'Failed to like video');
                        }
                    }
                } catch (error) {
                    // Revert animations on error - matching desa system
                    if (!isLiked) {
                        this.classList.remove('liked', 'animate');
                        heartIcon.classList.remove('bi-heart-fill');
                        heartIcon.classList.add('bi-heart');
                        likeCountElement.textContent = currentCount.toLocaleString();
                    } else {
                        this.classList.add('liked', 'animate');
                        heartIcon.classList.remove('bi-heart');
                        heartIcon.classList.add('bi-heart-fill');
                        likeCountElement.textContent = currentCount.toLocaleString();
                    }
                    likeCountElement.style.color = '';
                    likeCountElement.style.transform = '';

                    console.error('Like error:', error);
                    toastr.error(error.message || 'Gagal memberikan like');
                } finally {
                    this.classList.remove('processing');
                    setTimeout(() => {
                        this.classList.remove('animate');
                    }, 500);
                }
            });
        }

        // YouTube API like function - very simple like desa system
        async function tryYouTubeLike(youtubeId, videoId) {
            try {
                const response = await fetch('/video/{{ $video->id }}/like', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success && data.youtube_synced) {
                    toastr.success('Berhasil like di YouTube juga! ❤️🎬');
                } else if (data.auth_url) {
                    // Direct redirect like desa system - no popup, no confirmation
                    window.location.href = data.auth_url;
                }
            } catch (error) {
                // Silent fail for YouTube integration
            }
        }

        // Share menu toggle
        window.toggleShareMenu = function() {
            const shareMenu = document.getElementById('shareMenu');
            if (shareMenu.style.display === 'none' || shareMenu.style.display === '') {
                shareMenu.style.display = 'block';
                shareMenu.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            } else {
                shareMenu.style.display = 'none';
            }
        }

        // Copy link functionality
        window.copyLink = function() {
            navigator.clipboard.writeText(window.location.href).then(function() {
                toastr.success('Link berhasil disalin!');
            }, function(err) {
                console.error('Gagal menyalin link: ', err);
                toastr.error('Gagal menyalin link');
            });
        }
    });
</script>
@endsection