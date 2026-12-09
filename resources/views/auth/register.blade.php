@extends('layouts.app')

@section('title', 'Create Account — Istanbul University Alumni Portal')
@section('meta_description', 'New user registration page for the Istanbul University Alumni Portal.')

@push('styles')
<style>
    .register-shell {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        max-width: 1120px;
        margin: 8px auto 32px auto;
    }

    @media (max-width: 960px) {
        .register-shell {
            grid-template-columns: 1fr;
        }
    }

    .register-aside {
        background: var(--iu-navy);
        color: var(--ink-white);
        border-radius: var(--radius-hero);
        padding: 36px 30px;
        border: 1px solid rgba(212, 175, 55, 0.28);
        box-shadow: var(--shadow-card);
        position: sticky;
        top: 100px;
    }

    @media (max-width: 960px) {
        .register-aside {
            position: static;
        }
    }

    .register-aside-logo {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    .register-aside-logo img {
        width: 52px;
        height: 52px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .register-aside h2 {
        font-family: var(--font-serif);
        font-size: 23px;
        line-height: 1.3;
        color: #FFFFFF;
        margin-bottom: 12px;
    }

    .register-aside p {
        font-size: 13.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin-bottom: 22px;
    }

    .onboarding-steps {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin: 0;
        padding: 0;
    }

    .onboarding-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
    }

    .onboarding-step-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(212, 175, 55, 0.2);
        border: 1px solid var(--iu-gold);
        color: var(--iu-gold);
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .onboarding-step-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 3px;
    }

    .onboarding-step-desc {
        font-size: 12.5px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.72);
    }

    .register-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 40px;
        box-shadow: var(--shadow-card);
    }

    @media (max-width: 640px) {
        .register-card {
            padding: 24px 20px;
        }
    }

    .unverified-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        background: var(--canvas-tint);
        border: 1px solid var(--iu-gold-border);
        border-left: 4px solid var(--iu-gold);
        border-radius: 12px;
        margin-bottom: 28px;
        font-size: 13px;
        line-height: 1.6;
        color: var(--ink-charcoal);
    }

    .unverified-notice svg {
        color: var(--iu-crimson);
        flex-shrink: 0;
        margin-top: 2px;
    }

    .form-section-heading {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--iu-crimson);
        margin: 24px 0 14px 0;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-cream);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .form-section-heading:first-of-type {
        margin-top: 0;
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

    .password-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-input-wrap .form-control {
        padding-right: 44px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: var(--ink-secondary);
        cursor: pointer;
        padding: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: color 0.15s ease, background 0.15s ease;
    }

    .password-toggle-btn:hover {
        color: var(--iu-navy);
        background: rgba(11, 27, 61, 0.05);
    }

    .field-error-msg {
        color: var(--rose-danger);
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
    }

    .form-control.is-invalid {
        border-color: var(--rose-danger);
    }

    .terms-box {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px 16px;
        background: var(--surface-card-subtle);
        border: 1px solid var(--border-cream);
        border-radius: 12px;
        margin-top: 8px;
        font-size: 13px;
        line-height: 1.55;
        color: var(--ink-charcoal);
        cursor: pointer;
    }

    .terms-box input[type="checkbox"] {
        width: 17px;
        height: 17px;
        margin-top: 2px;
        accent-color: var(--iu-crimson);
        flex-shrink: 0;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="register-shell">

        <!-- Institutional Onboarding Info Column -->
        <aside class="register-aside">
            <div class="register-aside-logo">
                <img src="/images/iu-logo.svg" alt="Istanbul University Logo">
                <div>
                    <div style="font-size: 13px; font-weight: 800; letter-spacing: 0.4px; color: #FFFFFF;">ISTANBUL UNIVERSITY</div>
                    <div style="font-size: 11.5px; color: var(--iu-gold); font-weight: 600;">Alumni &amp; Career Portal</div>
                </div>
            </div>

            <h2>Join the Institutional Network</h2>
            <p>
                Register for the Istanbul University student, alumni, and faculty network to stay connected with career opportunities and academic announcements.
            </p>

            <ul class="onboarding-steps">
                <li class="onboarding-step">
                    <span class="onboarding-step-num">1</span>
                    <div>
                        <div class="onboarding-step-title">Account Creation</div>
                        <div class="onboarding-step-desc">Complete your initial registration by entering your identity, contact, and faculty/department details.</div>
                    </div>
                </li>
                <li class="onboarding-step">
                    <span class="onboarding-step-num">2</span>
                    <div>
                        <div class="onboarding-step-title">Initial Unverified Status</div>
                        <div class="onboarding-step-desc">First-time users are automatically enrolled with the <strong>Unverified (unverified)</strong> role.</div>
                    </div>
                </li>
                <li class="onboarding-step">
                    <span class="onboarding-step-num">3</span>
                    <div>
                        <div class="onboarding-step-title">Role-Based Permissions</div>
                        <div class="onboarding-step-desc">Once verification is completed, role-specific permissions such as student/alumni job applications or faculty event creation are enabled.</div>
                    </div>
                </li>
            </ul>
        </aside>

        <!-- Main Registration Form Card -->
        <div class="register-card">
            <div style="border-bottom: 1px solid var(--border-cream); padding-bottom: 20px; margin-bottom: 22px;">
                <span class="badge-pill badge-crimson" style="margin-bottom: 8px;">New User Registration</span>
                <h1 class="card-title" style="font-size: 28px; color: var(--iu-navy);">Membership Registration Form</h1>
                <p class="card-subtitle">Please complete the information below to create your account on the portal.</p>
            </div>

            <!-- Unverified Role Information Banner -->
            <div class="unverified-notice">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <div>
                    <strong>Notice — Initial Role Pending Verification:</strong>
                    For security purposes, new accounts are created with the <strong>Unverified (unverified)</strong> role. During this stage, you can view and update your profile; role-based permissions such as applying for jobs or creating events will be activated upon verification.
                </div>
            </div>

            <form action="/register" method="POST" novalidate>
                @csrf

                <!-- Section 1: Account & Credentials -->
                <div class="form-section-heading">
                    <span>1. Account &amp; Identity Details</span>
                    <span style="font-size: 11px; font-weight: 600; color: var(--ink-secondary); text-transform: none;">* Required Fields</span>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="e.g., Zeynep Kaya"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                        >
                        @error('name')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="name@ogr.iu.edu.tr or @istanbul.edu.tr"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >
                        @error('email')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password <span class="required">*</span></label>
                        <div class="password-input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="At least 8 characters"
                                required
                                minlength="8"
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle-btn" data-target="password" aria-label="Show/Hide Password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password <span class="required">*</span></label>
                        <div class="password-input-wrap">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Re-enter your password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle-btn" data-target="password_confirmation" aria-label="Show/Hide Confirm Password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Academic Information -->
                <div class="form-section-heading">
                    <span>2. Academic Information</span>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="department">Faculty / Department <span class="required">*</span></label>
                        <input
                            type="text"
                            id="department"
                            name="department"
                            list="iu-departments"
                            class="form-control @error('department') is-invalid @enderror"
                            placeholder="e.g., Faculty of Computer and Information Technologies"
                            value="{{ old('department') }}"
                            required
                        >
                        <datalist id="iu-departments">
                            <option value="Computer Engineering"></option>
                            <option value="Faculty of Law"></option>
                            <option value="Faculty of Economics"></option>
                            <option value="School of Business"></option>
                            <option value="Istanbul Faculty of Medicine"></option>
                            <option value="Faculty of Letters"></option>
                            <option value="Faculty of Science"></option>
                            <option value="Faculty of Communication"></option>
                            <option value="Faculty of Political Sciences"></option>
                            <option value="Faculty of Pharmacy"></option>
                            <option value="Faculty of Dentistry"></option>
                        </datalist>
                        @error('department')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="graduation_year">Graduation / Expected Graduation Year</label>
                        <input
                            type="number"
                            id="graduation_year"
                            name="graduation_year"
                            class="form-control @error('graduation_year') is-invalid @enderror"
                            placeholder="e.g., 2026"
                            min="1950"
                            max="2035"
                            value="{{ old('graduation_year') }}"
                        >
                        <div class="form-help">Optional for academic staff.</div>
                        @error('graduation_year')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Professional & Network Details -->
                <div class="form-section-heading">
                    <span>3. Professional Profile Details (Optional)</span>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="current_company">Current Organization / Company</label>
                        <input
                            type="text"
                            id="current_company"
                            name="current_company"
                            class="form-control @error('current_company') is-invalid @enderror"
                            placeholder="e.g., ASELSAN, TUBITAK, or Istanbul University"
                            value="{{ old('current_company') }}"
                        >
                        @error('current_company')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="job_title">Current Title / Position</label>
                        <input
                            type="text"
                            id="job_title"
                            name="job_title"
                            class="form-control @error('job_title') is-invalid @enderror"
                            placeholder="e.g., Software Engineer, Intern, Research Assistant"
                            value="{{ old('job_title') }}"
                        >
                        @error('job_title')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="linkedin_url">LinkedIn Profile URL</label>
                        <input
                            type="url"
                            id="linkedin_url"
                            name="linkedin_url"
                            class="form-control @error('linkedin_url') is-invalid @enderror"
                            placeholder="https://linkedin.com/in/username"
                            value="{{ old('linkedin_url') }}"
                        >
                        @error('linkedin_url')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="skills">Skills &amp; Areas of Expertise</label>
                        <input
                            type="text"
                            id="skills"
                            name="skills"
                            class="form-control @error('skills') is-invalid @enderror"
                            placeholder="PHP, Laravel, Data Analysis, Public Law"
                            value="{{ old('skills') }}"
                        >
                        <div class="form-help">Separate multiple skills with commas.</div>
                        @error('skills')
                            <div class="field-error-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Terms & Consent -->
                <div class="form-group" style="margin-top: 8px;">
                    <label class="terms-box" for="terms">
                        <input type="checkbox" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                        <span>
                            I have read the Istanbul University Alumni Portal membership terms and personal data protection (KVKK) privacy notice, and I accept that my account will initially be created with <strong>Unverified</strong> status. <span class="required">*</span>
                        </span>
                    </label>
                    @error('terms')
                        <div class="field-error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Actions -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--border-cream);">
                    <a href="/" class="btn btn-secondary">Back to Home</a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                        <span>Create Account &amp; Register</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.password-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
@endpush
@endsection
