@extends('layouts.admin')

@section('title', 'Create Stand')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Create Stand</h3>
                <p class="text-subtitle text-muted">Create a new stand for an event</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.stands.index') }}">Stands</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Stand Details</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.stands.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Stand Name</label>
                                <input type="text" id="name" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="event_id">Event</label>
                                <select id="event_id" class="form-select @error('event_id') is-invalid @enderror"
                                    name="event_id" required>
                                    <option value="">Select Event</option>
                                    @forelse($events as $event)
                                    <option value="{{ $event->id }}"
                                        data-end-date="{{ $event->end_date }}"
                                        {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                    @empty
                                    <option value="" disabled>No events available</option>
                                    @endforelse
                                </select>
                                @error('event_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="text-info mt-2">Total events loaded: {{ count($events ?? []) }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Price (Rp)</label>
                                <input type="number" id="price"
                                    class="form-control @error('price') is-invalid @enderror" name="price"
                                    value="{{ old('price') }}" required min="0">
                                @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="size">Size</label>
                                <input type="text" id="size" class="form-control @error('size') is-invalid @enderror"
                                    name="size" value="{{ old('size') }}">
                                <small class="text-muted">E.g., 3x3m, 5x5m</small>
                                @error('size')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" id="location"
                                    class="form-control @error('location') is-invalid @enderror" name="location"
                                    value="{{ old('location') }}">
                                <small class="text-muted">E.g., Hall A, Outdoor Area</small>
                                @error('location')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity">Available Quantity</label>
                                <input type="number" id="quantity"
                                    class="form-control @error('quantity') is-invalid @enderror" name="quantity"
                                    value="{{ old('quantity', 1) }}" required min="1">
                                @error('quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description"
                                    class="form-control @error('description') is-invalid @enderror" name="description"
                                    rows="4">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="facilities">Facilities</label>
                                <textarea id="facilities" class="form-control @error('facilities') is-invalid @enderror"
                                    name="facilities" rows="3">{{ old('facilities') }}</textarea>
                                <small class="text-muted">What's included with the stand (e.g., table, chairs,
                                    electricity)</small>
                                @error('facilities')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label for="image">Stand Image</label>
                                <input type="file" id="image" class="form-control @error('image') is-invalid @enderror"
                                    name="image">
                                @error('image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sales_start">Sales Start</label>
                                        <input type="datetime-local" id="sales_start"
                                            class="form-control @error('sales_start') is-invalid @enderror"
                                            name="sales_start" value="{{ old('sales_start') }}">
                                        @error('sales_start')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sales_end">Sales End</label>
                                        <input type="datetime-local" id="sales_end"
                                            class="form-control @error('sales_end') is-invalid @enderror"
                                            name="sales_end" value="{{ old('sales_end') }}">
                                        @error('sales_end')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label for="map_coordinates">Map Coordinates</label>
                                <input type="text" id="map_coordinates"
                                    class="form-control @error('map_coordinates') is-invalid @enderror"
                                    name="map_coordinates"
                                    value="{{ old('map_coordinates') }}">
                                <small class="text-muted">Optional. Format: "x,y" for positioning on event map</small>
                                @error('map_coordinates')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label for="is_available">Availability Status</label>
                                <select id="is_available"
                                    class="form-select @error('is_available') is-invalid @enderror" name="is_active"
                                    required>
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Available</option>
                                    <option value="0" {{ old('is_active', '1') == '0' ? 'selected' : '' }}>Not Available</option>
                                </select>
                                @error('is_active')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary me-1 mb-1">Create Stand</button>
                        <a href="{{ route('admin.stands.index') }}" class="btn btn-light-secondary mb-1">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_id');
        const salesEndInput = document.getElementById('sales_end');
        let eventEndDateTime = null;

        function updateSalesEndConstraints() {
            const selectedOption = eventSelect.options[eventSelect.selectedIndex];
            const eventEndDate = selectedOption.getAttribute('data-end-date');

            if (eventEndDate) {
                eventEndDateTime = new Date(eventEndDate);

                // Format untuk datetime-local input
                const maxDateTime = eventEndDateTime.toISOString().slice(0, 16);
                salesEndInput.setAttribute('max', maxDateTime);
            } else {
                eventEndDateTime = null;
                salesEndInput.removeAttribute('max');
            }
        }

        function validateSalesEndInput() {
            if (!eventEndDateTime || !salesEndInput.value) {
                return;
            }

            const selectedDateTime = new Date(salesEndInput.value);

            if (selectedDateTime > eventEndDateTime) {
                // Reset ke event end time jika melebihi
                const maxDateTime = eventEndDateTime.toISOString().slice(0, 16);
                salesEndInput.value = maxDateTime;

                // Tampilkan pesan warning
                showWarningMessage('Waktu penjualan tidak boleh melebihi waktu berakhir event');
            }
        }

        function showWarningMessage(message) {
            // Hapus pesan warning sebelumnya jika ada
            const existingWarning = document.querySelector('.datetime-warning');
            if (existingWarning) {
                existingWarning.remove();
            }

            // Buat pesan warning baru
            const warningDiv = document.createElement('div');
            warningDiv.className = 'datetime-warning alert alert-warning mt-2';
            warningDiv.style.fontSize = '12px';
            warningDiv.innerHTML = `<i class="bi bi-exclamation-triangle"></i> ${message}`;

            // Tambahkan setelah input
            salesEndInput.parentNode.appendChild(warningDiv);

            // Hapus pesan setelah 3 detik
            setTimeout(() => {
                if (warningDiv.parentNode) {
                    warningDiv.remove();
                }
            }, 3000);
        }

        // Event listeners
        eventSelect.addEventListener('change', updateSalesEndConstraints);

        salesEndInput.addEventListener('change', validateSalesEndInput);
        salesEndInput.addEventListener('blur', validateSalesEndInput);

        // Real-time validation saat mengetik (dengan debounce)
        let timeout;
        salesEndInput.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(validateSalesEndInput, 500);
        });

        // Set initial constraints jika event sudah terpilih
        if (eventSelect.value) {
            updateSalesEndConstraints();
        }

        // Prevent manual typing yang melebihi batas
        salesEndInput.addEventListener('keydown', function(e) {
            // Allow control keys (backspace, delete, arrow keys, etc.)
            if (e.ctrlKey || e.altKey || e.metaKey || [8, 9, 27, 13, 46, 35, 36, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return;
            }

            // Validate after keystroke
            setTimeout(() => {
                if (eventEndDateTime && salesEndInput.value) {
                    const selectedDateTime = new Date(salesEndInput.value);
                    if (selectedDateTime > eventEndDateTime) {
                        // Revert to previous valid value or event end time
                        const maxDateTime = eventEndDateTime.toISOString().slice(0, 16);
                        salesEndInput.value = maxDateTime;
                    }
                }
            }, 10);
        });
    });
</script>
@endsection