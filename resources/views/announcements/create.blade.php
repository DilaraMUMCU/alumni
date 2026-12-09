@extends('layouts.app')

@section('title', 'Publish New Announcement — Istanbul University Alumni Portal')
@section('meta_description', 'Create a new institutional announcement on the Istanbul University Alumni Portal.')

@section('content')
<div class="container" style="max-width: 760px;">

    <!-- Top Breadcrumb -->
    <div style="margin-bottom: 24px;">
        <a href="/announcements" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Back to Announcements</span>
        </a>
    </div>

    <!-- Create Card -->
    <div class="card" style="padding: 36px;">
        <div class="card-header" style="border-bottom: 1px solid var(--border-cream); padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <span class="badge-pill badge-gold" style="margin-bottom: 6px;">Communications & Publishing</span>
                <h1 class="card-title" style="font-size: 26px;">Create New Announcement</h1>
                <p class="card-subtitle">Publish a university, graduation, career, or academic event announcement.</p>
            </div>
        </div>

        <form action="/announcements" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="title">Announcement Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" class="form-control" placeholder="e.g., 2026 Spring Career and Graduation Summit" required value="{{ old('title') }}">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="category">Category <span class="required">*</span></label>
                    <select id="category" name="category" class="form-select" required>
                        <option value="event" {{ old('category') === 'event' ? 'selected' : '' }}>Event</option>
                        <option value="career" {{ old('category') === 'career' ? 'selected' : '' }}>Career</option>
                        <option value="mentorship" {{ old('category') === 'mentorship' ? 'selected' : '' }}>Mentorship</option>
                        <option value="academic" {{ old('category') === 'academic' ? 'selected' : '' }}>Academic</option>
                        <option value="general" {{ old('category', 'general') === 'general' ? 'selected' : '' }}>General</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="priority">Priority Level</label>
                    <select id="priority" name="priority" class="form-select">
                        <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="important" {{ old('priority') === 'important' ? 'selected' : '' }}>High / Important</option>
                        <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="author">Publishing Unit / Faculty <span class="required">*</span></label>
                    <input type="text" id="author" name="author" class="form-control" placeholder="e.g., Rectorate Press Office" required value="{{ old('author', 'Istanbul University Rectorate') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="target_audience">Target Audience</label>
                    <select id="target_audience" name="target_audience" class="form-select">
                        <option value="all" {{ old('target_audience', 'all') === 'all' ? 'selected' : '' }}>All (Alumni & Students)</option>
                        <option value="alumni" {{ old('target_audience') === 'alumni' ? 'selected' : '' }}>Alumni Only</option>
                        <option value="students" {{ old('target_audience') === 'students' ? 'selected' : '' }}>Students Only</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="content">Full Announcement Text <span class="required">*</span></label>
                <textarea id="content" name="content" class="form-control" rows="7" placeholder="Announcement text, event date, registration requirements, and other details..." required>{{ old('content') }}</textarea>
            </div>

            <div style="display: flex; gap: 24px; margin-bottom: 24px; padding: 14px 18px; background: var(--canvas-tint); border-radius: 12px; border: 1px solid var(--border-cream);">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="pinned" value="1" {{ old('pinned') ? 'checked' : '' }}>
                    <span>Pin to Top on Home and Listings</span>
                </label>

                <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Published (Active)</span>
                </label>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid var(--border-cream);">
                <a href="/announcements" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Publish Announcement</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
