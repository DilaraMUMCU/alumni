@extends('layouts.app')

@section('title', 'Forgot Password — Istanbul University Alumni Portal')
@section('meta_description', 'Password reset request for the Istanbul University Alumni Portal.')

@section('content')
<div class="container" style="max-width: 500px; margin-top: 16px; margin-bottom: 48px;">
    <div class="card" style="padding: 40px 36px;">
        <div style="text-align: center; margin-bottom: 26px; padding-bottom: 20px; border-bottom: 1px solid var(--border-cream);">
            <img src="/images/iu-logo.svg" alt="Istanbul University Logo" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
            <h1 class="card-title" style="font-size: 25px; color: var(--iu-navy); margin-bottom: 6px;">Forgot Password</h1>
            <p class="card-subtitle" style="margin: 0;">Enter your registered email address and we will send you a secure password reset link.</p>
        </div>

        <form action="/forgot-password" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Registered Email Address <span class="required">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="name@istanbul.edu.tr"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 12px;">
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                    <span>Send Reset Link</span>
                </button>
                <a href="/login" class="btn btn-secondary" style="width: 100%; justify-content: center;">
                    <span>Back to Sign In</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
