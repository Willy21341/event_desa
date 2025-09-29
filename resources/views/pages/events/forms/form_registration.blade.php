@extends('layouts.app')

@section('title', 'Pendaftaran Event: ' . $event->title)

@section('styles')
<style>
    .form-card {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .event-info {
        background-color: #f9f9f9;
        border-radius: 10px;
        padding: 15px;
    }

    .required-field::after {
        content: " *";
        color: red;
    }

    .form-check-input:checked {
        background-color: #4e73df;
        border-color: #4e73df;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Page Title -->
            <div class="mb-4 text-center">
                <h2 class="mb-2">Pendaftaran Event</h2>
                <h4 class="text-primary">{{ $event->title }}</h4>
            </div>

            <!-- Event Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="event-info">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 text-primary">
                                <i class="fa fa-calendar-alt fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Tanggal:</h6>
                                <p class="mb-0">{{ $event->start_date->format('d M Y, H:i') }} -
                                    {{ $event->end_date->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="me-3 text-primary">
                                <i class="fa fa-map-marker-alt fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Lokasi:</h6>
                                <p class="mb-0">{{ $event->location }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="card form-card">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Formulir Pendaftaran</h4>
                </div>
                <div class="card-body p-4">
                    @if($formTemplates->count() > 0)
                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    <form id="registrationForm" method="POST"
                        action="{{ route('events.register.submit', $event->slug) }}">
                        @csrf

                        @if($formTemplates->count() > 1)
                        <!-- Form Template Selection -->
                        <div class="mb-4">
                            <label for="form_template_id" class="form-label required-field">Pilih Jenis
                                Pendaftaran</label>
                            <select class="form-select @error('form_template_id') is-invalid @enderror"
                                id="form_template_id" name="form_template_id" required>
                                <option value="">-- Pilih Jenis Pendaftaran --</option>
                                @foreach($formTemplates as $template)
                                <option value="{{ $template->id }}" {{ old('form_template_id') == $template->id ? 'selected' : '' }}>{{ $template->name }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('form_template_id'))
                            <div class="invalid-feedback">{{ $errors->first('form_template_id') }}</div>
                            @endif
                        </div>
                        @else
                        <input type="hidden" name="form_template_id" value="{{ $formTemplates->first()->id }}">
                        @endif <!-- Payment Information -->
                        @if($formTemplates->count() == 1 && $formTemplates->first()->is_paid)
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fa fa-credit-card fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Informasi Pembayaran</h5>
                                    <p class="mb-0">Pendaftaran ini memerlukan pembayaran sebesar Rp {{ number_format($formTemplates->first()->payment_amount, 0, ',', '.') }}. Anda akan diarahkan ke halaman pembayaran setelah mengisi formulir.</p>
                                </div>
                            </div>
                        </div>
                        @elseif($formTemplates->count() > 1)
                        <div id="paymentInfoContainer" class="alert alert-info mb-4 d-none">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fa fa-credit-card fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Informasi Pembayaran</h5>
                                    <p class="mb-0" id="paymentAmount">Silakan pilih jenis pendaftaran untuk melihat informasi pembayaran.</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Form Fields -->
                        <div id="formFieldsContainer">
                            <div class="alert alert-info mb-4">
                                <i class="fa fa-info-circle me-2"></i>
                                @if($formTemplates->count() > 1)
                                Silakan pilih jenis pendaftaran untuk melihat formulir yang sesuai.
                                @else
                                Silakan isi formulir pendaftaran di bawah ini.
                                @endif
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms_agreement') is-invalid @enderror"
                                    type="checkbox" id="terms_agreement" name="terms_agreement" required {{ old('terms_agreement') ? 'checked' : '' }}>
                                <label class="form-check-label" for="terms_agreement">
                                    Saya setuju dengan <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#termsModal">syarat dan ketentuan</a> yang berlaku.
                                </label>
                                @if($errors->has('terms_agreement'))
                                <div class="invalid-feedback">{{ $errors->first('terms_agreement') }}</div>
                                @endif
                            </div>
                        </div> <!-- Email Confirmation Notice -->
                        <div class="mb-4 alert alert-info">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fa fa-envelope fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Konfirmasi Email</h5>
                                    <p class="mb-0">Email konfirmasi akan dikirimkan ke alamat email yang Anda masukkan pada formulir ini.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-light">
                                <i class="fa fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-paper-plane me-2"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </form> <!-- Form submission capture and email synchronization -->
                    <script>
                        // Add form submission capture for email debugging and email synchronization
                        document.addEventListener('DOMContentLoaded', function() {
                            const form = document.getElementById('registrationForm');

                            form.addEventListener('submit', function(e) {
                                // Prevent default form submission to handle email synchronization first
                                e.preventDefault();

                                try {
                                    // Sinkronkan semua bidang email terlebih dahulu
                                    const emailField = document.querySelector('input[name="email"]');

                                    if (emailField) {
                                        const emailValue = emailField.value;
                                        console.log('Email yang akan dikirim:', emailValue);

                                        // Sinkronkan ke semua bidang response_data yang mengandung email
                                        document.querySelectorAll('input[name^="response_data"][name*="email"]').forEach(function(field) {
                                            field.value = emailValue;
                                            console.log('Sinkronisasi email ke field:', field.name, 'dengan nilai:', emailValue);
                                        });

                                        // Pastikan response_data[email] ada
                                        let responseEmailField = document.querySelector('input[name="response_data[email]"]');
                                        if (!responseEmailField) {
                                            responseEmailField = document.createElement('input');
                                            responseEmailField.type = 'hidden';
                                            responseEmailField.name = 'response_data[email]';
                                            form.appendChild(responseEmailField);
                                            console.log('Membuat field response_data[email]');
                                        }
                                        responseEmailField.value = emailValue;

                                        // Tambahkan juga field email standar jika belum ada
                                        let stdEmailField = document.querySelector('input[name="email"][type="hidden"]');
                                        if (!stdEmailField) {
                                            stdEmailField = document.createElement('input');
                                            stdEmailField.type = 'hidden';
                                            stdEmailField.name = 'email';
                                            form.appendChild(stdEmailField);
                                            console.log('Membuat hidden email field');
                                        }
                                        stdEmailField.value = emailValue;

                                        console.log('Email berhasil disinkronisasi sebelum kirim form. Nilai:', emailValue);
                                    } else {
                                        console.warn('Tidak ada field email yang ditemukan dalam form!');
                                    }

                                    // Create a copy of the form data for debug
                                    var formData = new FormData(form);
                                    console.log('Form data email:', formData.get('email'));
                                    console.log('Form data response_data[email]:', formData.get('response_data[email]'));

                                    // Send a copy of the form data to the debug script for analysis
                                    fetch('/form-field-debug.php', {
                                        method: 'POST',
                                        body: formData
                                    }).catch(function(error) {
                                        console.log('Form debug capture sent');
                                    });

                                    // Tambahkan log untuk verifikasi 
                                    console.log('Form akan dikirim dengan data email:',
                                        emailField ? emailField.value : '(tidak ada field email)'
                                    );

                                    // Continue with form submission after a short delay to ensure debug fetch completes
                                    setTimeout(function() {
                                        form.submit();
                                    }, 100);
                                } catch (err) {
                                    console.error('Error during form submit processing:', err);
                                    // Continue with form submission even if there's an error
                                    form.submit();
                                }
                            });

                            console.log('Form debug capture and email sync initialized');
                        });
                    </script>
                    @else
                    <div class="alert alert-warning mb-0">
                        <i class="fa fa-exclamation-triangle me-2"></i> Formulir pendaftaran untuk event ini belum tersedia.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div><!-- Terms and Conditions Modal -->
<div class="modal fade"
    id="termsModal"
    tabindex="-1"
    aria-labelledby="termsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"
                    id="termsModalLabel">Syarat dan Ketentuan</h5>
                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5>Syarat dan Ketentuan Pendaftaran Event</h5>
                <ol>
                    <li>Pendaftaran event hanya berlaku untuk satu orang.</li>
                    <li>Pastikan data yang diinputkan valid dan benar.</li>
                    <li>Panitia berhak menolak peserta yang tidak memenuhi persyaratan.</li>
                    <li>Bagi peserta yang sudah mendaftar namun berhalangan hadir, tidak ada pengembalian biaya
                        pendaftaran.</li>
                    <li>Peserta wajib mengikuti seluruh rangkaian acara sesuai jadwal yang ditentukan.</li>
                    <li>Peserta wajib mematuhi peraturan yang ditetapkan oleh panitia selama event berlangsung.</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="btn btn-primary"
                    data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Form Email Helpers - Ensure emails are properly detected and sent -->
<script src="{{ asset('js/form-email-helper.js') }}"></script>

<script>
    $(document).ready(function() {
        console.log('Document ready');

        // Update form fields when form template is selected
        $('#form_template_id').change(function() {
            const formTemplateId = $(this).val();
            console.log('Form template selected:', formTemplateId);
            if (formTemplateId) {
                loadFormFields(formTemplateId);
                loadPaymentInfo(formTemplateId);
            } else {
                $('#formFieldsContainer').html('<div class="alert alert-info mb-4"><i class="fa fa-info-circle me-2"></i>Silakan pilih jenis pendaftaran untuk melihat formulir yang sesuai.</div>');
                $('#paymentInfoContainer').addClass('d-none');
            }
        });

        // On page load, if a form template is already selected, load its fields
        const selectedFormTemplate = $('#form_template_id').val();
        console.log('Initial form template value:', selectedFormTemplate);

        // Handle case for single template (hidden input)
        const hiddenTemplate = $('input[name="form_template_id"][type="hidden"]').val();

        if (selectedFormTemplate) {
            loadFormFields(selectedFormTemplate);
            loadPaymentInfo(selectedFormTemplate);
        } else if (hiddenTemplate) {
            console.log('Using hidden form template:', hiddenTemplate);
            loadFormFields(hiddenTemplate);
            // No need to load payment info for single template as it's already shown
        }

        // Function to load payment information
        function loadPaymentInfo(formTemplateId) {
            if (!formTemplateId) {
                return;
            }

            $.ajax({
                url: `/admin/form-templates/${formTemplateId}`,
                method: 'GET',
                dataType: 'json',
                success: function(template) {
                    if (template.is_paid && template.payment_amount > 0) {
                        $('#paymentAmount').text('Pendaftaran ini memerlukan pembayaran sebesar Rp ' + new Intl.NumberFormat('id-ID').format(template.payment_amount) + '. Anda akan diarahkan ke halaman pembayaran setelah mengisi formulir.');
                        $('#paymentInfoContainer').removeClass('d-none');
                    } else {
                        $('#paymentInfoContainer').addClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading payment info:', error);
                    $('#paymentInfoContainer').addClass('d-none');
                }
            });
        }

        // Function to load form fields based on the selected template
        function loadFormFields(formTemplateId) {
            if (!formTemplateId) {
                console.error('No formTemplateId provided');
                return;
            }

            console.log('Loading fields for template ID:', formTemplateId);
            $('#formFieldsContainer').html('<div class="text-center my-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');

            // Debug loading state
            console.log('Form loading started for template:', formTemplateId);

            $.ajax({
                url: `/form-fields/${formTemplateId}/json`,
                method: 'GET',
                dataType: 'json',
                success: function(fields) {
                    console.log('Fields loaded from server:', fields);
                    let html = '';

                    try {
                        // Validate that fields is an array
                        if (!Array.isArray(fields)) {
                            console.error('Expected array of fields, got:', typeof fields);
                            html = '<div class="alert alert-danger mb-4"><i class="fa fa-times-circle me-2"></i>Error loading form fields. Unexpected data format.</div>';
                        } else if (fields.length === 0) {
                            html = '<div class="alert alert-warning mb-4"><i class="fa fa-exclamation-triangle me-2"></i>Belum ada field yang tersedia untuk form ini.</div>';
                        } else {
                            html = '<div class="row">';

                            fields.forEach(function(field, index) {
                                console.log(`Rendering field ${index + 1}/${fields.length}:`, field.name);
                                try {
                                    html += renderFormField(field);
                                } catch (fieldError) {
                                    console.error('Error rendering field:', field, fieldError);
                                    html += '<div class="col-12 alert alert-danger">Error rendering field: ' + field.name + '</div>';
                                }
                            });

                            html += '</div>';
                        }

                        $('#formFieldsContainer').html(html);
                        console.log('Form rendered successfully');
                    } catch (error) {
                        console.error('Error during form rendering:', error);
                        $('#formFieldsContainer').html('<div class="alert alert-danger mb-4"><i class="fa fa-times-circle me-2"></i>Terjadi kesalahan saat memuat formulir: ' + error.message + '</div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    $('#formFieldsContainer').html('<div class="alert alert-danger mb-4"><i class="fa fa-times-circle me-2"></i>Terjadi kesalahan saat memuat formulir. Silakan coba lagi.</div>');
                }
            });
        }

        // Function to render each form field based on its type
        function renderFormField(field) {
            console.log('Rendering field:', field);
            const isRequired = field.is_required;

            // Special handling for email fields to ensure they are properly detected
            let fieldName;
            if (field.type === 'email' || field.name.toLowerCase().includes('email')) {
                // Use 'email' as the direct field name for better detection
                fieldName = 'email';
                // Also include the original field name for backwards compatibility
                const originalFieldName = 'response_data[' + field.name + ']';
                console.log('Email field detected:', field.name, '- Using direct field name for better detection');

                // Create a hidden input that will hold the same value for the original field structure
                setTimeout(() => {
                    const emailField = document.querySelector('input[name="email"]');
                    if (emailField) {
                        emailField.addEventListener('input', function() {
                            const hiddenField = document.querySelector('input[name="' + originalFieldName + '"]');
                            if (hiddenField) hiddenField.value = this.value;
                        });
                    }
                }, 500);
            } else {
                fieldName = 'response_data[' + field.name + ']';
            }

            const oldValue = ''; // In a real application, you would use old() helper

            // Check if field is properly structured
            if (!field.name || !field.type) {
                console.error('Invalid field structure:', field);
                return '<div class="alert alert-danger">Error rendering form field. Please contact administrator.</div>';
            }

            let html = '<div class="' + (field.type === 'textarea' ? 'col-12' : 'col-md-6') + ' mb-3">';
            html += '<label for="' + field.name + '" class="form-label ' + (isRequired ? 'required-field' : '') + '">' + field.label + '</label>';

            // For email fields, add both visible email field and hidden original field
            if (field.type === 'email' || field.name.toLowerCase().includes('email')) {
                const originalFieldName = 'response_data[' + field.name + ']';

                // Tambahkan kedua field - field standar 'email' dan field original format
                html += '<input type="email" id="' + field.name + '" name="email" class="form-control email-field" data-original-field="' + field.name + '" placeholder="' + (field.placeholder || 'contoh: nama@email.com') + '" ' + (isRequired ? 'required' : '') + ' value="' + oldValue + '">';
                html += '<input type="hidden" name="' + originalFieldName + '" value="' + oldValue + '">';

                // Pastikan juga ada response_data.email untuk backward compatibility
                html += '<input type="hidden" name="response_data[email]" value="' + oldValue + '">';

                if (field.description) {
                    html += '<div class="form-text">' + field.description + '</div>';
                }

                // Tambahkan skrip kecil untuk sinkronisasi langsung (lebih cepat daripada event handler global)
                html += '<script>';
                html += 'document.addEventListener("DOMContentLoaded", function() {';
                html += '    const emailField = document.getElementById("' + field.name + '");';
                html += '    if (emailField) {';
                html += '        emailField.addEventListener("input", function() {';
                html += '            document.querySelector(\'input[name="' + originalFieldName + '"]\').value = this.value;';
                html += '            document.querySelector(\'input[name="response_data[email]"]\').value = this.value;';
                html += '            console.log("Email sync: " + this.value);';
                html += '        });';
                html += '    }';
                html += '});';
                html += '</' + 'script>';

                html += '</div>';
                return html;
            }
            switch (field.type) {
                case 'text':
                case 'tel':
                case 'date':
                case 'time':
                case 'number':
                    html += '<input type="' + field.type + '" id="' + field.name + '" name="' + fieldName + '" class="form-control" placeholder="' + (field.placeholder || '') + '" ' + (isRequired ? 'required' : '') + ' value="' + oldValue + '">';
                    break;

                case 'textarea':
                    html += '<textarea id="' + field.name + '" name="' + fieldName + '" class="form-control" placeholder="' + (field.placeholder || '') + '" rows="3" ' + (isRequired ? 'required' : '') + '>' + oldValue + '</textarea>';
                    break;

                case 'select':
                    html += '<select id="' + field.name + '" name="' + fieldName + '" class="form-select" ' + (isRequired ? 'required' : '') + '>';
                    html += '<option value="">-- Pilih ' + field.label + ' --</option>';

                    if (field.options && field.options.length) {
                        field.options.forEach(function(option) {
                            html += '<option value="' + option + '" ' + (oldValue === option ? 'selected' : '') + '>' + option + '</option>';
                        });
                    }

                    html += '</select>';
                    break;

                case 'radio':
                    if (field.options && field.options.length) {
                        field.options.forEach(function(option, index) {
                            html += '<div class="form-check">';
                            html += '<input class="form-check-input" type="radio" name="' + fieldName + '" id="' + field.name + '_' + index + '" value="' + option + '" ' + (oldValue === option ? 'checked' : '') + ' ' + (isRequired ? 'required' : '') + '>';
                            html += '<label class="form-check-label" for="' + field.name + '_' + index + '">' + option + '</label>';
                            html += '</div>';
                        });
                    }
                    break;

                case 'checkbox':
                    if (field.options && field.options.length) {
                        field.options.forEach(function(option, index) {
                            html += '<div class="form-check">';
                            html += '<input class="form-check-input" type="checkbox" name="' + fieldName + '[]" id="' + field.name + '_' + index + '" value="' + option + '" ' + (isRequired ? ' required' : '') + '>';
                            html += '<label class="form-check-label" for="' + field.name + '_' + index + '">' + option + '</label>';
                            html += '</div>';
                        });
                    } else {
                        html += '<div class="form-check">';
                        html += '<input class="form-check-input" type="checkbox" name="' + fieldName + '" id="' + field.name + '" value="1" ' + (oldValue ? 'checked' : '') + ' ' + (isRequired ? 'required' : '') + '>';
                        html += '<label class="form-check-label" for="' + field.name + '">' + field.label + '</label>';
                        html += '</div>';
                    }
                    break;

                case 'file':
                    html += '<input type="file" id="' + field.name + '" name="' + fieldName + '" class="form-control" ' + (isRequired ? 'required' : '') + '>';
                    break;
                default:
                    console.warn('Unknown field type:', field.type);
                    html += '<input type="text" id="' + field.name + '" name="' + fieldName + '" class="form-control" placeholder="' + (field.placeholder || '') + '" ' + (isRequired ? 'required' : '') + ' value="' + oldValue + '">';
                    html += '<div class="form-text text-warning">This field type may not be properly supported</div>';
                    break;
            }

            if (field.description) {
                html += '<div class="form-text">' + field.description + '</div>';
            }
            html += '</div>';
            return html;
        }
    });
</script>
@endpush