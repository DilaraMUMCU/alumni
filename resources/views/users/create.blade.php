@extends('layouts.app')

@section('title', 'New Alumni / Student Registration — Istanbul University Alumni Portal')
@section('meta_description', 'New profile creation form for the Istanbul University Alumni Portal.')

@section('content')
<div class="container" style="max-width: 720px;">

    <!-- Top Breadcrumb -->
    <div style="margin-bottom: 24px;">
        <a href="/users" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Back to Alumni Directory</span>
        </a>
    </div>

    <!-- Registration Card -->
    <div class="card" style="padding: 36px;">
        <div class="card-header" style="border-bottom: 1px solid var(--border-cream); padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <span class="badge-pill badge-crimson" style="margin-bottom: 6px;">Registration</span>
                <h1 class="card-title" style="font-size: 26px;">New Alumni or Student Profile</h1>
                <p class="card-subtitle">Complete the details below to join the Istanbul University community or create a new profile.</p>
            </div>
        </div>

        <form action="/users" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="e.g., Dr. Ahmet Yilmaz" required value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="e.g., ahmet@istanbul.edu.tr" required value="{{ old('email') }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="role">Membership Role <span class="required">*</span></label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="unverified" {{ old('role') === 'unverified' ? 'selected' : '' }}>Unverified</option>
                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="alumni" {{ old('role', 'alumni') === 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="academics" {{ in_array(old('role'), ['academics', 'academician'], true) ? 'selected' : '' }}>Academics</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="graduation_year">Graduation Year</label>
                    <input type="number" id="graduation_year" name="graduation_year" class="form-control" placeholder="2022" min="1950" max="2035" value="{{ old('graduation_year') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="department">Department / Faculty</label>
                <input type="text" id="department" name="department" class="form-control" placeholder="e.g., Faculty of Law / Computer Engineering" value="{{ old('department') }}">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="job_title">Current Title / Position</label>
                    <input type="text" id="job_title" name="job_title" class="form-control" placeholder="e.g., Attorney / Software Engineer" value="{{ old('job_title') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="current_company">Current Organization / Company</label>
                    <input type="text" id="current_company" name="current_company" class="form-control" placeholder="e.g., ASELSAN / Google" value="{{ old('current_company') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="linkedin_url">LinkedIn Profile URL</label>
                <input type="url" id="linkedin_url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/username" value="{{ old('linkedin_url') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="skills">Skills & Areas of Expertise</label>
                <input type="text" id="skills" name="skills" class="form-control" placeholder="Law, IT Law, or Python, Cloud, AI" value="{{ old('skills') }}">
                <div class="form-help">Enter skills separated by commas.</div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border-cream);">
                <a href="/users" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Create and Save Profile</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
