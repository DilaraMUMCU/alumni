@extends('layouts.app')

@section('title', 'Personal Activity Dashboard — Istanbul University Alumni Portal')
@section('meta_description', 'Your career applications, published job postings, and event registrations.')

@section('content')
<div class="container" style="max-width: 1080px;">

    <!-- Top Personal Header -->
    <div class="card" style="padding: 30px 34px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 18px;">
        <div>
            <span class="badge-pill {{ \App\Models\User::formatRoleBadgeClass($user->role) }}" style="margin-bottom: 8px;">
                {{ \App\Models\User::formatRoleLabel($user->role) }}
            </span>
            <h1 style="font-size: 28px; color: var(--iu-navy); margin: 0 0 6px 0;">
                Welcome, {{ $user->name }}
            </h1>
            <p style="font-size: 13.5px; color: var(--ink-secondary); margin: 0;">
                {{ $user->department }} {{ $user->current_company ? "• {$user->current_company}" : '' }}
            </p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="/profile/settings" class="btn btn-primary btn-sm">Profile Settings</a>
            <a href="/users/{{ $user->id }}" class="btn btn-secondary btn-sm">My Public Profile</a>
            @if ($user->isAdmin())
                <a href="/admin" class="btn btn-gold btn-sm">Admin Panel</a>
            @endif
        </div>
    </div>

    <!-- User Summary Stats -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 26px;">
        <div class="card" style="padding: 20px 24px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--ink-secondary);">My Applications</div>
            <div style="font-family: var(--font-serif); font-size: 30px; font-weight: 700; color: var(--iu-navy); margin-top: 6px;">
                {{ $user->applications->count() }}
            </div>
        </div>
        <div class="card" style="padding: 20px 24px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--ink-secondary);">Published Postings</div>
            <div style="font-family: var(--font-serif); font-size: 30px; font-weight: 700; color: var(--iu-navy); margin-top: 6px;">
                {{ $user->jobPostings->count() }}
            </div>
        </div>
        <div class="card" style="padding: 20px 24px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--ink-secondary);">Event Registrations</div>
            <div style="font-family: var(--font-serif); font-size: 30px; font-weight: 700; color: var(--iu-navy); margin-top: 6px;">
                {{ $user->events->count() }}
            </div>
        </div>
    </div>

    @if ($user->isUnverified())
        <div class="card" style="padding: 26px 30px; border-left: 4px solid var(--iu-gold); background: var(--canvas-tint); margin-bottom: 24px;">
            <h2 style="font-size: 18px; color: var(--iu-navy); margin-bottom: 6px;">Verification Pending</h2>
            <p style="font-size: 13.5px; color: var(--ink-charcoal); margin: 0 0 14px 0;">
                Your account is currently in <strong>Unverified (unverified)</strong> status. Until verification is complete, you can update your profile details and browse job postings and announcements.
            </p>
            <a href="/profile/settings" class="btn btn-primary btn-sm">Complete My Profile</a>
        </div>
    @endif

    <!-- My Job Applications (Students / Alumni / All with applications) -->
    @if ($user->canApplyToJobs() || $user->applications->isNotEmpty())
        <div class="card" style="padding: 28px 30px; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border-cream);">
                <h2 style="font-size: 20px; color: var(--iu-navy); margin: 0;">My Job &amp; Internship Applications</h2>
                @if ($user->canApplyToJobs())
                    <a href="/applications/create" class="btn btn-primary btn-sm">Submit New Application</a>
                @endif
            </div>

            @forelse ($user->applications as $app)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid var(--border-cream); flex-wrap: wrap; gap: 10px;">
                    <div>
                        <div style="font-weight: 700; color: var(--iu-navy);">{{ $app->jobPosting->title ?? 'Posting' }}</div>
                        <div style="font-size: 12.5px; color: var(--ink-secondary);">{{ $app->jobPosting->company ?? '' }}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span class="badge-pill badge-neutral">{{ ucfirst($app->status) }}</span>
                        <a href="/applications/{{ $app->id }}" class="btn btn-secondary btn-sm">Details</a>
                    </div>
                </div>
            @empty
                <p style="font-size: 13.5px; color: var(--ink-secondary); margin: 0;">You have not submitted any job or internship applications yet.</p>
            @endforelse
        </div>
    @endif

    <!-- My Published Job Postings (Alumni / Admin) -->
    @if ($user->canPublishJobs() || $user->jobPostings->isNotEmpty())
        <div class="card" style="padding: 28px 30px; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border-cream);">
                <h2 style="font-size: 20px; color: var(--iu-navy); margin: 0;">My Published Career Postings</h2>
                <a href="/job-postings/create" class="btn btn-primary btn-sm">Publish New Posting</a>
            </div>

            @forelse ($user->jobPostings as $job)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid var(--border-cream); flex-wrap: wrap; gap: 10px;">
                    <div>
                        <div style="font-weight: 700; color: var(--iu-navy);">{{ $job->title }}</div>
                        <div style="font-size: 12.5px; color: var(--ink-secondary);">{{ $job->company }} • {{ $job->city ?? 'Not Specified' }}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span class="badge-pill badge-crimson">{{ $job->applications->count() }} Applications</span>
                        @if ($user->isAdmin())
                            <a href="/job-postings/{{ $job->id }}/edit" class="btn btn-secondary btn-sm">Edit</a>
                        @else
                            <a href="/job-postings/{{ $job->id }}" class="btn btn-secondary btn-sm">View</a>
                        @endif
                    </div>
                </div>
            @empty
                <p style="font-size: 13.5px; color: var(--ink-secondary); margin: 0;">You have not published any job postings yet.</p>
            @endforelse
        </div>
    @endif

</div>
@endsection
