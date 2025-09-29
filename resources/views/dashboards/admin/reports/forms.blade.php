@extends('layouts.admin')

@section('title', 'Form Registration Reports')

@section('page-title', 'Form Registration Reports')

@section('styles')
<!-- Date Range Picker CSS -->
<link rel="stylesheet" href="{{ asset('mazer/assets/extensions/daterangepicker/daterangepicker.css') }}">
@endsection

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reports.forms') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="event_id">Select Event</label>
                                    <select name="event_id" id="event_id" class="form-control">
                                        <option value="">All Events</option> @foreach($events as $event)
                                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                            {{ $event->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="payment_status">Payment Status</label>
                                    <select name="payment_status" id="payment_status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="success" {{ request('payment_status') == 'success' ? 'selected' : '' }}>Success</option>
                                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                        <option value="expired" {{ request('payment_status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date_range">Date Range</label>
                                    <input type="text" name="date_range" id="date_range" class="form-control"
                                        placeholder="Select date range" value="{{ $dateRange ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Apply Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Form Registration Summary</h4>
                    <div>
                        <a href="{{ route('admin.reports.forms') }}?{{ http_build_query(request()->except(['_token'])) }}&export=xlsx"
                            class="btn btn-success">
                            <i class="bi bi-file-earmark-excel"></i> Export to Excel
                        </a>
                        <a href="{{ route('admin.reports.forms') }}?{{ http_build_query(request()->except(['_token'])) }}&export=pdf"
                            class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf"></i> Export to PDF
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>Total Form Registrations</h5>
                                    <h2>{{ $totalCount }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Total Revenue</h5>
                                    <h2>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="formResponsesTable">
                            <thead>
                                <tr>
                                    <th>Registration #</th>
                                    <th>Event</th>
                                    <th>Form Template</th>
                                    <th>Respondent</th>
                                    <th>Submission Date</th>
                                    <th>Fee</th>
                                    <th>Payment Status</th>
                                    <th>Check-in Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($formResponses as $response)
                                <tr>
                                    <td>{{ $response->registration_number }}</td>
                                    <td>{{ $response->event->title }}</td>
                                    <td>{{ $response->formTemplate->name }}</td>
                                    <td>{{ $response->getParticipantName() }}</td>
                                    <td>{{ $response->created_at->format('Y-m-d H:i') }}</td>
                                    <td>Rp {{ number_format($response->amount_paid, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                        $badgeClass = 'bg-secondary';
                                        if($response->payment_status == 'success' || $response->payment_status == 'paid') {
                                        $badgeClass = 'bg-success';
                                        } elseif($response->payment_status == 'pending') {
                                        $badgeClass = 'bg-warning';
                                        } elseif($response->payment_status == 'failed') {
                                        $badgeClass = 'bg-danger';
                                        } elseif($response->payment_status == 'expired') {
                                        $badgeClass = 'bg-dark';
                                        }
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ ucfirst($response->payment_status) }}</span>
                                    </td>
                                    <td>
                                        @if($response->check_in_time)
                                        <span class="badge bg-success">Checked In</span>
                                        @else
                                        <span class="badge bg-warning">Not Checked In</span>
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

@section('scripts')
<!-- Date Range Picker -->
<script src="{{ asset('mazer/assets/extensions/moment/moment.min.js') }}"></script>
<script src="{{ asset('mazer/assets/extensions/daterangepicker/daterangepicker.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#date_range').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            },
            autoUpdateInput: false
        });

        $('#date_range').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
        });

        $('#date_range').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        $('#formResponsesTable').DataTable({
            "order": [
                [4, "desc"]
            ]
        });
    });
</script>
@endsection