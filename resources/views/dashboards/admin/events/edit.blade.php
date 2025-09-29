@extends('layouts.admin')

@section('title', 'Edit Event')

@section('page-title', 'Edit Event')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    #video-contest-settings {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 15px;
        border-left: 4px solid #667eea;
    }

    #video-contest-settings h5 {
        color: #667eea;
        font-weight: 600;
    }

    .category-input {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .remove-category:hover {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        color: white !important;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Event: {{ $event->title }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form form-vertical" method="POST"
                            action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Display any errors -->
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h6>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if (session('error'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="title">Event Title <span class="text-danger">*</span></label>
                                        <input type="text" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title', $event->title) }}" required>
                                        @error('title')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="description">Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="5"
                                            required>{{ old('description', $event->description) }}</textarea>
                                        @error('description')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="location">Location <span class="text-danger">*</span></label>
                                        <input type="text" id="location"
                                            class="form-control @error('location') is-invalid @enderror" name="location"
                                            value="{{ old('location', $event->location) }}" required>
                                        <small class="text-muted">
                                            <i class="bi bi-info-circle"></i>
                                            Masukkan alamat lengkap atau link Google Maps. Sistem akan otomatis menampilkan peta di halaman event.
                                            <br><strong>Contoh alamat:</strong> Jl. Raya Solo - Yogyakarta, Kranggan, Bokoharjo, Kec. Prambanan
                                            <br><strong>Contoh link:</strong> https://maps.app.goo.gl/xxx
                                        </small>
                                        @error('location')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category">Category <span class="text-danger">*</span></label>
                                        <select class="form-select @error('category') is-invalid @enderror"
                                            id="category" name="category" required>
                                            <option value="" disabled>Select Category</option>
                                            <option value="competition" {{ old('category', $event->category) == 'competition' ? 'selected' : '' }}>Competition
                                            </option>
                                            <option value="exhibition" {{ old('category', $event->category) == 'exhibition' ? 'selected' : '' }}>Exhibition
                                            </option>
                                            <option value="concert" {{ old('category', $event->category) == 'concert' ? 'selected' : '' }}>Concert</option>
                                            <option value="seminar" {{ old('category', $event->category) == 'seminar' ? 'selected' : '' }}>Seminar</option>
                                            <option value="festival" {{ old('category', $event->category) == 'festival' ? 'selected' : '' }}>Festival
                                            </option>
                                        </select>
                                        @error('category')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Start Date & Time <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="start_date"
                                            class="form-control flatpickr-date-time @error('start_date') is-invalid @enderror"
                                            name="start_date"
                                            value="{{ old('start_date', $event->start_date->format('Y-m-d H:i')) }}"
                                            required>
                                        @error('start_date')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">End Date & Time <span class="text-danger">*</span></label>
                                        <input type="text" id="end_date"
                                            class="form-control flatpickr-date-time @error('end_date') is-invalid @enderror"
                                            name="end_date"
                                            value="{{ old('end_date', $event->end_date->format('Y-m-d H:i')) }}"
                                            required>
                                        @error('end_date')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="max_participants">Max Participants</label>
                                        <input type="number" id="max_participants"
                                            class="form-control @error('max_participants') is-invalid @enderror"
                                            name="max_participants"
                                            value="{{ old('max_participants', $event->max_participants) }}">
                                        @error('max_participants')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="contact_email">Contact Email (Optional)</label>
                                        <input type="email" class="form-control @error('contact_email') is-invalid @enderror"
                                            id="contact_email" name="contact_email"
                                            value="{{ old('contact_email', $event->contact_email) }}"
                                            placeholder="contact@example.com">
                                        @error('contact_email')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="contact_phone">Contact Phone</label>
                                        <input type="text" id="contact_phone"
                                            class="form-control @error('contact_phone') is-invalid @enderror"
                                            name="contact_phone"
                                            value="{{ old('contact_phone', $event->contact_phone) }}">
                                        @error('contact_phone')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="website">Website <i class="fas fa-globe"></i></label>
                                        <input type="url" class="form-control @error('website') is-invalid @enderror" id="website"
                                            name="website" value="{{ old('website', $event->website) }}" placeholder="https://example.com">
                                        @error('website')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="facebook">Facebook <i class="fab fa-facebook"></i></label>
                                        <input type="url" class="form-control @error('facebook') is-invalid @enderror" id="facebook"
                                            name="facebook" value="{{ old('facebook', $event->facebook) }}" placeholder="https://facebook.com/username">
                                        <small class="text-muted">Untuk Facebook, masukkan URL lengkap</small>
                                        @error('facebook')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="instagram">Instagram <i class="fab fa-instagram"></i></label>
                                        <input type="text" class="form-control @error('instagram') is-invalid @enderror" id="instagram"
                                            name="instagram" value="{{ old('instagram', $event->instagram) }}" placeholder="username">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('instagram')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="twitter">Twitter <i class="fab fa-twitter"></i></label>
                                        <input type="text" class="form-control @error('twitter') is-invalid @enderror" id="twitter"
                                            name="twitter" value="{{ old('twitter', $event->twitter) }}" placeholder="username">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('twitter')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="tiktok">TikTok <i class="fab fa-tiktok"></i></label>
                                        <input type="text" class="form-control @error('tiktok') is-invalid @enderror" id="tiktok"
                                            name="tiktok" value="{{ old('tiktok', $event->tiktok) }}" placeholder="username">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('tiktok')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 mt-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            {{ old('is_active', $event->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active Event</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mt-3">
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="is_video_contest" value="0">
                                        <input class="form-check-input" type="checkbox" id="is_video_contest" name="is_video_contest" value="1"
                                            {{ old('is_video_contest', $event->is_video_contest) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_video_contest">
                                            <i class="fas fa-video mr-1"></i> Enable Video Contest
                                        </label>
                                    </div>
                                </div>

                                <!-- Video Contest Settings -->
                                <div id="video-contest-settings" class="col-12">
                                    <hr class="my-4">
                                    <h5><i class="fas fa-video mr-2"></i>Video Contest Settings</h5>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <strong>Video Contest Configuration:</strong> Set up the parameters for your video contest including submission periods, voting periods, and contest rules.
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="max_videos_per_participant">Max Videos per Participant</label>
                                                <select class="form-select @error('max_videos_per_participant') is-invalid @enderror"
                                                    id="max_videos_per_participant" name="max_videos_per_participant">
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <option value="{{ $i }}" {{ old('max_videos_per_participant', $event->max_videos_per_participant ?? 1) == $i ? 'selected' : '' }}>{{ $i }} Video</option>
                                                        @endfor
                                                </select>
                                                @error('max_videos_per_participant')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="video_upload_start">Video Upload Start</label>
                                                <input type="text" id="video_upload_start"
                                                    class="form-control flatpickr-date-time @error('video_upload_start') is-invalid @enderror"
                                                    name="video_upload_start"
                                                    value="{{ old('video_upload_start', $event->video_upload_start ? $event->video_upload_start->format('Y-m-d H:i') : '') }}">
                                                @error('video_upload_start')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="video_upload_end">Video Upload End</label>
                                                <input type="text" id="video_upload_end"
                                                    class="form-control flatpickr-date-time @error('video_upload_end') is-invalid @enderror"
                                                    name="video_upload_end"
                                                    value="{{ old('video_upload_end', $event->video_upload_end ? $event->video_upload_end->format('Y-m-d H:i') : '') }}">
                                                @error('video_upload_end')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Note about simplified voting -->
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                <strong>Simplified Voting:</strong> Voting will be active immediately after video approval until the event ends. No separate voting period required.
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="video_contest_rules">Video Contest Rules</label>
                                                <textarea class="form-control @error('video_contest_rules') is-invalid @enderror"
                                                    id="video_contest_rules" name="video_contest_rules" rows="6"
                                                    placeholder="1. Video harus original dan bukan hasil plagiat&#10;2. Durasi video 30 detik - 5 menit&#10;3. Video harus diupload ke YouTube dengan status PUBLIC&#10;4. Tema video sesuai dengan kategori yang dipilih&#10;5. Video tidak boleh mengandung konten yang melanggar hukum">{{ old('video_contest_rules', $event->video_contest_rules) }}</textarea>
                                                @error('video_contest_rules')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="video_categories">Video Categories</label>
                                                <div id="video-categories-container">
                                                    @php
                                                    $categories = old('video_categories', $event->getVideoCategories() ?? []);
                                                    if (empty($categories)) {
                                                    $categories = [''];
                                                    }
                                                    @endphp
                                                    @foreach($categories as $index => $category)
                                                    <div class="input-group mb-2 category-input">
                                                        <input type="text" class="form-control" name="video_categories[]"
                                                            value="{{ $category }}" placeholder="e.g., Wisata Alam, Kuliner Tradisional">
                                                        <button type="button" class="btn btn-outline-danger remove-category" onclick="removeCategory(this)" {{ count($categories) <= 1 ? 'style=display:none' : '' }}>
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCategory()">
                                                    <i class="fas fa-plus mr-1"></i> Add Category
                                                </button>
                                                <small class="form-text text-muted">Add categories for video submissions (e.g., Nature, Culture, Food, etc.)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="my-4">
                                    <h5>Event Images</h5>
                                </div>

                                <div class="col-md-6 mt-3">
                                    <div class="form-group">
                                        <label for="image">Event Image</label>
                                        <input type="file" id="image"
                                            class="form-control @error('image') is-invalid @enderror" name="image"
                                            accept="image/*">
                                        <small class="text-muted">Recommended size: 1200px x 800px (Max 2MB)</small>
                                        @error('image')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror

                                        @if($event->image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $event->image) }}" class="img-thumbnail" style="max-height: 150px;">
                                            <div class="form-text">Current image. Upload a new one to replace it.</div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6 mt-3">
                                    <div class="form-group">
                                        <label for="regulation_image">Event Regulation Image</label>
                                        <input type="file" id="regulation_image"
                                            class="form-control @error('regulation_image') is-invalid @enderror" name="regulation_image"
                                            accept="image/*">
                                        <small class="text-muted">Upload gambar peraturan event (Max 2MB)</small>
                                        @error('regulation_image')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror

                                        @if($event->regulation_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $event->regulation_image) }}" class="img-thumbnail" style="max-height: 150px;">
                                            <div class="form-text">Current regulation image. Upload a new one to replace it.</div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-between mt-4">
                                    <div>
                                        <a href="{{ route('admin.events.index') }}" class="btn btn-light-secondary">
                                            <i class="bi bi-arrow-left"></i> Back to List
                                        </a>
                                        @if($event->is_video_contest)
                                        <a href="{{ route('admin.video-contest.event-videos', $event->slug) }}" class="btn btn-info ms-2">
                                            <i class="fas fa-video"></i> Manage Videos
                                        </a>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Update Event
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date time pickers
        flatpickr('.flatpickr-date-time', {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            time_24hr: true
        });

        // Handle video contest toggle
        const videoContestCheckbox = document.getElementById('is_video_contest');
        const videoContestSettings = document.getElementById('video-contest-settings');

        function toggleVideoContestSettings() {
            if (videoContestCheckbox.checked) {
                videoContestSettings.style.display = 'block';
                // Don't add required validation here as it can cause submission issues
                // Let server-side validation handle this
            } else {
                videoContestSettings.style.display = 'none';
                // Clear video contest field values when disabled
                document.getElementById('video_upload_start').value = '';
                document.getElementById('video_upload_end').value = '';
                document.getElementById('voting_start').value = '';
                document.getElementById('voting_end').value = '';
                document.getElementById('video_contest_rules').value = '';
            }
        }

        // Set initial state
        toggleVideoContestSettings();

        // Add event listener
        videoContestCheckbox.addEventListener('change', toggleVideoContestSettings);

        // Validate video contest dates (simplified - only upload period)
        function validateVideoContestDates() {
            if (!videoContestCheckbox.checked) {
                return true; // Skip validation if video contest is not enabled
            }

            const uploadStart = document.getElementById('video_upload_start').value;
            const uploadEnd = document.getElementById('video_upload_end').value;

            // Only validate upload period dates
            if (uploadStart && uploadEnd && new Date(uploadStart) >= new Date(uploadEnd)) {
                alert('Video upload end date must be after start date');
                return false;
            }

            return true;
        }

        // Make form validation less strict
        document.querySelector('form').addEventListener('submit', function(e) {
            console.log('Form submission attempt...');
            console.log('Video contest enabled:', videoContestCheckbox.checked);

            if (!validateVideoContestDates()) {
                console.log('Date validation failed');
                e.preventDefault();
                return;
            }

            // Log form data for debugging
            const formData = new FormData(this);
            console.log('Form data being submitted:');
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }
        });
    });

    // Category management functions
    function addCategory() {
        const container = document.getElementById('video-categories-container');
        const categoryInput = document.createElement('div');
        categoryInput.className = 'input-group mb-2 category-input';
        categoryInput.innerHTML = `
            <input type="text" class="form-control" name="video_categories[]" 
                placeholder="e.g., Wisata Alam, Kuliner Tradisional">
            <button type="button" class="btn btn-outline-danger remove-category" onclick="removeCategory(this)">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(categoryInput);
        updateRemoveButtons();
    }

    function removeCategory(button) {
        const container = document.getElementById('video-categories-container');
        const categoryInputs = container.querySelectorAll('.category-input');

        // Don't allow removing if it's the last input
        if (categoryInputs.length > 1) {
            button.parentElement.remove();
            updateRemoveButtons();
        } else {
            // If it's the last input, just clear its value
            const input = button.parentElement.querySelector('input');
            input.value = '';
        }
    }

    function updateRemoveButtons() {
        const container = document.getElementById('video-categories-container');
        const categoryInputs = container.querySelectorAll('.category-input');
        const removeButtons = container.querySelectorAll('.remove-category');

        // Hide remove button if only one category exists
        if (categoryInputs.length <= 1) {
            removeButtons.forEach(btn => btn.style.display = 'none');
        } else {
            removeButtons.forEach(btn => btn.style.display = 'block');
        }
    }
</script>
@endsection