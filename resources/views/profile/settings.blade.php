@extends('layouts.app')

@section('title', 'Profile & Account Settings — Istanbul University Alumni Portal')
@section('meta_description', 'Manage your personal profile details, skills, and account security settings.')

@push('styles')
<style>
    .profile-settings-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 28px;
        align-items: start;
        max-width: 1120px;
        margin: 8px auto 40px auto;
    }

    @media (max-width: 920px) {
        .profile-settings-layout {
            grid-template-columns: 1fr;
        }
    }

    .profile-sidebar-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 28px 24px;
        box-shadow: var(--shadow-card);
        position: sticky;
        top: 100px;
    }

    @media (max-width: 920px) {
        .profile-sidebar-card {
            position: static;
        }
    }

    .profile-avatar-lg {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--iu-navy);
        color: var(--iu-gold);
        border: 2px solid var(--iu-gold);
        font-family: var(--font-serif);
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px auto;
    }

    .profile-side-nav {
        list-style: none;
        padding: 0;
        margin: 22px 0 0 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .profile-side-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink-charcoal);
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .profile-side-link:hover {
        background: var(--canvas-tint);
        color: var(--iu-crimson);
    }

    .profile-side-link.active {
        background: var(--iu-crimson-soft);
        color: var(--iu-crimson);
        border: 1px solid var(--iu-crimson-border);
    }

    .capability-list {
        list-style: none;
        padding: 0;
        margin: 14px 0 0 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 12.5px;
    }

    .capability-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--surface-card-subtle);
        border: 1px solid var(--border-cream);
    }

    .settings-form-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 34px 36px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-card);
    }

    @media (max-width: 640px) {
        .settings-form-card {
            padding: 24px 20px;
        }
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    @media (max-width: 640px) {
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .badge-navy {
        background: rgba(11, 27, 61, 0.1);
        color: var(--iu-navy);
        border: 1px solid rgba(11, 27, 61, 0.22);
    }
</style>
@endpush

@section('content')
@php
    $skillsStr = is_array($user->skills) ? implode(', ', $user->skills) : (string) ($user->skills ?? '');
@endphp

<div class="container">
    <div class="profile-settings-layout">

        <!-- Left User Sidebar -->
        <aside class="profile-sidebar-card">
            <div style="text-align: center; padding-bottom: 18px; border-bottom: 1px solid var(--border-cream);">
                @if (!empty($user->avatar_url))
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="width: 76px; height: 76px; border-radius: 50%; object-fit: cover; border: 2px solid var(--iu-gold); margin: 0 auto 14px auto; display: block;">
                @else
                    <div class="profile-avatar-lg">{{ mb_substr($user->name, 0, 1) }}</div>
                @endif
                <h2 style="font-size: 19px; color: var(--iu-navy); margin-bottom: 4px;">{{ $user->name }}</h2>
                <div style="font-size: 12.5px; color: var(--ink-secondary); margin-bottom: 10px;">{{ $user->email }}</div>
                <span class="badge-pill {{ \App\Models\User::formatRoleBadgeClass($user->role) }}">
                    {{ \App\Models\User::formatRoleLabel($user->role) }}
                </span>
            </div>

            <ul class="profile-side-nav">
                <li>
                    <a href="/profile/settings" class="profile-side-link active">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        <span>Profile &amp; Account Settings</span>
                    </a>
                </li>
                <li>
                    <a href="/profile/dashboard" class="profile-side-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        <span>Personal Activity Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/users/{{ $user->id }}" class="profile-side-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <span>My Public Profile</span>
                    </a>
                </li>
                @if ($user->isAdmin())
                    <li>
                        <a href="/admin" class="profile-side-link">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                            <span>Admin Management Panel</span>
                        </a>
                    </li>
                @endif
            </ul>

            <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-cream);">
                <div style="font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: var(--ink-secondary);">
                    Role Permissions
                </div>
                <ul class="capability-list">
                    <li class="capability-item">
                        <span>Job Applications</span>
                        <strong style="color: {{ $user->canApplyToJobs() ? 'var(--mint-success)' : 'var(--ink-muted)' }};">
                            {{ $user->canApplyToJobs() ? 'Enabled' : 'Disabled' }}
                        </strong>
                    </li>
                    <li class="capability-item">
                        <span>Publish Job Postings</span>
                        <strong style="color: {{ $user->canPublishJobs() ? 'var(--mint-success)' : 'var(--ink-muted)' }};">
                            {{ $user->canPublishJobs() ? 'Enabled' : 'Disabled' }}
                        </strong>
                    </li>
                    <li class="capability-item">
                        <span>Create Events</span>
                        <strong style="color: {{ $user->canCreateEvents() ? 'var(--mint-success)' : 'var(--ink-muted)' }};">
                            {{ $user->canCreateEvents() ? 'Enabled' : 'Disabled' }}
                        </strong>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Right Settings Forms -->
        <div>
            @if ($user->isUnverified())
                <div style="display: flex; align-items: flex-start; gap: 12px; padding: 16px 20px; margin-bottom: 22px; background: var(--canvas-tint); border: 1px solid var(--iu-gold-border); border-left: 4px solid var(--iu-gold); border-radius: 14px; font-size: 13.5px; color: var(--ink-charcoal);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="color: var(--iu-crimson); flex-shrink: 0; margin-top: 2px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div>
                        <strong>Verification Pending (Unverified):</strong>
                        You can update your profile details and password. Job applications and role-based permissions will be activated once verification is completed.
                    </div>
                </div>
            @endif

            <!-- Card 0: Profile Avatar Upload (Cloudinary) -->
            <div class="settings-form-card">
                <div style="border-bottom: 1px solid var(--border-cream); padding-bottom: 16px; margin-bottom: 20px;">
                    <span class="badge-pill badge-gold" style="margin-bottom: 6px;">Cloudinary Media Service</span>
                    <h2 style="font-size: 21px; color: var(--iu-navy); margin: 0;">Profile Photo</h2>
                    <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                        Your profile photo is uploaded to Cloudinary with automatic optimization (`f_auto, q_auto`).
                    </p>
                </div>

                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    @if (!empty($user->avatar_url))
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 2px solid var(--iu-gold); flex-shrink: 0;">
                    @else
                        <div class="profile-avatar-lg" style="margin: 0; flex-shrink: 0;">{{ mb_substr($user->name, 0, 1) }}</div>
                    @endif

                    <form action="/profile/avatar" method="POST" enctype="multipart/form-data" style="flex: 1; min-width: 240px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        @csrf
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control" style="flex: 1; min-width: 200px;" required>
                        <button type="submit" class="btn btn-primary btn-sm">Upload Photo</button>
                    </form>

                    @if (!empty($user->avatar_url))
                        <form action="/profile/avatar" method="POST" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    @endif
                </div>
                <div class="form-help" style="margin-top: 10px;">Upload an image in JPG, PNG, WEBP, or GIF format (max 5 MB).</div>
            </div>

            <!-- Card 1: Personal & Academic Profile Settings -->
            <div class="settings-form-card">
                <div style="border-bottom: 1px solid var(--border-cream); padding-bottom: 16px; margin-bottom: 22px;">
                    <span class="badge-pill badge-crimson" style="margin-bottom: 6px;">Personal Information</span>
                    <h1 style="font-size: 24px; color: var(--iu-navy); margin: 0;">Profile Settings</h1>
                    <p style="font-size: 13.5px; color: var(--ink-secondary); margin-top: 4px;">
                        Keep your contact, faculty, and career details up to date.
                    </p>
                </div>

                <form action="/profile/settings" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="department">Faculty / Department <span class="required">*</span></label>
                            <input type="text" id="department" name="department" class="form-control" required value="{{ old('department', $user->department) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="graduation_year">Graduation Year</label>
                            <input type="number" id="graduation_year" name="graduation_year" class="form-control" min="1950" max="2035" value="{{ old('graduation_year', $user->graduation_year) }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="current_company">Current Organization / Company</label>
                            <input type="text" id="current_company" name="current_company" class="form-control" value="{{ old('current_company', $user->current_company) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="job_title">Title / Position</label>
                            <input type="text" id="job_title" name="job_title" class="form-control" value="{{ old('job_title', $user->job_title) }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="linkedin_url">LinkedIn Profile URL</label>
                            <input type="url" id="linkedin_url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/..." value="{{ old('linkedin_url', $user->linkedin_url) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">System Role (Read-Only)</label>
                            <input type="text" class="form-control" value="{{ \App\Models\User::formatRoleLabel($user->role) }} ({{ $user->role }})" disabled style="background: var(--canvas-tint); cursor: not-allowed;">
                            <div class="form-help">Role changes are managed solely through verification or by a system administrator.</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="skills">Skills &amp; Areas of Expertise</label>
                        <input type="text" id="skills" name="skills" class="form-control" placeholder="PHP, Laravel, Data Science" value="{{ old('skills', $skillsStr) }}">
                        <div class="form-help">Separate multiple skills with commas.</div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; padding-top: 16px; border-top: 1px solid var(--border-cream);">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- Card 2: Password & Security Settings -->
            <div class="settings-form-card">
                <div style="border-bottom: 1px solid var(--border-cream); padding-bottom: 16px; margin-bottom: 22px;">
                    <span class="badge-pill badge-neutral" style="margin-bottom: 6px;">Account Security</span>
                    <h2 style="font-size: 21px; color: var(--iu-navy); margin: 0;">Update Password</h2>
                    <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                        Set a strong password of at least 8 characters to protect your account.
                    </p>
                </div>

                <form action="/profile/password" method="POST">
                    @csrf
                    @method('PATCH')

                    @if (!empty($user->password))
                        <div class="form-group">
                            <label class="form-label" for="current_password">Current Password <span class="required">*</span></label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required autocomplete="current-password">
                        </div>
                    @endif

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="password">New Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm New Password <span class="required">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Re-enter your new password">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; padding-top: 16px; border-top: 1px solid var(--border-cream);">
                        <button type="submit" class="btn btn-sapphire">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
