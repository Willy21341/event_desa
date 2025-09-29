@extends('layouts.app')

@section('title', 'Kontak Kami - Desa Wisata')

@section('content')
<!-- Header Start -->
<div class="jumbotron jumbotron-fluid mb-5">
    <div class="container text-center py-5">
        <h1 class="text-white display-3">Kontak Kami</h1>
        <div class="d-inline-flex align-items-center text-white">
            <p class="m-0"><a class="text-white" href="/">Beranda</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Kontak</p>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="section-title text-center position-relative pb-3 mb-5">
            <h5 class="fw-bold text-primary text-uppercase">Hubungi Kami</h5>
            <h1 class="mb-0">Jika Anda Ada Pertanyaan, Jangan Ragu Untuk Menghubungi Kami</h1>
        </div>
        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <div class="d-flex align-items-center p-4 bg-light rounded">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle me-4" style="width: 60px; height: 60px;">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-primary mb-2">Telepon</h4>
                        <p class="mb-0">+62 813 1453 0246</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex align-items-center p-4 bg-light rounded">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle me-4" style="width: 60px; height: 60px;">
                        <i class="fa fa-envelope text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-primary mb-2">Email</h4>
                        <p class="mb-0">info@desawisata.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex align-items-center p-4 bg-light rounded">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle me-4" style="width: 60px; height: 60px;">
                        <i class="fa fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-primary mb-2">Alamat</h4>
                        <p class="mb-0">Jalan Desa Wisata No. 123, Kabupaten Sleman, Yogyakarta, Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="bg-light rounded h-100 d-flex align-items-center p-5">
                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <input type="text" name="name" class="form-control border-0 @error('name') is-invalid @enderror" placeholder="Nama Anda" style="height: 55px;" value="{{ old('name') }}">
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-sm-6">
                                <input type="email" name="email" class="form-control border-0 @error('email') is-invalid @enderror" placeholder="Email Anda" style="height: 55px;" value="{{ old('email') }}">
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <input type="text" name="subject" class="form-control border-0 @error('subject') is-invalid @enderror" placeholder="Subjek" style="height: 55px;" value="{{ old('subject') }}">
                                @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control border-0 @error('message') is-invalid @enderror" rows="5" placeholder="Pesan Anda">{{ old('message') }}</textarea>
                                @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-light rounded h-100 d-flex align-items-center p-5">
                    <div class="w-100">
                        <h4 class="text-primary mb-4">Informasi Tambahan</h4>
                        <p class="mb-4">Desa Wisata kami menyediakan berbagai event dan kegiatan menarik untuk mengeksplorasi budaya dan tradisi lokal. Hubungi kami untuk informasi lebih lanjut mengenai:</p>
                        <div class="row">
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Event Festival</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Kompetisi</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Pameran</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Seminar</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Konser</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-check text-primary me-3"></i>
                                    <span>Booking Stand</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h5 class="text-primary mb-3">Jam Operasional</h5>
                            <div class="d-flex justify-content-between">
                                <span>Senin - Jumat:</span>
                                <span>08:00 - 17:00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Sabtu:</span>
                                <span>08:00 - 14:00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Minggu:</span>
                                <span>Tutup</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

@if(session('success'))
<!-- Success Alert -->
<div class="position-fixed top-50 start-50 translate-middle" style="z-index: 9999;">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@endsection

@section('scripts')
@if(session('success'))
<script>
    // Auto dismiss success alert after 5 seconds
    $(document).ready(function() {
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    });
</script>
@endif
@endsection