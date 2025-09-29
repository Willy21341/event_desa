@extends('layouts.admin')

@section('title', 'Edit Ticket')

@section('page-title', 'Edit Ticket')

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Ticket: {{ $ticket->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Event Selection -->
                        <div class="form-group row mb-4">
                            <label for="event_id" class="col-form-label text-md-right col-12 col-md-3">Event</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="event_id" id="event_id"
                                    class="form-select @error('event_id') is-invalid @enderror" required>
                                    <option value="">-- Select Event --</option>
                                    @foreach($events as $event)
                                    <option value="{{ $event->id }}"
                                        data-end-date="{{ $event->end_date ? $event->end_date->format('Y-m-d\TH:i') : '' }}"
                                        {{ old('event_id', $ticket->event_id) == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('event_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ticket Name -->
                        <div class="form-group row mb-4">
                            <label for="name" class="col-form-label text-md-right col-12 col-md-3">Ticket Name</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $ticket->name) }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ticket Description -->
                        <div class="form-group row mb-4">
                            <label for="description"
                                class="col-form-label text-md-right col-12 col-md-3">Description</label>
                            <div class="col-sm-12 col-md-7">
                                <textarea name="description" id="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="3">{{ old('description', $ticket->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ticket Type -->
                        <div class="form-group row mb-4">
                            <label for="type" class="col-form-label text-md-right col-12 col-md-3">Ticket Type</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror"
                                    required>
                                    <option value="free" {{ old('type', $ticket->type) == 'free' ? 'selected' : '' }}>Free
                                    </option>
                                    <option value="paid" {{ old('type', $ticket->type) == 'paid' ? 'selected' : '' }}>Paid
                                    </option>
                                    <option value="donation" {{ old('type', $ticket->type) == 'donation' ? 'selected' : '' }}>Donation</option>
                                </select>
                                @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ticket Price -->
                        <div class="form-group row mb-4">
                            <label for="price" class="col-form-label text-md-right col-12 col-md-3">Price</label>
                            <div class="col-sm-12 col-md-7">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $ticket->price) }}" min="0" step="0.01" required>
                                </div>
                                @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Video Quota -->
                        <div class="form-group row mb-4">
                            <label for="video_quota" class="col-form-label text-md-right col-12 col-md-3">Video Quota</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="number" name="video_quota" id="video_quota"
                                    class="form-control @error('video_quota') is-invalid @enderror"
                                    value="{{ old('video_quota', $ticket->video_quota) }}" min="0">
                                <div class="form-text text-muted">
                                    Jumlah video yang dapat diupload dengan tiket ini. Set 0 jika tidak ada kuota video.
                                </div>
                                @error('video_quota')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ticket Quantity -->
                        <div class="form-group row mb-4">
                            <label for="quantity" class="col-form-label text-md-right col-12 col-md-3">Quantity</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="number" name="quantity" id="quantity"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    value="{{ old('quantity', $ticket->quantity) }}" min="0" required>
                                <div class="form-text text-muted">
                                    Set to 0 for unlimited tickets.
                                </div>
                                <div class="form-text text-muted">
                                    <strong>Current sold: {{ $ticket->sold }}</strong>
                                </div>
                                @error('quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Sales Start -->
                        <div class="form-group row mb-4">
                            <label for="sales_start" class="col-form-label text-md-right col-12 col-md-3">Sales Start
                                Date</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="datetime-local" name="sales_start" id="sales_start"
                                    class="form-control @error('sales_start') is-invalid @enderror"
                                    value="{{ old('sales_start', $ticket->sales_start ? $ticket->sales_start->format('Y-m-d\TH:i') : '') }}">
                                <div class="form-text text-muted">
                                    Leave empty to make available immediately.
                                </div>
                                @error('sales_start')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Sales End -->
                        <div class="form-group row mb-4">
                            <label for="sales_end" class="col-form-label text-md-right col-12 col-md-3">Sales End
                                Date</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="datetime-local" name="sales_end" id="sales_end"
                                    class="form-control @error('sales_end') is-invalid @enderror"
                                    value="{{ old('sales_end', $ticket->sales_end ? $ticket->sales_end->format('Y-m-d\TH:i') : '') }}">
                                <div class="form-text text-muted">
                                    Leave empty for no end date.
                                </div>
                                @error('sales_end')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3">Status</label>
                            <div class="col-sm-12 col-md-7">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                        value="1" {{ old('is_active', $ticket->is_active) == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                                @error('is_active')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3"></label>
                            <div class="col-sm-12 col-md-7">
                                <button type="submit" class="btn btn-primary">Update Ticket</button>
                                <a href="{{ route('admin.tickets.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const eventSelect = document.getElementById('event_id');
        const salesEndInput = document.getElementById('sales_end');
        let eventEndDateTime = null;

        function updateSalesEndMax() {
            const selectedOption = eventSelect.options[eventSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const eventEndDate = selectedOption.getAttribute('data-end-date');
                if (eventEndDate) {
                    eventEndDateTime = new Date(eventEndDate);

                    // Format untuk datetime-local input
                    const maxDateTime = eventEndDateTime.toISOString().slice(0, 16);
                    salesEndInput.max = maxDateTime;

                    // Update help text
                    const helpText = salesEndInput.parentNode.querySelector('.form-text');
                    if (helpText) {
                        const endDate = new Date(eventEndDate);
                        helpText.textContent = `Tanggal berakhir penjualan tidak boleh melebihi tanggal berakhir event (${endDate.toLocaleDateString('id-ID')} ${endDate.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})})`;
                    }

                    // Validate current value
                    validateSalesEndInput();
                } else {
                    eventEndDateTime = null;
                    salesEndInput.removeAttribute('max');
                    const helpText = salesEndInput.parentNode.querySelector('.form-text');
                    if (helpText) {
                        helpText.textContent = 'Leave empty for no end date.';
                    }
                    salesEndInput.setCustomValidity('');
                }
            } else {
                eventEndDateTime = null;
                salesEndInput.removeAttribute('max');
                salesEndInput.setCustomValidity('');
            }
        }

        function validateSalesEndInput() {
            if (!eventEndDateTime || !salesEndInput.value) {
                salesEndInput.setCustomValidity('');
                return;
            }

            const selectedDateTime = new Date(salesEndInput.value);

            if (selectedDateTime > eventEndDateTime) {
                // Reset ke event end time jika melebihi
                const maxDateTime = eventEndDateTime.toISOString().slice(0, 16);
                salesEndInput.value = maxDateTime;

                // Tampilkan pesan warning
                showWarningMessage('Waktu penjualan tidak boleh melebihi waktu berakhir event');
                salesEndInput.setCustomValidity('');
            } else {
                salesEndInput.setCustomValidity('');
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

        // Update max date when event is selected
        eventSelect.addEventListener('change', updateSalesEndMax);

        // Validate sales_end on input with auto-correction
        salesEndInput.addEventListener('input', function() {
            clearTimeout(this.validateTimeout);
            this.validateTimeout = setTimeout(validateSalesEndInput, 500);
        });

        salesEndInput.addEventListener('change', validateSalesEndInput);
        salesEndInput.addEventListener('blur', validateSalesEndInput);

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

        // Initialize on page load
        updateSalesEndMax();
    });
</script>
@endsection