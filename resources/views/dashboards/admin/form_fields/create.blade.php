@extends('layouts.admin')

@section('title', 'Create Field - ' . $formTemplate->name)

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Field to: {{ $formTemplate->name }}</h3>
                <p class="text-subtitle text-muted">Create a new field for this form template</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.form-templates.index') }}">Form
                                Templates</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('admin.form-templates.fields.index', $formTemplate->id) }}">Fields</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Field</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Field Details</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.form-fields.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="form_template_id" value="{{ $formTemplate->id }}">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="label">Field Label</label>
                                        <input type="text" id="label"
                                            class="form-control @error('label') is-invalid @enderror" name="label"
                                            value="{{ old('label') }}" required>
                                        <small class="text-muted">This is what the user will see</small>
                                        @error('label')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <input type="hidden" id="name" name="name" value="{{ old('name') }}">

                                    <div class="form-group">
                                        <label for="type">Field Type</label>
                                        <select id="type" class="form-select @error('type') is-invalid @enderror"
                                            name="type">
                                            @foreach($fieldTypes as $value => $label)
                                            <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('type')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="placeholder">Placeholder</label>
                                        <input type="text" id="placeholder"
                                            class="form-control @error('placeholder') is-invalid @enderror"
                                            name="placeholder" value="{{ old('placeholder') }}" readonly>
                                        <small class="text-muted">Auto-generated from field label</small>
                                        @error('placeholder')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group" id="optionsGroup">
                                        <label for="options">Options</label>
                                        <textarea id="options"
                                            class="form-control @error('options') is-invalid @enderror" name="options"
                                            rows="5" placeholder="One option per line">{{ old('options') }}</textarea>
                                        <small class="text-muted">For dropdown, radio, or checkbox - one option per
                                            line</small>
                                        @error('options')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea id="description"
                                            class="form-control @error('description') is-invalid @enderror"
                                            name="description"
                                            placeholder="Help text for the field">{{ old('description') }}</textarea>
                                        @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="order">Display Order</label>
                                        <input type="number" id="order"
                                            class="form-control @error('order') is-invalid @enderror" name="order"
                                            value="{{ old('order', 1) }}" min="1">
                                        <small class="text-muted">Position in the form</small>
                                        @error('order')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_required"
                                            name="is_required" value="1" {{ old('is_required') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_required">Required Field</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Save Field</button>
                                <a href="{{ route('admin.form-templates.fields.index', $formTemplate->id) }}"
                                    class="btn btn-light-secondary mb-1">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeField = document.getElementById('type');
        const optionsGroup = document.getElementById('optionsGroup');
        const labelField = document.getElementById('label');
        const nameField = document.getElementById('name');
        const placeholderField = document.getElementById('placeholder');

        // Function to convert label to field name
        function generateFieldName(label) {
            return label
                .toLowerCase()
                .replace(/[^a-z0-9\s]/g, '') // Remove special characters
                .trim()
                .replace(/\s+/g, '_') // Replace spaces with underscores
                .substring(0, 50); // Limit length
        }

        // Function to generate placeholder from label
        function generatePlaceholder(label) {
            return 'Masukkan ' + label.toLowerCase();
        }

        // Auto-generate field name and placeholder from label
        labelField.addEventListener('input', function() {
            const generatedName = generateFieldName(this.value);
            const generatedPlaceholder = generatePlaceholder(this.value);

            nameField.value = generatedName;
            placeholderField.value = generatedPlaceholder;
        });

        function toggleOptionsVisibility() {
            const type = typeField.value;
            if (type === 'select' || type === 'radio' || type === 'checkbox') {
                optionsGroup.style.display = 'block';
            } else {
                optionsGroup.style.display = 'none';
            }
        }

        typeField.addEventListener('change', toggleOptionsVisibility);

        // Set initial state
        toggleOptionsVisibility();

        // Generate initial field name and placeholder if label has value
        if (labelField.value) {
            nameField.value = generateFieldName(labelField.value);
            placeholderField.value = generatePlaceholder(labelField.value);
        }
    });
</script>
@endpush