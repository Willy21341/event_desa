@extends('layouts.app')

@section('title', $formTemplate->name)

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">{{ $formTemplate->name }}</h3>
                        <p class="mb-0"><i class="bi bi-calendar-event"></i> {{ $event->title }}</p>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($formTemplate->description)
                            <div class="mb-4">
                                <div class="alert alert-info">
                                    {{ $formTemplate->description }}
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('events.form.submit', [$event->slug, $formTemplate->id]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            @foreach($formTemplate->fields as $field)
                                <div class="mb-4">
                                    <label for="{{ $field->name }}" class="form-label">
                                        {{ $field->label }}
                                        @if($field->is_required)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    @if($field->description)
                                        <div class="form-text text-muted mb-2">{{ $field->description }}</div>
                                    @endif

                                    @if($field->type == 'text')
                                        <input type="text"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            placeholder="{{ $field->placeholder }}" @if($field->is_required) required @endif>
                                    @elseif($field->type == 'textarea')
                                        <textarea class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}" rows="3"
                                            placeholder="{{ $field->placeholder }}" @if($field->is_required) required
                                            @endif></textarea>
                                    @elseif($field->type == 'number')
                                        <input type="number"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            placeholder="{{ $field->placeholder }}" @if($field->is_required) required @endif>
                                    @elseif($field->type == 'email')
                                        <input type="email"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            placeholder="{{ $field->placeholder }}" @if($field->is_required) required @endif>
                                    @elseif($field->type == 'tel')
                                        <input type="tel"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            placeholder="{{ $field->placeholder }}" @if($field->is_required) required @endif>
                                    @elseif($field->type == 'date')
                                        <input type="date"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            @if($field->is_required) required @endif>
                                    @elseif($field->type == 'time')
                                        <input type="time"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            @if($field->is_required) required @endif>
                                    @elseif($field->type == 'select')
                                        <select class="form-select @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            @if($field->is_required) required @endif>
                                            <option value="">Select an option</option>
                                            @foreach($field->options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($field->type == 'radio')
                                        <div class="mt-2">
                                            @foreach($field->options as $option)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="response_data[{{ $field->name }}]"
                                                        id="{{ $field->name }}_{{ $loop->index }}" value="{{ $option }}"
                                                        @if($field->is_required) required @endif>
                                                    <label class="form-check-label" for="{{ $field->name }}_{{ $loop->index }}">
                                                        {{ $option }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif($field->type == 'checkbox')
                                        <div class="mt-2">
                                            @foreach($field->options as $option)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="response_data[{{ $field->name }}][]"
                                                        id="{{ $field->name }}_{{ $loop->index }}" value="{{ $option }}">
                                                    <label class="form-check-label" for="{{ $field->name }}_{{ $loop->index }}">
                                                        {{ $option }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif($field->type == 'file')
                                        <input type="file"
                                            class="form-control @error('response_data.' . $field->name) is-invalid @enderror"
                                            name="response_data[{{ $field->name }}]" id="{{ $field->name }}"
                                            @if($field->is_required) required @endif>
                                    @endif

                                    @error('response_data.' . $field->name)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Submit Form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection