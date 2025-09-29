@extends('layouts.app')

@section('title', 'Submit Video - ' . $event->title)

@section('styles')
<style>
    .submit-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .submit-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .submit-header .container {
        position: relative;
        z-index: 2;
    }

    .submit-form-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-top: -50px;
        position: relative;
        z-index: 3;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 15px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .video-iframe-container {
        position: relative;
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
    }

    .video-iframe-container iframe {
        width: 100%;
        height: 315px;
        border-radius: 8px;
    }

    .video-embed-info {
        font-size: 12px;
        color: #666;
        word-break: break-all;
    }

    .youtube-preview {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-top: 15px;
        display: none;
    }

    .youtube-preview.show {
        display: block;
        animation: fadeIn 0.5s ease;
    }

    .youtube-thumbnail {
        width: 100%;
        max-width: 400px;
        height: 225px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .video-info {
        padding: 15px 0;
    }

    .video-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }

    .video-description {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
    }

    .video-stats {
        display: flex;
        gap: 20px;
        margin-top: 10px;
        font-size: 14px;
        color: #888;
    }

    .requirements {
        background: #e3f2fd;
        border-left: 4px solid #2196f3;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .requirements h5 {
        color: #1976d2;
        margin-bottom: 15px;
    }

    .requirements ul {
        margin: 0;
        padding-left: 20px;
    }

    .requirements li {
        margin-bottom: 8px;
        color: #555;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 15px 40px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        width: 100%;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-submit:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 20px;
    }

    .loading-spinner.show {
        display: block;
    }

    .error-message {
        color: #dc3545;
        font-size: 14px;
        margin-top: 8px;
        display: none;
    }

    .error-message.show {
        display: block;
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        display: none;
    }

    .success-message.show {
        display: block;
        animation: fadeIn 0.5s ease;
    }

    .form-tips {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .form-tips h6 {
        color: #856404;
        margin-bottom: 10px;
    }

    .form-tips ul {
        margin: 0;
        padding-left: 20px;
        color: #856404;
    }

    .form-tips li {
        margin-bottom: 5px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .submit-header {
            padding: 60px 0;
        }

        .submit-form-container {
            padding: 30px 20px;
            margin-top: -30px;
        }

        .video-stats {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
@endsection

@section('content')
<!-- Submit Header -->
<div class="submit-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 font-weight-bold mb-4">Submit Video Anda</h1>
                <p class="lead mb-4">{{ $event->title }}</p>
                <p>Ikuti lomba dan menangkan hadiah menarik!</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="submit-form-container">

                @if($event->isVideoUploadPeriodActive())
                <!-- Requirements -->
                <div class="requirements">
                    <h5><i class="fas fa-info-circle mr-2"></i> Persyaratan Lomba Video</h5>
                    <ul>
                        <li><strong>Wajib memiliki registrasi yang sudah dikonfirmasi</strong> untuk event ini (tiket berbayar atau form gratis)</li>
                        <li>Video harus diupload ke YouTube dengan status public</li>
                        <li>Video berdurasi minimal {{ $event->min_duration ?? 30 }} detik dan maksimal {{ $event->max_duration ?? 300 }} detik</li>
                        <li>Konten video harus sesuai dengan tema lomba</li>
                        <li>Video tidak boleh mengandung konten yang melanggar hukum</li>
                        <li>Peserta bertanggung jawab penuh atas konten video</li>
                        <li>Kuota upload video terbatas sesuai jenis registrasi</li>
                    </ul>
                </div>

                <!-- Form Tips -->
                <div class="form-tips">
                    <h6><i class="fas fa-lightbulb mr-2"></i> Tips Mengisi Form</h6>
                    <ul>
                        <li>Pastikan URL YouTube valid dan dapat diakses publik</li>
                        <li>Berikan judul yang menarik untuk submission Anda</li>
                        <li>Deskripsi video akan diambil otomatis dari YouTube</li>
                        <li>Video akan ditinjau oleh admin sebelum dipublikasikan</li>
                    </ul>
                </div>

                <!-- Success Message -->
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Berhasil!</strong> Video Anda telah berhasil disubmit dan akan segera ditinjau.
                </div>

                <!-- Submit Form -->
                <!-- Quota Check Form -->
                <div id="quotaCheckSection">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-ticket-alt mr-2"></i>Verifikasi Kuota Video</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-3">
                                <i class="fas fa-info-circle text-info mr-2"></i>
                                Untuk dapat mengupload video, Anda harus memiliki registrasi yang sudah dikonfirmasi untuk event ini.
                                Masukkan email atau nomor HP yang digunakan saat mendaftar.
                            </p>

                            <div class="form-group">
                                <label for="email_or_phone">Email atau No. HP <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="email_or_phone"
                                    name="email_or_phone"
                                    placeholder="contoh@email.com atau 08xxxxxxxxxx"
                                    required>
                                <small class="form-text text-muted">
                                    Masukkan email atau nomor HP yang digunakan saat mendaftar event ini
                                </small>
                            </div>

                            <button type="button" class="btn btn-primary" id="checkQuotaBtn">
                                <i class="fas fa-search mr-2"></i>Cek Kuota Video
                            </button>

                            <div id="quotaResult" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <!-- Video Submission Form (Hidden initially) -->
                <div id="videoSubmissionSection" style="display: none;">
                    <form id="submitForm" method="POST" action="{{ route('video-contest.store', $event) }}">
                        @csrf

                        <input type="hidden" id="verified_email_or_phone" name="email_or_phone" value="">

                        <!-- Quota Info Display -->
                        <div class="alert alert-success" id="quotaInfo">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span id="quotaInfoText"></span>
                        </div>

                        <!-- YouTube URL -->
                        <div class="form-group">
                            <label for="youtube_url">URL YouTube Video <span class="text-danger">*</span></label>
                            <input type="url"
                                class="form-control @error('youtube_url') is-invalid @enderror"
                                id="youtube_url"
                                name="youtube_url"
                                value="{{ old('youtube_url') }}"
                                placeholder="https://www.youtube.com/watch?v=..."
                                required>
                            @error('youtube_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="error-message" id="urlError"></div>
                            <small class="form-text text-muted">
                                Masukkan URL lengkap video YouTube Anda
                            </small>
                        </div>

                        <!-- Loading Spinner -->
                        <div class="loading-spinner" id="loadingSpinner">
                            <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                            <p class="mt-2">Memvalidasi video...</p>
                        </div>

                        <!-- YouTube Preview -->
                        <div class="youtube-preview" id="youtubePreview">
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Video Iframe Preview -->
                                    <div class="video-iframe-container mb-3" id="videoIframeContainer">
                                        <div id="videoIframeWrapper"></div>
                                    </div>

                                    <!-- Video Info -->
                                    <div class="video-info">
                                        <h5 class="video-title" id="videoTitle"></h5>
                                        <p class="video-description" id="videoDescription"></p>
                                        <div class="video-stats">
                                            <div><i class="fas fa-clock mr-1"></i> <span id="videoDuration"></span></div>
                                            <div><i class="fas fa-eye mr-1"></i> <span id="videoViews"></span></div>
                                        </div>
                                        <div class="video-embed-info mt-2">
                                            <strong>Embed URL:</strong> <span id="videoEmbedUrl"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="form-group">
                            <label for="title">Judul Submission <span class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control @error('title') is-invalid @enderror"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="Masukkan judul untuk submission Anda"
                                maxlength="255"
                                required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Judul akan ditampilkan di galeri video
                            </small>
                        </div>

                        <!-- Participant Information (Auto-filled from registration) -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user mr-2"></i>Informasi Peserta</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Data peserta diambil otomatis berdasarkan email/no HP yang telah diverifikasi.
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nama Lengkap</label>
                                            <input type="text" class="form-control" id="display_name" readonly>
                                            <input type="hidden" name="participant_name" id="participant_name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control" id="display_email" readonly>
                                            <input type="hidden" name="participant_email" id="participant_email">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>No. Telepon</label>
                                            <input type="text" class="form-control" id="display_phone" readonly>
                                            <input type="hidden" name="participant_phone" id="participant_phone">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Agreement -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                    class="custom-control-input @error('agreement') is-invalid @enderror"
                                    id="agreement"
                                    name="agreement"
                                    value="1"
                                    required>
                                <label class="custom-control-label" for="agreement">
                                    Saya setuju dengan <a href="#" data-toggle="modal" data-target="#termsModal">syarat dan ketentuan</a> lomba
                                </label>
                                @error('agreement')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group">
                            <button type="submit" class="btn btn-submit" id="submitBtn">
                                <i class="fas fa-paper-plane mr-2"></i> Submit Video
                            </button>
                        </div>
                    </form>
                </div>

                @else
                <!-- Submission Closed -->
                <div class="text-center py-5">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <h4>Submission Ditutup</h4>
                    <p class="text-muted">Periode submission untuk lomba ini telah berakhir.</p>
                    <p><strong>Periode Submission:</strong>
                        @if($event->video_upload_start && $event->video_upload_end)
                        {{ \Carbon\Carbon::parse($event->video_upload_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($event->video_upload_end)->format('d M Y') }}
                        @else
                        <span class="text-muted">Belum ditentukan</span>
                        @endif
                    </p>
                    <a href="{{ route('video-contest.gallery', $event) }}" class="btn btn-primary">
                        <i class="fas fa-eye mr-2"></i> Lihat Galeri Video
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termsModalLabel">Syarat dan Ketentuan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6>1. Persyaratan Umum</h6>
                <ul>
                    <li>Peserta harus berusia minimal 13 tahun</li>
                    <li>Video harus original dan bukan hasil plagiat</li>
                    <li>Video tidak boleh mengandung konten yang melanggar hukum</li>
                </ul>

                <h6>2. Persyaratan Video</h6>
                <ul>
                    <li>Video harus diupload ke YouTube dengan status public</li>
                    <li>Durasi video sesuai dengan ketentuan lomba</li>
                    <li>Kualitas video minimal 720p</li>
                </ul>

                <h6>3. Hak dan Kewajiban</h6>
                <ul>
                    <li>Peserta bertanggung jawab penuh atas konten video</li>
                    <li>Panitia berhak menolak video yang tidak sesuai</li>
                    <li>Keputusan panitia tidak dapat diganggu gugat</li>
                </ul>

                <h6>4. Hadiah dan Pengumuman</h6>
                <ul>
                    <li>Pemenang akan diumumkan sesuai jadwal</li>
                    <li>Hadiah akan diberikan kepada pemenang yang sah</li>
                    <li>Panitia berhak menggunakan video untuk promosi</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/video-utils-smart.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quota check elements
        const checkQuotaBtn = document.getElementById('checkQuotaBtn');
        const emailOrPhoneInput = document.getElementById('email_or_phone');
        const quotaResult = document.getElementById('quotaResult');
        const quotaCheckSection = document.getElementById('quotaCheckSection');
        const videoSubmissionSection = document.getElementById('videoSubmissionSection');
        const quotaInfo = document.getElementById('quotaInfo');
        const quotaInfoText = document.getElementById('quotaInfoText');
        const verifiedEmailOrPhone = document.getElementById('verified_email_or_phone');

        // Video form elements
        const youtubeUrlInput = document.getElementById('youtube_url');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const youtubePreview = document.getElementById('youtubePreview');
        const urlError = document.getElementById('urlError');
        const titleInput = document.getElementById('title');
        const submitBtn = document.getElementById('submitBtn');
        const submitForm = document.getElementById('submitForm');
        const successMessage = document.getElementById('successMessage');

        let validationTimeout;

        // Quota check functionality
        checkQuotaBtn.addEventListener('click', function() {
            const emailOrPhone = emailOrPhoneInput.value.trim();

            if (!emailOrPhone) {
                showQuotaError('Email atau No HP wajib diisi.');
                return;
            }

            checkQuotaBtn.disabled = true;
            checkQuotaBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengecek...';

            fetch('{{ route("video-contest.check-quota", $event) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email_or_phone: emailOrPhone
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showQuotaSuccess(data);
                        setupVideoForm(data);
                    } else {
                        showQuotaError(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showQuotaError('Terjadi kesalahan saat mengecek kuota.');
                })
                .finally(() => {
                    checkQuotaBtn.disabled = false;
                    checkQuotaBtn.innerHTML = '<i class="fas fa-search mr-2"></i>Cek Kuota Video';
                });
        });

        function showQuotaSuccess(data) {
            quotaResult.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>
                    ${data.message}
                </div>
            `;

            // Show video submission form
            quotaCheckSection.style.display = 'none';
            videoSubmissionSection.style.display = 'block';

            // Set quota info
            quotaInfoText.textContent = `Kuota tersisa: ${data.quota_remaining} video`;
            verifiedEmailOrPhone.value = emailOrPhoneInput.value;

            // Fill participant data
            if (data.registration_data) {
                // Display fields (readonly)
                document.getElementById('display_name').value = data.registration_data.full_name || '';
                document.getElementById('display_email').value = data.registration_data.email || '';
                document.getElementById('display_phone').value = data.registration_data.phone || '';

                // Hidden fields (for form submission)
                document.getElementById('participant_name').value = data.registration_data.full_name || '';
                document.getElementById('participant_email').value = data.registration_data.email || '';
                document.getElementById('participant_phone').value = data.registration_data.phone || '';
            }
        }

        function showQuotaError(message) {
            quotaResult.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    ${message}
                </div>
            `;
        }

        function setupVideoForm(data) {
            // Enable video form validation
            youtubeUrlInput.disabled = false;
            submitBtn.disabled = false;
        }

        // YouTube URL validation
        youtubeUrlInput.addEventListener('input', function() {
            const url = this.value.trim();

            clearTimeout(validationTimeout);
            hideError();
            hidePreview();

            if (url && isValidYouTubeUrl(url)) {
                validationTimeout = setTimeout(() => {
                    validateYouTubeVideo(url);
                }, 1000);
            }
        });

        // Form submission
        submitForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!validateForm()) {
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';

            // Submit form
            fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.redirect_url) {
                            // Redirect to success page
                            window.location.href = data.redirect_url;
                        } else {
                            showSuccess();
                            this.reset();
                            hidePreview();
                        }
                    } else {
                        showError(data.message || 'Terjadi kesalahan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Terjadi kesalahan saat mengirim data');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Submit Video';
                });
        });

        // Fallback function for iframe errors
        function tryFallbackEmbed(iframe, fallbackUrl) {
            if (fallbackUrl && fallbackUrl !== iframe.src) {
                console.log('Primary embed failed, trying fallback:', fallbackUrl);
                iframe.src = fallbackUrl;
            } else {
                console.log('No fallback available, showing error message');
                iframe.style.display = 'none';
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-warning';
                errorDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Video tidak dapat dimuat dalam preview, namun tetap dapat disubmit.';
                iframe.parentNode.insertBefore(errorDiv, iframe.nextSibling);
            }
        }

        function isValidYouTubeUrl(url) {
            const regex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+/;
            return regex.test(url);
        }

        function validateYouTubeVideo(url) {
            showLoading();

            fetch('{{ route("video-contest.validate", $event->slug) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        youtube_url: url
                    })
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();

                    if (data.success) {
                        showPreview(data.video);
                        if (!titleInput.value) {
                            titleInput.value = data.video.title;
                        }
                    } else {
                        showError(data.message || 'Video tidak valid');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    showError('Terjadi kesalahan saat memvalidasi video');
                });
        }

        function showLoading() {
            loadingSpinner.classList.add('show');
            youtubePreview.classList.remove('show');
            hideError();
        }

        function hideLoading() {
            loadingSpinner.classList.remove('show');
        }

        function showPreview(video) {
            // Update video info
            document.getElementById('videoTitle').textContent = video.title;
            document.getElementById('videoDescription').textContent = video.description;
            document.getElementById('videoDuration').textContent = video.duration;
            document.getElementById('videoViews').textContent = video.view_count;
            document.getElementById('videoEmbedUrl').textContent = video.embed_url;

            // Create and insert iframe with smart fallback system
            const iframeWrapper = document.getElementById('videoIframeWrapper');
            if (video.iframe_html) {
                iframeWrapper.innerHTML = video.iframe_html;
            } else if (video.embed_url) {
                // Create iframe element
                const iframe = document.createElement('iframe');
                iframe.width = "560";
                iframe.height = "315";
                iframe.title = "YouTube video player";
                iframe.frameBorder = "0";
                iframe.allow = "accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
                iframe.referrerPolicy = "strict-origin-when-cross-origin";
                iframe.allowFullscreen = true;

                iframeWrapper.innerHTML = '';
                iframeWrapper.appendChild(iframe);

                // Use smart embed if available, otherwise fallback to basic
                const videoId = extractYouTubeVideoId ? extractYouTubeVideoId(video.embed_url.replace('/embed/', '/watch?v=')) : null;
                if (videoId && typeof smartEmbedVideo === 'function') {
                    smartEmbedVideo(iframe, videoId, video.title, video.embed_url);
                } else {
                    iframe.src = video.embed_url;
                }
            }

            youtubePreview.classList.add('show');
        }

        function hidePreview() {
            youtubePreview.classList.remove('show');
            // Clear iframe
            const iframeWrapper = document.getElementById('videoIframeWrapper');
            if (iframeWrapper) {
                iframeWrapper.innerHTML = '';
            }
        }

        function showError(message) {
            urlError.textContent = message;
            urlError.classList.add('show');
        }

        function hideError() {
            urlError.classList.remove('show');
        }

        function showSuccess() {
            successMessage.classList.add('show');
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function validateForm() {
            const url = youtubeUrlInput.value.trim();
            const title = titleInput.value.trim();
            const participantName = document.getElementById('participant_name').value.trim();
            const participantEmail = document.getElementById('participant_email').value.trim();
            const agreement = document.getElementById('agreement').checked;

            if (!url || !isValidYouTubeUrl(url)) {
                showError('URL YouTube tidak valid');
                return false;
            }

            if (!title) {
                alert('Judul harus diisi');
                return false;
            }

            if (!participantName) {
                alert('Nama lengkap harus diisi');
                return false;
            }

            if (!participantEmail) {
                alert('Email harus diisi');
                return false;
            }

            if (!agreement) {
                alert('Anda harus menyetujui syarat dan ketentuan');
                return false;
            }

            return true;
        }
    });
</script>
@endsection