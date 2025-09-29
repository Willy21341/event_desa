@extends('layouts.app')

@section('title', 'Leaderboard - ' . $event->title)

@section('styles')
<style>
    .leaderboard-header {
        background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .leaderboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .leaderboard-header .container {
        position: relative;
        z-index: 2;
    }

    .trophy-icon {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #f39c12;
        text-shadow: 0 0 20px rgba(243, 156, 18, 0.5);
    }

    .contest-info {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-top: -50px;
        position: relative;
        z-index: 3;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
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
        color: #f39c12;
        margin-bottom: 5px;
        font-size: 2rem;
    }

    .contest-stat p {
        color: #666;
        margin: 0;
        font-size: 14px;
    }

    .podium {
        display: flex;
        justify-content: center;
        align-items: end;
        margin-bottom: 40px;
        gap: 20px;
    }

    .podium-item {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        transition: all 0.3s ease;
    }

    .podium-item:hover {
        transform: translateY(-5px);
    }

    .podium-item.first {
        order: 2;
        min-height: 300px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
    }

    .podium-item.second {
        order: 1;
        min-height: 250px;
        background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
        color: #333;
    }

    .podium-item.third {
        order: 3;
        min-height: 200px;
        background: linear-gradient(135deg, #cd7f32 0%, #daa520 100%);
        color: #333;
    }

    .podium-rank {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }

    .podium-item.first .podium-rank {
        background: #ffd700;
        color: #333;
    }

    .podium-item.second .podium-rank {
        background: #c0c0c0;
        color: #333;
    }

    .podium-item.third .podium-rank {
        background: #cd7f32;
        color: #333;
    }

    .podium-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 24px;
        color: white;
        background: #667eea;
    }

    .podium-item.first .podium-avatar {
        width: 80px;
        height: 80px;
        font-size: 32px;
    }

    .podium-video {
        width: 100%;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .podium-item.first .podium-video {
        height: 120px;
    }

    .podium-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
        line-height: 1.3;
    }

    .podium-item.first .podium-title {
        font-size: 16px;
    }

    .podium-author {
        font-size: 12px;
        margin-bottom: 10px;
        opacity: 0.8;
    }

    .podium-likes {
        font-size: 18px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .podium-item.first .podium-likes {
        font-size: 24px;
    }

    .podium-likes i {
        color: #e74c3c;
    }

    .leaderboard-table {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .leaderboard-table .table {
        margin: 0;
    }

    .leaderboard-table .table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .leaderboard-table .table thead th {
        border: none;
        padding: 20px;
        font-weight: 600;
    }

    .leaderboard-table .table tbody tr {
        transition: all 0.3s ease;
    }

    .leaderboard-table .table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }

    .leaderboard-table .table tbody td {
        padding: 20px;
        vertical-align: middle;
        border-color: #eee;
    }

    .rank-number {
        font-size: 20px;
        font-weight: bold;
        color: #667eea;
        text-align: center;
        width: 50px;
    }

    .rank-number.top-3 {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .video-info-row {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .video-thumbnail-small {
        width: 80px;
        height: 45px;
        object-fit: cover;
        border-radius: 8px;
    }

    .video-details h6 {
        margin: 0 0 5px 0;
        font-weight: 600;
        color: #333;
    }

    .video-details small {
        color: #666;
    }

    .author-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .author-avatar-small {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }

    .likes-count {
        font-size: 18px;
        font-weight: bold;
        color: #e74c3c;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .view-video-btn {
        background: #667eea;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .view-video-btn:hover {
        background: #5a6fd8;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .filter-controls {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .filter-controls .form-control {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 15px;
    }

    .filter-controls .btn {
        border-radius: 10px;
        padding: 10px 20px;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }

    .no-data i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #ddd;
    }

    .back-to-gallery {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: white;
        text-decoration: none;
        font-weight: 500;
        opacity: 0.9;
        transition: all 0.3s ease;
    }

    .back-to-gallery:hover {
        color: white;
        text-decoration: none;
        opacity: 1;
        transform: translateX(-5px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .leaderboard-header {
            padding: 60px 0;
        }

        .podium {
            flex-direction: column;
            align-items: center;
        }

        .podium-item {
            width: 100%;
            max-width: 300px;
            margin-bottom: 20px;
        }

        .podium-item.first,
        .podium-item.second,
        .podium-item.third {
            order: unset;
            min-height: auto;
        }

        .contest-stats {
            flex-direction: column;
            gap: 20px;
        }

        .video-info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .video-thumbnail-small {
            width: 100%;
            height: 60px;
        }

        .leaderboard-table .table {
            font-size: 14px;
        }

        .leaderboard-table .table thead th,
        .leaderboard-table .table tbody td {
            padding: 15px 10px;
        }
    }
</style>
@endsection

@section('content')
<!-- Leaderboard Header -->
<div class="leaderboard-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <a href="{{ route('video-contest.gallery', $event) }}" class="back-to-gallery">
                    <i class="fas fa-arrow-left"></i> Kembali ke Galeri
                </a>
                <div class="trophy-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h1 class="display-4 font-weight-bold mb-4">Leaderboard</h1>
                <p class="lead mb-4">{{ $event->title }}</p>
                <p>Video dengan likes terbanyak</p>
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
                <p class="text-muted">{{ $event->description }}</p>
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

    @if($leaderboard->count() > 0)
    <!-- Top 3 Podium -->
    @if($leaderboard->count() >= 3)
    <div class="podium">
        @foreach($leaderboard->take(3) as $index => $video)
        <div class="podium-item {{ $index == 0 ? 'first' : ($index == 1 ? 'second' : 'third') }}">
            <div class="podium-rank">{{ $index + 1 }}</div>
            <div class="podium-avatar">
                @if($video->user)
                {{ strtoupper(substr($video->user->name, 0, 1)) }}
                @else
                {{ strtoupper(substr($video->participant_name ?? 'P', 0, 1)) }}
                @endif
            </div>
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="podium-video">
            <div class="podium-title">{{ Str::limit($video->title, 30) }}</div>
            <div class="podium-author">
                @if($video->user)
                {{ $video->user->name }}
                @else
                {{ $video->participant_name ?? 'Peserta' }}
                @endif
            </div>
            <div class="podium-likes">
                <i class="fas fa-heart"></i>
                <span>{{ $video->like_count }}</span>
            </div>
            <div class="mt-2">
                <a href="{{ route('video-contest.detail', [$event, $video]) }}" class="view-video-btn">
                    <i class="fas fa-play mr-1"></i> Lihat Video
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Filter Controls -->
    <div class="filter-controls">
        <form method="GET" action="{{ route('video-contest.leaderboard', $event) }}">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari video atau peserta..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search mr-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Full Leaderboard Table -->
    <div class="leaderboard-table">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th width="80">Rank</th>
                    <th>Video</th>
                    <th width="200">Peserta</th>
                    <th width="120">Likes</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaderboard as $index => $video)
                <tr>
                    <td>
                        <div class="rank-number {{ $index < 3 ? 'top-3' : '' }}">
                            {{ $index + 1 }}
                        </div>
                    </td>
                    <td>
                        <div class="video-info-row">
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="video-thumbnail-small">
                            <div class="video-details">
                                <h6>{{ Str::limit($video->title, 50) }}</h6>
                                <small class="text-muted">{{ $video->created_at->format('d M Y') }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="author-info">
                            <div class="author-avatar-small">
                                @if($video->user)
                                {{ strtoupper(substr($video->user->name, 0, 1)) }}
                                @else
                                {{ strtoupper(substr($video->participant_name ?? 'P', 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <div class="font-weight-bold">
                                    @if($video->user)
                                    {{ $video->user->name }}
                                    @else
                                    {{ $video->participant_name ?? 'Peserta' }}
                                    @endif
                                </div>
                                <small class="text-muted">
                                    @if($video->user)
                                    {{ $video->user->email }}
                                    @else
                                    {{ $video->participant_email ?? 'Email tidak tersedia' }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="likes-count">
                            <i class="fas fa-heart"></i>
                            <span>{{ $video->like_count }}</span>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('video-contest.detail', [$event, $video]) }}" class="view-video-btn">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- End of leaderboard table -->

    @else
    <!-- No Data -->
    <div class="no-data">
        <i class="fas fa-trophy"></i>
        <h4>Belum ada video yang berpartisipasi</h4>
        <p class="text-muted">Belum ada video yang disetujui untuk lomba ini.</p>
        <a href="{{ route('video-contest.gallery', $event) }}" class="btn btn-primary">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Galeri
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation delays for table rows
        const tableRows = document.querySelectorAll('.leaderboard-table tbody tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
            row.style.animation = 'fadeInUp 0.6s ease forwards';
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
        });

        // Add animation for podium items
        const podiumItems = document.querySelectorAll('.podium-item');
        podiumItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
            item.style.animation = 'fadeInUp 0.8s ease forwards';
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
        });
    });

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
    document.head.appendChild(style);
</script>
@endsection