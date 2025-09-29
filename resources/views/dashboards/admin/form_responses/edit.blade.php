@extends('layouts.admin')

@section('title', 'Edit Form Response')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Form Response</h3>
                    <p class="text-subtitle text-muted">
                        Registration #{{ $formResponse->registration_number }}
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.form-responses.index') }}">Form Responses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Response</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Response Details</h4>
                </div>
                <div class="card-body">                    <form action="{{ route('admin.form-responses.update', $formResponse->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Registration Number</label>
                                    <p class="form-control-plaintext">{{ $formResponse->registration_number }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Event</label>
                                    <p class="form-control-plaintext">{{ $formResponse->event->title }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Form Template</label>
                                    <p class="form-control-plaintext">{{ $formResponse->formTemplate->name }}</p>
                                    <!-- Keep the form_template_id as a hidden field -->
                                    <input type="hidden" name="form_template_id" value="{{ $formResponse->form_template_id }}">
                                    <input type="hidden" name="event_id" value="{{ $formResponse->event_id }}">
                                    <input type="hidden" name="user_id" value="{{ $formResponse->user_id }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" {{ $formResponse->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount_paid">Amount Paid</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="amount_paid" name="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror" value="{{ $formResponse->amount_paid }}">
                                    </div>
                                    @error('amount_paid')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="mt-4">Response Data</h5>
                        <hr>
                        
                        @foreach ($formResponse->formTemplate->fields as $field)
                            <div class="form-group mb-3">
                                <label for="response_data[{{ $field->name }}]">
                                    {{ $field->label }}
                                    @if ($field->is_required)
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>
                                
                                @switch($field->type)
                                    @case('text')
                                    @case('email')
                                    @case('tel')
                                    @case('date')
                                    @case('time')
                                    @case('number')
                                        <input 
                                            type="{{ $field->type }}" 
                                            id="response_data[{{ $field->name }}]"
                                            name="response_data[{{ $field->name }}]"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            value="{{ $formResponse->response_data[$field->name] ?? '' }}"
                                            @if($field->is_required) required @endif
                                            placeholder="{{ $field->placeholder }}"
                                        >
                                        @break
                                        
                                    @case('textarea')
                                        <textarea 
                                            id="response_data[{{ $field->name }}]"
                                            name="response_data[{{ $field->name }}]"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            @if($field->is_required) required @endif
                                            placeholder="{{ $field->placeholder }}"
                                            rows="3"
                                        >{{ $formResponse->response_data[$field->name] ?? '' }}</textarea>
                                        @break
                                        
                                    @case('select')
                                        <select 
                                            id="response_data[{{ $field->name }}]"
                                            name="response_data[{{ $field->name }}]"
                                            class="form-select @error('response_data.' . $field->name) is-invalid @enderror"
                                            @if($field->is_required) required @endif
                                        >
                                            <option value="">-- Select Option --</option>
                                            @foreach($field->options as $option)
                                                <option 
                                                    value="{{ $option }}"
                                                    {{ ($formResponse->response_data[$field->name] ?? '') == $option ? 'selected' : '' }}
                                                >
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @break
                                        
                                    @case('radio')
                                        @foreach($field->options as $option)
                                            <div class="form-check">
                                                <input 
                                                    type="radio"
                                                    id="response_data[{{ $field->name }}]_{{ $loop->index }}"
                                                    name="response_data[{{ $field->name }}]"
                                                    value="{{ $option }}"
                                                    class="form-check-input @error('response_data.' . $field->name) is-invalid @enderror"
                                                    {{ ($formResponse->response_data[$field->name] ?? '') == $option ? 'checked' : '' }}
                                                    @if($field->is_required) required @endif
                                                >
                                                <label class="form-check-label" for="response_data[{{ $field->name }}]_{{ $loop->index }}">
                                                    {{ $option }}
                                                </label>
                                            </div>
                                        @endforeach
                                        @break
                                        
                                    @case('checkbox')
                                        @foreach($field->options as $option)
                                            <div class="form-check">
                                                <input 
                                                    type="checkbox"
                                                    id="response_data[{{ $field->name }}]_{{ $loop->index }}"
                                                    name="response_data[{{ $field->name }}][]"
                                                    value="{{ $option }}"
                                                    class="form-check-input @error('response_data.' . $field->name) is-invalid @enderror"
                                                    {{ in_array($option, $formResponse->response_data[$field->name] ?? []) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="response_data[{{ $field->name }}]_{{ $loop->index }}">
                                                    {{ $option }}
                                                </label>
                                            </div>
                                        @endforeach
                                        @break
                                        
                                    @case('file')
                                        @if(isset($formResponse->response_data[$field->name]) && $formResponse->response_data[$field->name])
                                            <div class="mb-2">
                                                <a href="{{ asset('storage/' . $formResponse->response_data[$field->name]) }}" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-file-earmark"></i> View Current File
                                                </a>
                                            </div>
                                            <input type="hidden" name="response_data[{{ $field->name }}]" value="{{ $formResponse->response_data[$field->name] }}">
                                        @else
                                            <p class="text-muted">No file uploaded (cannot be changed in edit mode)</p>
                                            <input type="hidden" name="response_data[{{ $field->name }}]" value="">
                                        @endif
                                        @break
                                        
                                    @default
                                        <input 
                                            type="text" 
                                            id="response_data[{{ $field->name }}]"
                                            name="response_data[{{ $field->name }}]"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            value="{{ $formResponse->response_data[$field->name] ?? '' }}"
                                            @if($field->is_required) required @endif
                                        >
                                @endswitch
                                
                                @if($field->description)
                                    <small class="text-muted">{{ $field->description }}</small>
                                @endif
                                
                                @error('response_data.' . $field->name)
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endforeach
                        
                        <div class="form-group d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary me-1 mb-1">Update Response</button>
                            <a href="{{ route('admin.form-responses.show', $formResponse->id) }}" class="btn btn-light-secondary me-1 mb-1">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
