@extends('layouts.app')

@section('title', 'Set New Password — Istanbul University Alumni Portal')
@section('meta_description', 'Create a new password for your Istanbul University Alumni Portal account.')

@section('content')
<div class="container" style="max-width: 500px; margin-top: 16px; margin-bottom: 48px;">
    <div class="card" style="padding: 40px 36px;">
        <div style="text-align: center; margin-bottom: 26px; padding-bottom: 20px; border-bottom: 1px solid var(--border-cream);">
            <img src="/images/iu-logo.svg" alt="Istanbul University Logo" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
            <h1 class="card-title" style="font-size: 25px; color: var(--iu-navy); margin-bottom: 6px;">Set New Password</h1>
            <p class="card-subtitle" style="margin: 0;">Create a new password of at least 8 characters for your account.</p>
        </div>

        <form action="/reset-password" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $email) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">New Password <span class="required">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="At least 8 characters"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm New Password <span class="required">*</span></label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Re-enter your new password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 12px;">
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                    <span>Update Password</span>
                </button>
                <a href="/login" class="btn btn-secondary" style="width: 100%; justify-content: center;">
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
