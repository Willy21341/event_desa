@extends('layouts.app')

@section('title', 'Submission Berhasil - ' . $event->title)

@section('styles')
<style>
    .success-header {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        padding: 100px 0;
        position: relative;
        overflow: hidden;
    }

    .success-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .success-header .container {
        position: relative;
        z-index: 2;
    }

    .success-icon {
        font-size: 5rem;
        margin-bottom: 30px;
        color: #00b894;
        text-shadow: 0 0 30px rgba(0, 184, 148, 0.5);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    .success-content {
        background: white;
        border-radius: 20px;
        padding: 50px;
        margin-top: -50px;
        position: relative;
        z-index: 3;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .video-preview {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
        border: 2px dashed #dee2e6;
    }

    .video-thumbnail {
        width: 100%;
        max-width: 400px;
        height: 225px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .video-info h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .video-info p {
        color: #666;
        margin-bottom: 15px;
    }

    .video-stats {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 20px;
    }

    .video-stat {
        text-align: center;
    }

    .video-stat i {
        font-size: 24px;
        color: #667eea;
        margin-bottom: 5px;
    }

    .video-stat small {
        color: #666;
        font-size: 12px;
    }

    .next-steps {
        background: #e3f2fd;
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
        text-align: left;
    }

    .next-steps h5 {
        color: #1976d2;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .next-steps ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .next-steps li {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
        padding: 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .next-steps li i {
        color: #1976d2;
        font-size: 20px;
        margin-top: 2px;
    }

    .next-steps li div {
        flex: 1;
    }

    .next-steps li strong {
        color: #333;
        display: block;
        margin-bottom: 5px;
    }

    .next-steps li span {
        color: #666;
        font-size: 14px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 15px 30px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-secondary-custom {
        background: white;
        border: 2px solid #667eea;
        padding: 15px 30px;
        border-radius: 25px;
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-secondary-custom:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .btn-outline-custom {
        background: transparent;
        border: 2px solid #00b894;
        padding: 15px 30px;
        border-radius: 25px;
        color: #00b894;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-outline-custom:hover {
        background: #00b894;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .timeline {
        background: #fff3cd;
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
    }

    .timeline h5 {
        color: #856404;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .timeline-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        padding: 15px;
        background: white;
        border-radius: 10px;
        position: relative;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 22px;
        bottom: -15px;
        width: 2px;
        height: 15px;
        background: #ffc107;
    }

    .timeline-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #ffc107;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        flex-shrink: 0;
    }

    .timeline-content {
        flex: 1;
    }

    .timeline-content strong {
        color: #333;
        display: block;
        margin-bottom: 5px;
    }

    .timeline-content span {
        color: #666;
        font-size: 14px;
    }

    .social-share {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        margin: 30px 0;
    }

    .social-share h5 {
        color: #333;
        margin-bottom: 20px;
        text-align: center;
    }

    .social-share-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .social-share-btn {
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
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

    .social-share-btn:hover {
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        background: #fff3cd;
        color: #856404;
        margin-top: 15px;
    }

    /* Animation */
    .success-content {
        animation: fadeInUp 0.8s ease forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .success-header {
            padding: 80px 0;
        }

        .success-content {
            padding: 30px 20px;
        }

        .video-stats {
            flex-direction: column;
            gap: 20px;
        }

        .action-buttons {
            flex-direction: column;
            align-items: center;
        }

        .action-buttons .btn-primary-custom,
        .action-buttons .btn-secondary-custom,
        .action-buttons .btn-outline-custom {
            width: 100%;
            justify-content: center;
        }

        .social-share-buttons {
            flex-direction: column;
            align-items: center;
        }
    }
</style>
@endsection

@section('content')
<!-- Success Header -->
<div class="success-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="display-4 font-weight-bold mb-4">Video Berhasil Disubmit!</h1>
                <p class="lead mb-4">Terima kasih telah berpartisipasi dalam {{ $event->title }}</p>
                <div class="status-badge">
                    <i class="fas fa-clock"></i>
                    <span>Status: Menunggu Review</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="success-content">

                <!-- Video Preview -->
                <div class="video-preview">
                    <h4>Video Anda</h4>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="video-thumbnail">
                        </div>
                        <div class="col-md-6">
                            <div class="video-info">
                                <h4>{{ $video->title }}</h4>
                                <p class="text-muted">{{ $video->description }}</p>
                                <div class="video-stats">
                                    <div class="video-stat">
                                        <i class="fas fa-clock"></i>
                                        <div>{{ $video->duration }}</div>
                                        <small>Durasi</small>
                                    </div>
                                    <div class="video-stat">
                                        <i class="fas fa-eye"></i>
                                        <div>{{ number_format($video->view_count) }}</div>
                                        <small>Views</small>
                                    </div>
                                    <div class="video-stat">
                                        <i class="fas fa-calendar"></i>
                                        <div>{{ $video->created_at->format('d M') }}</div>
                                        <small>Disubmit</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="next-steps">
                    <h5>
                        <i class="fas fa-list-check"></i>
                        Langkah Selanjutnya
                    </h5>
                    <ul>
                        <li>
                            <i class="fas fa-search"></i>
                            <div>
                                <strong>Review Admin</strong>
                                <span>Video Anda akan ditinjau oleh admin untuk memastikan sesuai dengan persyaratan lomba.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-bell"></i>
                            <div>
                                <strong>Notifikasi Status</strong>
                                <span>Anda akan mendapat notifikasi melalui email tentang status persetujuan video.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-heart"></i>
                            <div>
                                <strong>Periode Voting</strong>
                                <span>Setelah disetujui, video akan masuk ke galeri dan dapat menerima likes dari pengunjung.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-trophy"></i>
                            <div>
                                <strong>Pengumuman Pemenang</strong>
                                <span>Pemenang akan diumumkan berdasarkan jumlah likes dan kriteria penilaian lainnya.</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Timeline -->
                <div class="timeline">
                    <h5>
                        <i class="fas fa-calendar-alt"></i>
                        Timeline Lomba
                    </h5>
                    <div class="timeline-item">
                        <div class="timeline-icon">1</div>
                        <div class="timeline-content">
                            <strong>Submission</strong>
                            <span>
                                @if($event->submission_start_date && $event->submission_end_date)
                                {{ $event->submission_start_date->format('d M Y') }} - {{ $event->submission_end_date->format('d M Y') }}
                                @else
                                <span class="text-muted">Belum ditentukan</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">2</div>
                        <div class="timeline-content">
                            <strong>Review & Approval</strong>
                            <span>Admin akan meninjau semua video yang masuk</span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">3</div>
                        <div class="timeline-content">
                            <strong>Voting Aktif</strong>
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i>
                                Voting langsung aktif setelah video disetujui sampai event berakhir
                            </span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">4</div>
                        <div class="timeline-content">
                            <strong>Pengumuman Pemenang</strong>
                            <span>Pemenang akan diumumkan setelah voting berakhir</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{ route('video-contest.gallery', $event) }}" class="btn-primary-custom">
                        <i class="fas fa-images"></i>
                        <span>Lihat Galeri</span>
                    </a>
                    <a href="{{ route('video-contest.leaderboard', $event) }}" class="btn-secondary-custom">
                        <i class="fas fa-trophy"></i>
                        <span>Lihat Leaderboard</span>
                    </a>
                    <a href="{{ $video->youtube_url }}" target="_blank" class="btn-outline-custom">
                        <i class="fab fa-youtube"></i>
                        <span>Lihat di YouTube</span>
                    </a>
                </div>

                <!-- Social Share -->
                <div class="social-share">
                    <h5>Bagikan ke Teman-teman</h5>
                    <div class="social-share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('video-contest.gallery', $event)) }}"
                            target="_blank" class="social-share-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('video-contest.gallery', $event)) }}&text={{ urlencode('Saya berpartisipasi dalam ' . $event->title) }}"
                            target="_blank" class="social-share-btn twitter">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode('Saya berpartisipasi dalam ' . $event->title . ' - ' . route('video-contest.gallery', $event)) }}"
                            target="_blank" class="social-share-btn whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add confetti effect
        function createConfetti() {
            const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff'];

            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.top = '-10px';
                confetti.style.width = '10px';
                confetti.style.height = '10px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.borderRadius = '50%';
                confetti.style.zIndex = '9999';
                confetti.style.pointerEvents = 'none';
                confetti.style.animation = `confetti-fall ${Math.random() * 3 + 2}s linear forwards`;

                document.body.appendChild(confetti);

                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }

        // Add confetti animation CSS
        const style = document.createElement('style');
        style.textContent = `
        @keyframes confetti-fall {
            to {
                transform: translateY(100vh) rotate(360deg);
            }
        }
    `;
        document.head.appendChild(style);

        // Trigger confetti on page load
        setTimeout(createConfetti, 500);

        // Add smooth scrolling for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    });
</script>
@endsection