@extends('layouts.app')

@php
    $app = $application;
    $statusBadges = [
        'pending'     => ['label' => 'Pending', 'class' => 'badge-amber'],
        'reviewing'   => ['label' => 'Reviewing', 'class' => 'badge-sapphire'],
        'shortlisted' => ['label' => 'Shortlisted', 'class' => 'badge-gold'],
        'accepted'    => ['label' => 'Accepted', 'class' => 'badge-success'],
        'rejected'    => ['label' => 'Rejected', 'class' => 'badge-danger'],
    ];
    $sb = $statusBadges[$app->status] ?? ['label' => $app->status, 'class' => 'badge-neutral'];
@endphp

@section('title', "Application Details #{$app->id} — Career Portal — Istanbul University Alumni Portal")
@section('meta_description', "Candidate application details and review status.")

@section('content')
<div class="container" style="max-width: 780px;">

    <!-- Top Breadcrumb -->
    <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
        <a href="/applications" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Back to Applications</span>
        </a>

        <form action="/applications/{{ $app->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this application record?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                Delete Application
            </button>
        </form>
    </div>

    <!-- Application Detail Card -->
    <div class="card" style="padding: 36px;">
        <div class="card-header" style="border-bottom: 1px solid var(--border-cream); padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span class="badge-pill {{ $sb['class'] }}">{{ $sb['label'] }}</span>
                    <span class="badge-pill badge-neutral">Application #{{ $app->id }}</span>
                </div>
                <h1 class="card-title" style="font-size: 26px;">
                    {{ $app->jobPosting ? $app->jobPosting->title : 'Posting #' . $app->job_posting_id }}
                </h1>
                <p class="card-subtitle">
                    Candidate application for the position at {{ $app->jobPosting ? $app->jobPosting->company : '' }}.
                </p>
            </div>

            <!-- Quick Status Change Form -->
            <form action="/applications/{{ $app->id }}/status" method="POST" style="display: flex; align-items: center; gap: 8px; margin: 0;">
                @csrf
                @method('PATCH')
                <label style="font-size: 12px; font-weight: 700; color: var(--ink-secondary);">Status:</label>
                <select name="status" class="form-select" style="padding: 6px 12px; font-size: 13px; width: auto;" onchange="this.form.submit();">
                    <option value="pending" {{ $app->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="reviewing" {{ $app->status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                    <option value="shortlisted" {{ $app->status === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                    <option value="accepted" {{ $app->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ $app->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
        </div>

        <!-- Candidate Profile Matrix -->
        <div style="background: var(--canvas-tint); border: 1px solid var(--border-cream); border-radius: 14px; padding: 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--iu-navy); color: #FFFFFF; font-family: var(--font-serif); font-size: 20px; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                    {{ mb_substr($app->user ? $app->user->name : 'A', 0, 1) }}
                </div>
                <div>
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--iu-navy); margin: 0;">
                        {{ $app->user ? $app->user->name : 'Candidate #' . $app->user_id }}
                    </h3>
                    <div style="font-size: 13px; color: var(--ink-secondary);">
                        {{ $app->user ? $app->user->email : '' }} {{ $app->user && $app->user->department ? "• {$app->user->department}" : '' }}
                    </div>
                </div>
            </div>

            @if ($app->user)
                <a href="/users/{{ $app->user->id }}" class="btn btn-secondary btn-sm">
                    View Candidate Profile ↗
                </a>
            @endif
        </div>

        <!-- Cover Letter -->
        @if ($app->cover_letter)
            <div style="margin-bottom: 24px;">
                <h4 style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: var(--iu-navy); letter-spacing: 0.5px; margin-bottom: 8px;">
                    Cover Letter / Motivation Statement
                </h4>
                <div style="background: #FFFFFF; border: 1px solid var(--border-cream); border-radius: 12px; padding: 18px; font-size: 14px; line-height: 1.6; color: var(--ink-charcoal); white-space: pre-line;">
                    {{ $app->cover_letter }}
                </div>
            </div>
        @endif

        <!-- CV / Resume Link -->
        <div style="margin-bottom: 24px;">
            <h4 style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: var(--iu-navy); letter-spacing: 0.5px; margin-bottom: 8px;">
                Resume / CV Document
            </h4>
            @if ($app->resume_url)
                <a href="{{ $app->resume_url }}" target="_blank" rel="noopener" class="btn btn-sapphire btn-sm">
                    View Attached Resume ↗
                </a>
            @else
                <span style="font-size: 13.5px; color: var(--ink-secondary);">No external resume link was attached to this application.</span>
            @endif
        </div>

        <div style="padding-top: 20px; border-top: 1px solid var(--border-cream); font-size: 12px; color: var(--ink-muted); display: flex; justify-content: space-between; align-items: center;">
            <span>Application Date: {{ \Carbon\Carbon::parse($app->applied_at)->format('d.m.Y H:i:s') }}</span>
            <a href="/job-postings/{{ $app->job_posting_id }}" class="btn btn-secondary btn-sm">View Related Posting</a>
        </div>
    </div>

</div>
@endsection
