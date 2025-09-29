@extends('layouts.admin')

@section('title', 'Edit Form Field')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Form Field</h3>
                    <p class="text-subtitle text-muted">Modify a form field's properties</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.form-templates.index') }}">Form
                                    Templates</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.form-templates.edit', $formField->formTemplate->id) }}">{{ $formField->formTemplate->name }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Field</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Field Details</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.form-fields.update', $formField->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Field Name (ID)</label>
                                    <input type="text" id="name" class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name', $formField->name) }}" required>
                                    <small class="text-muted">This is used as the field identifier (no spaces,
                                        lowercase)</small>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="label">Field Label</label>
                                    <input type="text" id="label" class="form-control @error('label') is-invalid @enderror"
                                        name="label" value="{{ old('label', $formField->label) }}" required>
                                    <small class="text-muted">This is displayed to users filling the form</small>
                                    @error('label')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type">Field Type</label>
                                    <select id="type" class="form-select @error('type') is-invalid @enderror" name="type">
                                        @foreach([
                                            'text' => 'Text',
                                            'textarea' => 'Text Area',
                                            'number' => 'Number',
                                            'email' => 'Email',
                                            'tel' => 'Phone',
                                            'date' => 'Date',
                                            'time' => 'Time',
                                            'select' => 'Dropdown',
                                            'radio' => 'Radio Buttons',
                                            'checkbox' => 'Checkbox',
                                            'file' => 'File Upload'
                                        ] as $value => $label)
                                            <option value="{{ $value }}" {{ old('type', $formField->type) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="order">Display Order</label>
                                    <input type="number" id="order" class="form-control @error('order') is-invalid @enderror" name="order"
                                        value="{{ old('order', $formField->order) }}" min="1" required>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="is_required">Required</label>
                                    <select id="is_required" class="form-select @error('is_required') is-invalid @enderror" name="is_required">
                                        <option value="1" {{ old('is_required', $formField->is_required) ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ old('is_required', $formField->is_required) ? '' : 'selected' }}>No</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3 options-container" id="options-container" @if(in_array($formField->type, ['select', 'radio', 'checkbox'])) style="" @else style="display: none;" @endif>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="options">Options</label>
                                    <textarea class="form-control @error('options') is-invalid @enderror" id="options" name="options" 
                                        rows="5" placeholder="One option per line">{{ old('options', is_array($formField->options) ? implode("\n", $formField->options) : '') }}</textarea>
                                    <small class="text-muted">For select, radio, or checkbox. One option per line.</small>
                                    @error('options')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="placeholder">Placeholder</label>
                                    <input type="text" class="form-control @error('placeholder') is-invalid @enderror" id="placeholder" 
                                        name="placeholder" value="{{ old('placeholder', $formField->placeholder) }}">
                                    <small class="text-muted">Text that appears in the field before the user enters a value</small>
                                    @error('placeholder')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Help Text</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" 
                                        name="description" rows="3">{{ old('description', $formField->description) }}</textarea>
                                    <small class="text-muted">Extra information to help users fill out the field</small>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="form_template_id" value="{{ $formField->form_template_id }}">

                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary me-1 mb-1">Update Field</button>
                            <a href="{{ route('admin.form-templates.edit', $formField->form_template_id) }}"
                                class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const optionsContainer = document.getElementById('options-container');

            typeSelect.addEventListener('change', function () {
                if (['select', 'radio', 'checkbox'].includes(this.value)) {
                    optionsContainer.style.display = '';
                } else {
                    optionsContainer.style.display = 'none';
                }
            });
        });
    </script>
@endsection