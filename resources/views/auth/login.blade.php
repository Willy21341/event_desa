@extends('layouts.app')

@section('title', 'Login - Desa Wisata')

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

        .auth-links a {
            margin: 0 10px;
        }
    </style>
@endsection

@section('content')
    <div class="container py-5">
        <div class="auth-container bg-light">
            <div class="auth-header">
                <h2 class="text-primary">Login to Your Account</h2>
                <p>Access your events and activities</p>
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

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf <div class="form-group">
                    <label for="login">Email / User ID</label>
                    <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}" required
                        autofocus>
                    <small class="form-text text-muted">Enter either your email address or your auto-generated User
                        ID</small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Login</button>
            </form>

            <div class="auth-footer">
                <div class="auth-links">
                    <a href="{{ route('password.request') }}">Forgot Password?</a>
                    <a href="{{ route('register') }}">Register</a>
                </div>
            </div>
        </div>
    </div>
@endsection