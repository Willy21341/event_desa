@extends('layouts.app')

@section('title', 'Book Stand - ' . $event->title)

@section('styles')
<style>
    .stand-selection-card {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
    }
    
    .stand-selection-card.selected {
        border-color: var(--bs-primary);
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .stand-selection-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none">
            <i class="fa fa-arrow-left me-2"></i> Back to Event
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Stand Booking Form</h4>
                </div>
                <div class="card-body">
                    <h5 class="mb-4">{{ $event->title }}</h5>
                    
                    <form action="{{ route('stands.book', isset($stand) ? $stand->id : '') }}" method="POST">
                        @csrf
                        
                        @if(!isset($stand) && $stands->count() > 1)
                            <div class="mb-4">
                                <h5>Select a Stand</h5>
                                <div class="row">
                                    @foreach($stands as $s)
                                        <div class="col-md-6 mb-3">
                                            <div class="card stand-selection-card" data-stand-id="{{ $s->id }}">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="stand_id" id="stand_{{ $s->id }}" value="{{ $s->id }}" required>
                                                        <label class="form-check-label" for="stand_{{ $s->id }}">
                                                            <h5 class="mb-1">{{ $s->name }}</h5>
                                                            <p class="text-primary fw-bold mb-1">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                                                            
                                                            @if($s->size)
                                                                <span class="badge bg-light text-dark mb-2">{{ $s->size }}</span>
                                                            @endif
                                                            
                                                            <p class="small text-muted mb-0">{{ Str::limit($s->description, 80) }}</p>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="business_name" class="form-label">Business Name</label>
                                    <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name') }}" required>
                                    @error('business_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="contact_name" class="form-label">Contact Name</label>
                                    <input type="text" class="form-control @error('contact_name') is-invalid @enderror" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required>
                                    @error('contact_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-group">
                                <label for="description" class="form-label">Business Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                <small class="text-muted">Briefly describe your business and what you'll be selling/displaying</small>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Submit Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Stand selection cards
        const standCards = document.querySelectorAll('.stand-selection-card');
        
        standCards.forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                // Remove selected class from all cards
                standCards.forEach(c => c.classList.remove('selected'));
                
                // Add selected class to this card
                this.classList.add('selected');
            });
        });
    });
</script>
@endsection
