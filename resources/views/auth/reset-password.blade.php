@extends('layouts.app')

@section('title', 'Reset Password - Desa Wisata')

@section('styles')
    <style>
        .auth-container {
            max-width: 500px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .btn-auth {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            font-weight: bold;
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="container py-5">
        <div class="auth-container bg-light">
            <div class="auth-header">
                <h2 class="text-primary">Reset Your Password</h2>
                <p>Create a new password for your account</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" class="form-control" id="password" name="password" required autofocus>
                    <small class="form-text text-muted">Password must be at least 8 characters long.</small>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        required>
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Reset Password</button>
            </form>
        </div>
    </div>
@endsection