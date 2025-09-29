@extends('layouts.admin')

@section('title', 'Create New Event')

@section('page-title', 'Create New Event')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Event Information</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif

                        @if(session('warning'))
                        <div class="alert alert-warning">
                            {{ session('warning') }}
                        </div>
                        @endif

                        <form class="form form-vertical" method="POST" action="{{ route('admin.events.store') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="title">Event Title <span class="text-danger">*</span></label>
                                        <input type="text" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title') }}" required>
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
                                            required>{{ old('description') }}</textarea>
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
                                            value="{{ old('location') }}" required>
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
                                    <div class="form-group"> <label for="category">Category <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('category') is-invalid @enderror"
                                            id="category" name="category" required>
                                            <option value="" disabled selected>Select Category</option>
                                            <option value="competition" {{ old('category') == 'competition' ? 'selected' : '' }}>Competition</option>
                                            <option value="exhibition" {{ old('category') == 'exhibition' ? 'selected' : '' }}>Exhibition</option>
                                            <option value="concert" {{ old('category') == 'concert' ? 'selected' : '' }}>
                                                Concert</option>
                                            <option value="seminar" {{ old('category') == 'seminar' ? 'selected' : '' }}>
                                                Seminar</option>
                                            <option value="festival" {{ old('category') == 'festival' ? 'selected' : '' }}>Festival</option>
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
                                            name="start_date" value="{{ old('start_date') }}" required>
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
                                            name="end_date" value="{{ old('end_date') }}" required>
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
                                            name="max_participants" value="{{ old('max_participants') }}">
                                        @error('max_participants')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="website">Website</label>
                                        <input type="url" id="website"
                                            class="form-control @error('website') is-invalid @enderror"
                                            name="website" value="{{ old('website') }}"
                                            placeholder="https://example.com">
                                        @error('website')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="facebook">Facebook <i class="bi bi-facebook"></i></label>
                                        <input type="url" id="facebook"
                                            class="form-control @error('facebook') is-invalid @enderror"
                                            name="facebook" value="{{ old('facebook') }}"
                                            placeholder="https://facebook.com/username">
                                        <small class="text-muted">Untuk Facebook, masukkan URL lengkap</small>
                                        @error('facebook')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="instagram">Instagram <i class="bi bi-instagram"></i></label>
                                        <input type="text" id="instagram"
                                            class="form-control @error('instagram') is-invalid @enderror"
                                            name="instagram" value="{{ old('instagram') }}"
                                            placeholder="username (tanpa @ dan tanpa URL lengkap)">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('instagram')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="twitter">Twitter <i class="bi bi-twitter"></i></label>
                                        <input type="text" id="twitter"
                                            class="form-control @error('twitter') is-invalid @enderror"
                                            name="twitter" value="{{ old('twitter') }}"
                                            placeholder="username (tanpa @ dan tanpa URL lengkap)">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('twitter')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tiktok">TikTok <i class="bi bi-tiktok"></i></label>
                                        <input type="text" id="tiktok"
                                            class="form-control @error('tiktok') is-invalid @enderror"
                                            name="tiktok" value="{{ old('tiktok') }}"
                                            placeholder="username (tanpa @ dan tanpa URL lengkap)">
                                        <small class="text-muted">Cukup masukkan username tanpa "@" dan tanpa URL lengkap</small>
                                        @error('tiktok')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="contact_email">Contact Email</label>
                                        <input type="email" id="contact_email"
                                            class="form-control @error('contact_email') is-invalid @enderror"
                                            name="contact_email" value="{{ old('contact_email') }}">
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
                                            name="contact_phone" value="{{ old('contact_phone') }}">
                                        @error('contact_phone')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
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
                                    </div>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active Event</label>
                                    </div>
                                </div>

                                <!-- Video Contest Settings -->
                                <div class="col-12 mt-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">Video Contest Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="hidden" name="is_video_contest" value="0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="is_video_contest" name="is_video_contest"
                                                                value="1" {{ old('is_video_contest') ? 'checked' : '' }}
                                                                onchange="toggleVideoContestFields()">
                                                            <label class="form-check-label" for="is_video_contest">
                                                                <strong>Enable Video Contest</strong>
                                                            </label>
                                                        </div>
                                                        <small class="text-muted">Aktifkan jika event ini adalah lomba video</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="video_contest_fields" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="max_videos_per_participant">Max Videos per Participant</label>
                                                            <input type="number" id="max_videos_per_participant"
                                                                class="form-control @error('max_videos_per_participant') is-invalid @enderror"
                                                                name="max_videos_per_participant" value="{{ old('max_videos_per_participant', 1) }}"
                                                                min="1" max="10">
                                                            <small class="text-muted">Maksimal video yang bisa disubmit per peserta</small>
                                                            @error('max_videos_per_participant')
                                                            <div class="invalid-feedback">
                                                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                                            </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="video_upload_start">Video Upload Start</label>
                                                            <input type="datetime-local" id="video_upload_start"
                                                                class="form-control @error('video_upload_start') is-invalid @enderror"
                                                                name="video_upload_start" value="{{ old('video_upload_start') }}">
                                                            <small class="text-muted">Waktu mulai peserta bisa upload video</small>
                                                            @error('video_upload_start')
                                                            <div class="invalid-feedback">
                                                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                                            </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="video_upload_end">Video Upload End</label>
                                                            <input type="datetime-local" id="video_upload_end"
                                                                class="form-control @error('video_upload_end') is-invalid @enderror"
                                                                name="video_upload_end" value="{{ old('video_upload_end') }}">
                                                            <small class="text-muted">Waktu berakhir upload video</small>
                                                            @error('video_upload_end')
                                                            <div class="invalid-feedback">
                                                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                                            </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Note about simplified voting -->
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="alert alert-info">
                                                            <i class="fas fa-info-circle mr-2"></i>
                                                            <strong>Simplified Voting:</strong> Voting will be active immediately after video approval until the event ends. No separate voting period required.
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="video_contest_rules">Video Contest Rules</label>
                                                            <textarea class="form-control @error('video_contest_rules') is-invalid @enderror"
                                                                id="video_contest_rules" name="video_contest_rules" rows="4"
                                                                placeholder="Masukkan aturan lomba video...">{{ old('video_contest_rules') }}</textarea>
                                                            <small class="text-muted">Aturan dan ketentuan lomba video</small>
                                                            @error('video_contest_rules')
                                                            <div class="invalid-feedback">
                                                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                                            </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="video_categories">Video Categories</label>
                                                            <div id="video-categories-container">
                                                                <div class="input-group mb-2">
                                                                    <input type="text" class="form-control"
                                                                        name="video_categories[]"
                                                                        placeholder="Masukkan kategori video...">
                                                                    <button class="btn btn-outline-secondary" type="button"
                                                                        onclick="addVideoCategory()">
                                                                        <i class="bi bi-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <small class="text-muted">Kategori video yang tersedia untuk peserta</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-between mt-4">
                                    <a href="{{ route('admin.events.index') }}" class="btn btn-light-secondary">
                                        <i class="bi bi-arrow-left"></i> Back to List
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Create Event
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
        flatpickr('.flatpickr-date-time', {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            time_24hr: true
        });

        // Initialize video contest fields visibility
        toggleVideoContestFields();
    });

    function toggleVideoContestFields() {
        const isChecked = document.getElementById('is_video_contest').checked;
        document.getElementById('video_contest_fields').style.display = isChecked ? 'block' : 'none';
    }

    // Add video category field
    function addVideoCategory() {
        const container = document.getElementById('video-categories-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" class="form-control" name="video_categories[]" placeholder="Masukkan kategori video...">
            <button class="btn btn-outline-danger" type="button" onclick="removeVideoCategory(this)">
                <i class="bi bi-trash"></i>
            </button>
        `;
        container.appendChild(div);
    }

    // Remove video category field
    function removeVideoCategory(button) {
        button.parentElement.remove();
    }
</script>
@endsection