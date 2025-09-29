@extends('layouts.app')

@section('title', 'Desa Wisata - Daftar Event')

@section('styles') <style>
    /* Event Card Styles */
    .event-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        border-radius: 20px;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        position: relative;
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .event-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #4e73df, #36b9cc, #1cc88a);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .event-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .event-card:hover::before {
        opacity: 1;
    }

    .event-image {
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
        position: relative;
    }

    .event-card:hover .event-image {
        transform: scale(1.05);
    }

    .event-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.1), rgba(54, 185, 204, 0.1));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .event-card:hover .event-image-overlay {
        opacity: 1;
    }

    /* Enhanced Filter Section Styles */
    .filter-section {
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.9);
        position: relative;
        overflow: hidden;
    }

    .filter-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #4e73df, #36b9cc, #1cc88a);
        border-radius: 20px 20px 0 0;
    }

    .filter-section h4 {
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2c3e50;
        display: flex;
        align-items: center;
        font-size: 1.3rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f1f3f4;
    }

    .filter-section h4 i {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-right: 10px;
        font-size: 1.2rem;
    }

    .filter-section .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-section .form-label i {
        margin-right: 8px;
        color: #4e73df;
        font-size: 1rem;
        width: 18px;
        text-align: center;
    }

    .filter-section .form-select,
    .filter-section .form-control {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        background-color: white;
        transition: all 0.3s ease;
        color: #495057;
        font-weight: 500;
    }

    .filter-section .form-select:hover,
    .filter-section .form-control:hover {
        border-color: #4e73df;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.15);
    }

    .filter-section .form-select:focus,
    .filter-section .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
        outline: none;
        transform: translateY(-1px);
    }

    /* Filter Form Input Group Enhancements */
    .filter-section .input-group {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .filter-section .input-group-text {
        border-radius: 0;
        border: 2px solid #e9ecef;
        border-right: none;
        background: linear-gradient(45deg, #f8f9fa, #ffffff);
        color: #4e73df;
        padding: 0.75rem 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 50px;
        height: 48px;
    }

    .filter-section .form-control.border-start-0 {
        border-radius: 0;
        border-left: none;
        border: 2px solid #e9ecef;
        border-left: none;
        padding: 0.75rem 1rem;
        height: 48px;
        line-height: 1.5;
    }

    .filter-section .input-group:hover .input-group-text {
        border-color: #4e73df;
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        color: white;
    }

    .filter-section .input-group:hover .form-control {
        border-color: #4e73df;
    }

    .filter-section .input-group:focus-within .input-group-text {
        border-color: #4e73df;
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        color: white;
    }

    .filter-section .input-group:focus-within .form-control {
        border-color: #4e73df;
        box-shadow: none;
    }

    /* Ensure consistent height for all input elements */
    .filter-section .form-control,
    .filter-section .form-select {
        height: 48px;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    /* Fix alignment issues */
    .filter-section .input-group .form-control {
        flex: 1 1 auto;
        width: 1%;
        min-width: 0;
    }

    .filter-section .input-group .input-group-text {
        flex: 0 0 auto;
        width: auto;
    }

    .filter-section .btn {
        padding: 0.75rem 1.25rem;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-section .btn-primary {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        border: none;
        color: white;
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
    }

    .filter-section .btn-outline-secondary {
        border: 2px solid #e9ecef;
        color: #6c757d;
        background: white;
    }

    .filter-section .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .filter-section .btn-primary:hover {
        background: linear-gradient(45deg, #36b9cc, #4e73df);
        box-shadow: 0 6px 25px rgba(78, 115, 223, 0.4);
    }

    .filter-section .btn-outline-secondary:hover {
        background: #f8f9fa;
        border-color: #4e73df;
        color: #4e73df;
    }

    .filter-divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, #dee2e6, transparent);
        margin: 1.5rem 0;
        opacity: 0.6;
    }

    /* Enhanced Date Inputs */
    .date-inputs {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        margin-bottom: 1rem;
    }

    .date-range-group {
        position: relative;
    }

    .date-range-group label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
        display: block;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .date-range-group .input-group {
        margin-bottom: 0;
    }

    .date-range-group .input-group-text {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        background: linear-gradient(45deg, #f8f9fa, #ffffff);
        border-color: #e9ecef;
        border-width: 2px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .date-range-group .form-control {
        height: 48px;
        font-size: 0.9rem;
        padding: 0.75rem 1rem;
        border-width: 2px;
        font-weight: 500;
        line-height: 1.5;
    }

    .date-range-group .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
    }

    @media (min-width: 1200px) {
        .date-inputs {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }

    /* Enhanced Status Buttons */
    .status-buttons {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 1200px) {
        .status-buttons {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
    }

    .status-btn {
        width: 100%;
        padding: 0.875rem 0.75rem;
        text-align: center;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        color: #495057;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        background: white;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-btn i {
        font-size: 1.1rem;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .status-btn.active {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
        transform: translateY(-2px);
    }

    .status-btn.active i {
        color: white;
        transform: scale(1.1);
    }

    .status-btn:hover:not(.active) {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #4e73df;
        color: #4e73df;
    }

    .status-btn:hover:not(.active) i {
        color: #4e73df;
        transform: scale(1.05);
    }

    .status-btn span {
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* Category Select Enhancement */
    .category-option {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        border-radius: 6px;
        color: white;
        font-size: 12px;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        font-weight: 500;
    }

    .bg-primary {
        color: white !important;
        background: linear-gradient(45deg, #4e73df, #36b9cc) !important;
    }

    /* Event Status Badges */
    .badge-ended {
        background: linear-gradient(45deg, #dc3545, #c82333) !important;
        color: white !important;
        animation: pulse 2s infinite;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.4);
    }

    .badge-ongoing {
        background: linear-gradient(45deg, #28a745, #20c997) !important;
        color: white !important;
        animation: blink 1.5s infinite;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
    }

    .badge-upcoming {
        background: linear-gradient(45deg, #007bff, #6610f2) !important;
        color: white !important;
        animation: glow 2s ease-in-out infinite alternate;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes blink {

        0%,
        50% {
            opacity: 1;
        }

        51%,
        100% {
            opacity: 0.8;
        }
    }

    @keyframes glow {
        from {
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
        }

        to {
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.8);
        }
    }

    /* Event Card Body Enhancements */
    .event-card .card-body {
        padding: 1.5rem;
        background: white;
        position: relative;
        z-index: 2;
    }

    .event-card .card-title {
        font-weight: 700;
        color: #2c3e50;
        font-size: 1.1rem;
        line-height: 1.3;
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
    }

    .event-card:hover .card-title {
        color: #4e73df;
    }

    .event-card .card-text {
        font-size: 0.9rem;
        line-height: 1.5;
        color: #5a6c7d;
    }

    .event-card .card-text i {
        font-size: 0.85rem;
        width: 16px;
        text-align: center;
    }

    .event-card .card-footer {
        background: white !important;
        border: none !important;
        padding: 0 1.5rem 1.5rem;
    }

    .event-card .btn-outline-primary {
        border-radius: 25px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        border: 2px solid #4e73df;
        color: #4e73df;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .event-card .btn-outline-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, #4e73df, #36b9cc);
        transition: left 0.3s ease;
        z-index: -1;
    }

    .event-card .btn-outline-primary:hover {
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }

    .event-card .btn-outline-primary:hover::before {
        left: 0;
    }

    /* Badge Enhancements */
    .badge {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        font-weight: 600;
        border-radius: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge:hover {
        transform: scale(1.05);
    }

    .badge.bg-warning {
        background: linear-gradient(45deg, #f6c23e, #e74a3b) !important;
        color: white !important;
    }

    .badge.bg-primary {
        background: linear-gradient(45deg, #4e73df, #36b9cc) !important;
        color: white !important;
    }

    .badge.bg-dark {
        background: linear-gradient(45deg, #5a5c69, #3a3b45) !important;
        color: white !important;
    }

    /* Position adjustments for multiple badges */
    .position-absolute.top-0.end-0 {
        top: 0.75rem !important;
        right: 0.75rem !important;
    }

    .position-absolute.bottom-0.start-0 {
        bottom: 0.75rem !important;
        left: 0.75rem !important;
    }

    /* Responsive badge positioning */
    @media (max-width: 576px) {
        .position-absolute.top-0.end-0 {
            top: 0.5rem !important;
            right: 0.5rem !important;
        }

        .position-absolute.bottom-0.start-0 {
            bottom: 0.5rem !important;
            left: 0.5rem !important;
        }

        .badge {
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
        }
    }

    /* Status badge specific styles */
    .badge-ended i {
        animation: fadeInOut 2s infinite;
    }

    .badge-ongoing i {
        animation: rotate 2s linear infinite;
    }

    .badge-upcoming i {
        animation: bounce 1s infinite;
    }

    @keyframes fadeInOut {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-3px);
        }

        60% {
            transform: translateY(-2px);
        }
    }

    /* Icon Enhancements */
    .text-primary {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Header Animation */
    @keyframes float {

        0%,
        100% {
            transform: translateY(0px) rotate(0deg);
        }

        50% {
            transform: translateY(-20px) rotate(180deg);
        }
    }

    /* Section Titles Enhancement */
    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 2rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #4e73df, #36b9cc);
        border-radius: 2px;
    }

    .section-title h2 {
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    /* Loading Animation for Cards */
    .event-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .event-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .event-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .event-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .event-card:nth-child(4) {
        animation-delay: 0.4s;
    }

    .event-card:nth-child(5) {
        animation-delay: 0.5s;
    }

    .event-card:nth-child(6) {
        animation-delay: 0.6s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* No Events Alert Enhancement */
    .alert-info {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: none;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        color: #1565c0;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(21, 101, 192, 0.1);
    }

    .alert-info::before {
        content: '📅';
        display: block;
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    /* Smooth Scroll for Sticky Elements */
    .filter-section {
        scrollbar-width: thin;
        scrollbar-color: #4e73df #f1f1f1;
    }

    .filter-section::-webkit-scrollbar {
        width: 6px;
    }

    .filter-section::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .filter-section::-webkit-scrollbar-thumb {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        border-radius: 10px;
    }

    .filter-section::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(45deg, #36b9cc, #4e73df);
    }

    /* Responsive adjustments for mobile */
    @media (max-width: 991px) {
        .filter-section {
            margin-bottom: 3rem;
        }
    }

    /* Custom Scrollbar Styles */
    .filter-section {
        scrollbar-width: thin;
        scrollbar-color: #4e73df #f8f9fa;
    }

    .filter-section::-webkit-scrollbar {
        width: 6px;
    }

    .filter-section::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 10px;
    }

    .filter-section::-webkit-scrollbar-thumb {
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        border-radius: 10px;
    }

    .filter-section::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(45deg, #36b9cc, #4e73df);
    }

    /* Filter Form Spacing */
    .filter-form-group {
        margin-bottom: 1.75rem;
    }

    .filter-form-group:last-child {
        margin-bottom: 0;
    }

    /* Small text improvements */
    .filter-section small {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 500;
        margin-top: 0.5rem;
        display: block;
    }

    .filter-section small i {
        color: #28a745;
        margin-right: 4px;
    }
</style>
@endsection

@section('content')
<!-- Events Header -->
<div class="container-fluid bg-primary py-5 mb-5 position-relative overflow-hidden">
    <!-- Background Animation Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <div class="position-absolute" style="top: 10%; left: 10%; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        <div class="position-absolute" style="top: 60%; right: 15%; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
        <div class="position-absolute" style="top: 30%; left: 70%; width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
    </div>

    <div class="container py-5 position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 text-white mb-3 fw-bold">
                    Jelajahi Event di Desa
                </h1>
                <p class="text-white mb-4 lead fs-5">
                    Temukan berbagai event menarik yang ada di Desa Wisata. Dari festival budaya, kuliner, hingga workshop kreatif.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Events and Filter -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row">
            <!-- Featured Events Section -->
            <div class="col-lg-8">
                @if(isset($popularEvents[0]))
                <div class="section-title">
                    <h2><i class="fas fa-star me-3 text-warning"></i>Event Unggulan</h2>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card event-card h-100">
                            <div class="position-relative">
                                @if($popularEvents[0]->image)
                                <img src="{{ asset('storage/' . $popularEvents[0]->image) }}"
                                    class="card-img-top event-image" alt="{{ $popularEvents[0]->title }}" style="height: 300px;">
                                @else
                                <img src="{{ asset('template/img/event-default.jpg') }}"
                                    class="card-img-top event-image" alt="{{ $popularEvents[0]->title }}" style="height: 300px;">
                                @endif
                                <div class="event-image-overlay"></div>
                                <!-- Featured Badge with Icon -->
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-warning d-flex align-items-center">
                                        <i class="fas fa-star me-1"></i>Unggulan
                                    </span>
                                </div>
                                <!-- Status Badge -->
                                <div class="position-absolute bottom-0 start-0 m-3">
                                    @php
                                    $now = now();
                                    $startDate = $popularEvents[0]->start_date;
                                    $endDate = $popularEvents[0]->end_date;

                                    if ($now->lt($startDate)) {
                                    $statusClass = 'badge-upcoming';
                                    $statusIcon = 'fas fa-hourglass-start';
                                    $statusText = 'Akan Datang';
                                    } elseif ($endDate && $now->gt($endDate)) {
                                    $statusClass = 'badge-ended';
                                    $statusIcon = 'fas fa-check-circle';
                                    $statusText = 'Berakhir';
                                    } elseif (!$endDate && $now->gt($startDate->copy()->addDay())) {
                                    // Jika tidak ada end_date, anggap event berakhir setelah 1 hari
                                    $statusClass = 'badge-ended';
                                    $statusIcon = 'fas fa-check-circle';
                                    $statusText = 'Berakhir';
                                    } else {
                                    $statusClass = 'badge-ongoing';
                                    $statusIcon = 'fas fa-play-circle';
                                    $statusText = 'Sedang Berjalan';
                                    }
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $popularEvents[0]->title }}</h5>
                                <div class="event-meta mb-3">
                                    <p class="card-text text-muted mb-2">
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>{{ $popularEvents[0]->start_date->format('d M Y') }}
                                    </p>
                                    <p class="card-text text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $popularEvents[0]->location }}
                                    </p>
                                </div>
                                <p class="card-text">{{ Str::limit($popularEvents[0]->description, 150) }}</p>
                                @if(isset($popularEvents[0]->total_participants))
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-users me-1"></i>{{ $popularEvents[0]->total_participants }} peserta terdaftar
                                    </small>
                                </p>
                                @endif
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('events.show', $popularEvents[0]->slug) }}"
                                    class="btn btn-outline-primary w-100">
                                    <i class="fas fa-eye me-2"></i>Detail Event
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-5">
                @endif

                <!-- All Events -->
                <div class="section-title">
                    <h2><i class="fas fa-calendar-alt me-3 text-primary"></i>Event Lainnya</h2>
                </div>
                @if($events->count() > 0)
                <div class="row">
                    @foreach($events as $event)
                    {{-- Skip the featured event if it exists in the list to avoid duplication --}}
                    @if(!isset($popularEvents[0]) || $event->id !== $popularEvents[0]->id)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card event-card h-100">
                            <div class="position-relative">
                                @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top event-image"
                                    alt="{{ $event->title }}">
                                @else
                                <img src="{{ asset('template/img/event-default.jpg') }}"
                                    class="card-img-top event-image" alt="{{ $event->title }}">
                                @endif
                                <div class="event-image-overlay"></div>
                                <!-- Category Badge -->
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-primary">
                                        <i class="fas fa-tag me-1"></i>{{ $event->category }}
                                    </span>
                                </div>
                                <!-- Status Badge -->
                                <div class="position-absolute bottom-0 start-0 m-3">
                                    @php
                                    $now = now();
                                    $startDate = $event->start_date;
                                    $endDate = $event->end_date;

                                    if ($now->lt($startDate)) {
                                    $statusClass = 'badge-upcoming';
                                    $statusIcon = 'fas fa-hourglass-start';
                                    $statusText = 'Akan Datang';
                                    } elseif ($endDate && $now->gt($endDate)) {
                                    $statusClass = 'badge-ended';
                                    $statusIcon = 'fas fa-check-circle';
                                    $statusText = 'Berakhir';
                                    } elseif (!$endDate && $now->gt($startDate->copy()->addDay())) {
                                    // Jika tidak ada end_date, anggap event berakhir setelah 1 hari
                                    $statusClass = 'badge-ended';
                                    $statusIcon = 'fas fa-check-circle';
                                    $statusText = 'Berakhir';
                                    } else {
                                    $statusClass = 'badge-ongoing';
                                    $statusIcon = 'fas fa-play-circle';
                                    $statusText = 'Sedang Berjalan';
                                    }
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $event->title }}</h5>
                                <div class="event-meta mb-3">
                                    <p class="card-text text-muted mb-2">
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>{{ $event->start_date->format('d M Y') }}
                                    </p>
                                    <p class="card-text text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $event->location }}
                                    </p>
                                </div>
                                <p class="card-text">{{ Str::limit($event->description, 100) }}</p>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('events.show', $event->slug) }}"
                                    class="btn btn-outline-primary w-100">
                                    <i class="fas fa-eye me-2"></i>Detail Event
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                @else
                <div class="alert alert-info">
                    <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Belum Ada Event</h5>
                    <p class="mb-0">Belum ada event tersedia saat ini. Silakan cek kembali nanti atau gunakan filter untuk mencari event yang sesuai.</p>
                </div>
                @endif
            </div>

            <!-- Filter Section (Sticky) -->
            <div class="col-lg-4">
                <div class="filter-section">
                    <h4>
                        <i class="fas fa-sliders-h"></i>
                        Filter Event
                    </h4>
                    <form action="{{ route('events.index') }}" method="GET">
                        <!-- Search Box -->
                        <div class="filter-form-group">
                            <label for="search" class="form-label">
                                <i class="fas fa-search"></i>
                                Cari Event
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="search" name="search"
                                    placeholder="Nama event, lokasi, deskripsi..." value="{{ request('search') }}">
                            </div>
                            <small>
                                <i class="fas fa-info-circle"></i>
                                Cari berdasarkan nama, lokasi, atau deskripsi event
                            </small>
                        </div>

                        <div class="filter-divider"></div>

                        <!-- Category Filter -->
                        <div class="filter-form-group">
                            <label for="category" class="form-label">
                                <i class="fas fa-tags"></i>
                                Kategori Event
                            </label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                                @endforeach
                            </select>
                            <small>
                                <i class="fas fa-filter"></i>
                                Filter berdasarkan kategori event
                            </small>
                        </div>

                        <!-- Status Filter -->
                        <div class="filter-form-group">
                            <label class="form-label">
                                <i class="fas fa-clock"></i>
                                Status Event
                            </label>
                            <div class="status-buttons">
                                <input type="hidden" name="status" id="status_input" value="{{ request('status', '') }}">
                                <button type="button" class="status-btn {{ !request('status') ? 'active' : '' }}" data-value="">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Semua</span>
                                </button>
                                <button type="button" class="status-btn {{ request('status') === 'upcoming' ? 'active' : '' }}" data-value="upcoming">
                                    <i class="fas fa-hourglass-start"></i>
                                    <span>Akan Datang</span>
                                </button>
                                <button type="button" class="status-btn {{ request('status') === 'ongoing' ? 'active' : '' }}" data-value="ongoing">
                                    <i class="fas fa-play-circle"></i>
                                    <span>Berjalan</span>
                                </button>
                                <button type="button" class="status-btn {{ request('status') === 'past' ? 'active' : '' }}" data-value="past">
                                    <i class="fas fa-history"></i>
                                    <span>Selesai</span>
                                </button>
                            </div>
                        </div>

                        <!-- Date Range Filter -->
                        <div class="filter-form-group">
                            <label class="form-label">
                                <i class="fas fa-calendar-week"></i>
                                Rentang Waktu
                            </label>
                            <div class="date-inputs">
                                <div class="date-range-group">
                                    <label for="date_start">Dari Tanggal</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input type="date"
                                            class="form-control"
                                            id="date_start"
                                            name="date_start"
                                            value="{{ request('date_start') }}"
                                            min="{{ date('Y-m-d') }}"
                                            aria-label="Tanggal Mulai">
                                    </div>
                                </div>
                                <div class="date-range-group">
                                    <label for="date_end">Sampai Tanggal</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input type="date"
                                            class="form-control"
                                            id="date_end"
                                            name="date_end"
                                            value="{{ request('date_end') }}"
                                            min="{{ request('date_start') ?? date('Y-m-d') }}"
                                            aria-label="Tanggal Selesai">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="filter-divider"></div>

                        <!-- Filter Buttons -->
                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-2"></i>Terapkan Filter
                            </button>
                            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-redo me-2"></i>Reset Filter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Events List Container -->
<div class="container-fluid pb-5">
    <div class="container">
        <!-- Pagination if needed -->
        @if(method_exists($events, 'hasPages') && $events->hasPages())
        <div class="row">
            <div class="col-lg-8">
                <div class="d-flex justify-content-center">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts') <script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDate = document.getElementById('date_start');
        const endDate = document.getElementById('date_end');

        // Update end date min value when start date changes
        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            if (endDate.value && endDate.value < this.value) {
                endDate.value = this.value;
            }
            updateDateInputStyle(this);
        });

        endDate.addEventListener('change', function() {
            updateDateInputStyle(this);
        });

        // Clear dependent date when one is cleared
        startDate.addEventListener('change', function() {
            if (!this.value) {
                endDate.value = '';
                updateDateInputStyle(endDate);
            }
        });

        // Function to update date input styling
        function updateDateInputStyle(input) {
            const inputGroup = input.closest('.input-group');
            const icon = inputGroup.querySelector('.input-group-text i');

            if (input.value) {
                icon.style.color = '#4e73df';
                inputGroup.style.borderColor = '#4e73df';
                input.style.borderColor = '#4e73df';
            } else {
                icon.style.color = '';
                inputGroup.style.borderColor = '';
                input.style.borderColor = '';
            }
        }

        // Initialize date input styles
        [startDate, endDate].forEach(updateDateInputStyle);

        // Status button handling
        const statusButtons = document.querySelectorAll('.status-btn');
        const statusInput = document.getElementById('status_input');

        statusButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent any default form submission

                // Remove active class from all buttons
                document.querySelectorAll('.status-btn').forEach(btn =>
                    btn.classList.remove('active')
                );

                // Add active class to clicked button
                this.classList.add('active');

                // Update hidden input value
                const statusInputField = document.getElementById('status_input');
                statusInputField.value = this.dataset.value;

                // Add animation effect
                const icon = this.querySelector('i');
                if (icon) {
                    icon.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        icon.style.transform = '';
                    }, 200);
                }
            });

            // Add hover animation for icon
            button.addEventListener('mouseenter', function() {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.style.transform = 'translateY(-2px)';
                }
            });

            button.addEventListener('mouseleave', function() {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.style.transform = '';
                }
            });
        });

        // Add hover effect to category select
        const categorySelect = document.getElementById('category');
        categorySelect.addEventListener('mouseover', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });

        categorySelect.addEventListener('mouseout', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });

        // Add smooth transition to filter section
        const filterSection = document.querySelector('.filter-section');
        filterSection.style.opacity = '0';
        filterSection.style.transform = 'translateY(20px)';

        setTimeout(() => {
            filterSection.style.transition = 'all 0.5s ease';
            filterSection.style.opacity = '1';
            filterSection.style.transform = 'translateY(0)';
        }, 100);
    });
</script>
<script>
    // Category select enhancement
    const categorySelect = document.getElementById('category');
    categorySelect.addEventListener('mouseover', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
    });

    categorySelect.addEventListener('mouseout', function() {
        this.style.transform = '';
        this.style.boxShadow = '';
    });

    // Add smooth transition to filter section
    const filterSection = document.querySelector('.filter-section');
    filterSection.style.opacity = '0';
    filterSection.style.transform = 'translateY(20px)';

    setTimeout(() => {
        filterSection.style.transition = 'all 0.5s ease';
        filterSection.style.opacity = '1';
        filterSection.style.transform = 'translateY(0)';
    }, 100);
</script>
@endsection