@extends('layouts.admin')

@section('title', 'Form Response Details')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Form Response Details</h3>
                    <p class="text-subtitle text-muted">
                        Registration #{{ $formResponse->registration_number }} for {{ $formResponse->formTemplate->name }}
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.form-responses.index') }}">Form Responses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">View Response</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Response Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Registration Number</label>
                                <p class="font-bold">{{ $formResponse->registration_number }}</p>
                            </div>
                            <div class="form-group">
                                <label>Form Template</label>
                                <p>{{ $formResponse->formTemplate->name }}</p>
                            </div>
                            <div class="form-group">
                                <label>Event</label>
                                <p>{{ $formResponse->event->title }}</p>
                            </div>                            <div class="form-group">
                                <label>Status</label>
                                <p>
                                    @if($formResponse->status === 'paid' || $formResponse->status === 'confirmed' || $formResponse->status === 'success' || $formResponse->payment_status === 'paid' || $formResponse->payment_status === 'success' || $formResponse->payment_status === 'settlement')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($formResponse->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($formResponse->status === 'cancelled' || $formResponse->status === 'cancel')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-info">{{ ucfirst($formResponse->status) }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="form-group">
                                <label>Amount Paid</label>
                                <p>{{ number_format($formResponse->amount_paid, 0, ',', '.') }}</p>
                            </div>
                            <div class="form-group">
                                <label>Submitted By</label>
                                <p>
                                    @if($formResponse->user)
                                        {{ $formResponse->user->name }} ({{ $formResponse->user->email }})
                                    @else
                                        <span class="text-muted">Guest Submission</span>
                                    @endif
                                </p>
                            </div>
                            <div class="form-group">
                                <label>Submitted On</label>
                                <p>{{ $formResponse->created_at->format('d F Y, H:i:s') }}</p>
                            </div>
                            <div class="form-group">
                                <label>Check-In Status</label>
                                <p>
                                    @if($formResponse->checked_in_at)
                                        <span class="badge bg-success">Checked In at {{ $formResponse->checked_in_at->format('d/m/Y H:i') }}</span>
                                    @else
                                        <span class="badge bg-secondary">Not Checked In</span>
                                        <form action="{{ route('admin.form-responses.check-in', $formResponse->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-box-arrow-in-right"></i> Check In
                                            </button>
                                        </form>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.form-responses.edit', $formResponse->id) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Edit Response
                                </a>
                                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                                <form id="delete-form" action="{{ route('admin.form-responses.destroy', $formResponse->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </div>
                      <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title">QR Code</h4>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                {!! QrCode::size(200)->generate(route('form-response.show', $formResponse->registration_number)) !!}
                            </div>
                            <p class="text-muted">Scan to view response or check-in</p>
                            <button id="print-qr-btn" class="btn btn-primary mt-2">
                                <i class="bi bi-printer"></i> Print QR Code
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Form Response Data</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 30%">Field</th>
                                        <th>Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($formResponse->formTemplate->fields as $field)
                                        <tr>
                                            <td>
                                                <strong>{{ $field->label }}</strong>
                                                @if($field->is_required)
                                                    <span class="text-danger">*</span>
                                                @endif
                                                @if($field->description)
                                                    <p class="text-muted small">{{ $field->description }}</p>
                                                @endif
                                            </td>
                                            <td>
                                                @if(isset($formResponse->response_data[$field->name]))
                                                    @switch($field->type)
                                                        @case('file')
                                                            @if($formResponse->response_data[$field->name])
                                                                <a href="{{ asset('storage/' . $formResponse->response_data[$field->name]) }}" target="_blank">
                                                                    View File
                                                                </a>
                                                            @else
                                                                <span class="text-muted">No file uploaded</span>
                                                            @endif
                                                            @break
                                                        @case('checkbox')
                                                            @if(is_array($formResponse->response_data[$field->name]))
                                                                <ul>
                                                                    @foreach($formResponse->response_data[$field->name] as $option)
                                                                        <li>{{ $option }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                {{ $formResponse->response_data[$field->name] ? 'Yes' : 'No' }}
                                                            @endif
                                                            @break
                                                        @case('textarea')
                                                            {!! nl2br(e($formResponse->response_data[$field->name])) !!}
                                                            @break
                                                        @default
                                                            {{ $formResponse->response_data[$field->name] }}
                                                    @endswitch
                                                @else
                                                    <span class="text-muted">No response</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete() {
            if (confirm('Are you sure you want to delete this form response? This action cannot be undone.')) {
                document.getElementById('delete-form').submit();
            }
        }

        document.getElementById('print-qr-btn').addEventListener('click', function() {
            const qrCode = document.querySelector('.card-body.text-center').innerHTML;
            const regNumber = document.querySelector('.font-bold').textContent;
            const cardTitle = document.querySelector('.card-title').textContent;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Print QR Code - ${cardTitle}</title>
                    <style>
                        body {
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            justify-content: center;
                            height: 100vh;
                            margin: 0;
                            padding: 20px;
                            font-family: Arial, sans-serif;
                        }
                        .qr-container {
                            text-align: center;
                        }
                        .registration-info {
                            margin-top: 10px;
                            font-size: 16px;
                        }
                    </style>
                </head>
                <body>
                    <div class="qr-container">
                        ${qrCode}
                        <div class="registration-info">
                            <strong>Registration Number:</strong> ${regNumber}
                        </div>
                    </div>
                    <script>
                        window.onload = function() {
                            // Remove the print button from the printed page
                            const printBtn = document.querySelector("#print-qr-btn");
                            if (printBtn) {
                                printBtn.style.display = "none";
                            }
                            window.print();
                            setTimeout(function() { window.close(); }, 500);
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        });
    </script>
@endpush