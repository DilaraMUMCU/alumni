@extends('layouts.app')

@section('title', "{$job->title} — {$job->company} | Career Portal — Istanbul University Alumni Portal")
@section('meta_description', "Details and application form for {$job->title} posted by {$job->company}.")

@push('styles')
<style>
    .job-detail-layout {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 32px;
        align-items: flex-start;
    }

    @media (max-width: 992px) {
        .job-detail-layout {
            grid-template-columns: 1fr;
        }
    }

    .job-main-card {
        background: #FFFFFF;
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 36px;
        box-shadow: var(--shadow-card);
    }

    .job-spec-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin: 24px 0;
    }

    @media (max-width: 500px) {
        .job-spec-grid {
            grid-template-columns: 1fr;
        }
    }

    .job-spec-item {
        background: var(--canvas-tint);
        border: 1px solid var(--border-cream);
        border-radius: 12px;
        padding: 14px 18px;
    }

    .job-spec-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--ink-secondary);
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .job-spec-val {
        font-size: 14.5px;
        color: var(--iu-navy);
        font-weight: 600;
    }

    .applicant-item {
        background: var(--canvas-tint);
        border: 1px solid var(--border-cream);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.2s;
    }

    .applicant-item:hover {
        background: #FFFFFF;
        border-color: rgba(12, 23, 84, 0.15);
        box-shadow: var(--shadow-subtle);
    }
</style>
@endpush

@section('content')
<div class="container">

    <!-- Top Breadcrumb -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <a href="/job-postings" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Back to Job Postings</span>
        </a>

        @if (auth()->check() && auth()->user()->isAdmin())
            <div style="display: flex; gap: 8px;">
                <a href="/job-postings/{{ $job->id }}/edit" class="btn btn-secondary btn-sm">
                    Edit Posting
                </a>
                <form action="/job-postings/{{ $job->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this job posting?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete Posting
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Main Content Layout -->
    <div class="job-detail-layout">

        <!-- Left Column: Job Description & Specifications -->
        <div class="job-main-card">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 16px; flex-wrap: wrap;">
                <div>
                    <span class="badge-pill {{ $job->employment_type === 'internship' ? 'badge-amber' : ($job->employment_type === 'part-time' ? 'badge-sapphire' : 'badge-crimson') }}" style="margin-bottom: 8px;">
                        {{ $job->employment_type_label ?? ($job->employment_type === 'internship' ? 'Internship' : ($job->employment_type === 'part-time' ? 'Part-Time' : 'Full-Time')) }}
                    </span>
                    <h1 style="font-size: 28px; color: var(--iu-navy); margin-bottom: 4px;">
                        {{ $job->title }}
                    </h1>
                    <div style="font-size: 15px; color: var(--ink-charcoal); font-weight: 600;">
                        {{ $job->company }} • {{ $job->location }}
                    </div>
                </div>

                @if ($job->application_url)
                    <a href="{{ $job->application_url }}" target="_blank" rel="noopener" class="btn btn-sapphire">
                        <span>External Application Page ↗</span>
                    </a>
                @endif
            </div>

            <!-- Job Spec Matrix -->
            <div class="job-spec-grid">
                <div class="job-spec-item">
                    <div class="job-spec-label">Employment Type</div>
                    <div class="job-spec-val">
                        {{ $job->employment_type === 'internship' ? 'Internship' : ($job->employment_type === 'part-time' ? 'Part-Time' : 'Full-Time') }}
                    </div>
                </div>

                <div class="job-spec-item">
                    <div class="job-spec-label">Location</div>
                    <div class="job-spec-val">{{ $job->location }}</div>
                </div>

                <div class="job-spec-item">
                    <div class="job-spec-label">Application Deadline</div>
                    <div class="job-spec-val">
                        {{ $job->deadline ? \Carbon\Carbon::parse($job->deadline)->format('d.m.Y') : 'Not specified' }}
                    </div>
                </div>

                <div class="job-spec-item">
                    <div class="job-spec-label">Posted By</div>
                    <div class="job-spec-val">
                        {{ $job->user ? $job->user->name : 'Institutional / System' }}
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div style="margin-top: 28px;">
                <h3 style="font-family: var(--font-serif); font-size: 20px; color: var(--iu-navy); margin-bottom: 12px;">
                    Position Details & Qualifications
                </h3>
                <div style="font-size: 14.5px; color: var(--ink-charcoal); line-height: 1.7; white-space: pre-line;">
                    {{ $job->description }}
                </div>
            </div>

            <!-- Applicants List -->
            <div style="margin-top: 40px; padding-top: 28px; border-top: 1px solid var(--border-cream);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                    <h3 style="font-family: var(--font-serif); font-size: 20px; color: var(--iu-navy);">
                        Candidate Applications
                    </h3>
                    <span class="badge-pill badge-neutral">
                        {{ count($job->applications ?? []) }} Applications
                    </span>
                </div>

                @forelse ($job->applications as $app)
                    <div class="applicant-item">
                        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 8px;">
                            <div>
                                <div style="font-weight: 700; color: var(--iu-navy); font-size: 14.5px;">
                                    {{ $app->user ? $app->user->name : 'Candidate #' . $app->user_id }}
                                </div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">
                                    {{ $app->user ? $app->user->email : '' }} • Applied: {{ \Carbon\Carbon::parse($app->applied_at)->format('d.m.Y H:i') }}
                                </div>
                            </div>

                            @php
                                $statusBadges = [
                                    'pending'     => ['label' => 'Pending', 'class' => 'badge-amber'],
                                    'reviewing'   => ['label' => 'Reviewing', 'class' => 'badge-sapphire'],
                                    'shortlisted' => ['label' => 'Shortlisted', 'class' => 'badge-gold'],
                                    'accepted'    => ['label' => 'Accepted', 'class' => 'badge-success'],
                                    'rejected'    => ['label' => 'Rejected', 'class' => 'badge-danger'],
                                ];
                                $sb = $statusBadges[$app->status] ?? ['label' => $app->status, 'class' => 'badge-neutral'];
                            @endphp

                            <span class="badge-pill {{ $sb['class'] }}" style="font-size: 10px;">
                                {{ $sb['label'] }}
                            </span>
                        </div>

                        @if ($app->cover_letter)
                            <p style="font-size: 13px; color: var(--ink-charcoal); line-height: 1.5; margin: 8px 0; background: #FFFFFF; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--border-cream);">
                                "{{ $app->cover_letter }}"
                            </p>
                        @endif

                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 10px; font-size: 12px;">
                            @if ($app->resume_url)
                                <a href="{{ $app->resume_url }}" target="_blank" rel="noopener" style="color: var(--academic-sapphire); font-weight: 600;">
                                    Resume / CV Document ↗
                                </a>
                            @else
                                <span style="color: var(--ink-muted);">No CV attached</span>
                            @endif

                            @if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isAlumni()))
                                <!-- Quick Status Update Form -->
                                <form action="/applications/{{ $app->id }}/status" method="POST" style="display: flex; align-items: center; gap: 6px; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select" style="padding: 4px 8px; font-size: 11px; width: auto;" onchange="this.form.submit();">
                                        <option value="pending" {{ $app->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewing" {{ $app->status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                                        <option value="shortlisted" {{ $app->status === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                        <option value="accepted" {{ $app->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $app->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px; color: var(--ink-secondary); font-size: 13.5px;">
                        No candidate applications have been submitted for this posting yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Quick Application Form -->
        <aside class="card" style="padding: 28px; position: sticky; top: 100px;">
            <div class="card-header" style="margin-bottom: 16px;">
                <div>
                    <span class="badge-pill badge-crimson" style="font-size: 10.5px;">Apply Now</span>
                    <h3 class="card-title" style="font-size: 20px; margin-top: 4px;">Candidate Application Form</h3>
                </div>
            </div>

            @auth
                @if (auth()->user()->canApplyToJobs() || auth()->user()->isAdmin())
                    <form action="/applications" method="POST">
                        @csrf
                        <input type="hidden" name="job_posting_id" value="{{ $job->id }}">
                        <input type="hidden" name="redirect_to" value="/job-postings/{{ $job->id }}">

                        <div class="form-group">
                            <label class="form-label">Applicant Account</label>
                            <div style="padding: 10px 14px; background: var(--canvas-tint); border: 1px solid var(--border-cream); border-radius: 10px;">
                                <div style="font-weight: 700; color: var(--iu-navy); font-size: 13.5px;">{{ auth()->user()->name }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ auth()->user()->email }}</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="resume_url">Resume / Portfolio URL</label>
                            <input type="url" id="resume_url" name="resume_url" class="form-control" placeholder="https://drive.google.com/... or LinkedIn" value="{{ old('resume_url') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="cover_letter">Cover Letter / Motivation Note</label>
                            <textarea id="cover_letter" name="cover_letter" class="form-control" rows="4" placeholder="Briefly explain why you are a strong fit for this position and highlight your experience...">{{ old('cover_letter') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Submit Application</span>
                        </button>
                    </form>
                @elseif (auth()->user()->isUnverified())
                    <div style="padding: 16px; background: var(--canvas-tint); border: 1px solid var(--iu-gold-border); border-left: 4px solid var(--iu-gold); border-radius: 12px; font-size: 13px; line-height: 1.6; color: var(--ink-charcoal);">
                        <strong>Your Account Is Unverified:</strong> Account verification must be completed before you can apply to job and internship postings.
                    </div>
                    <a href="/profile/settings" class="btn btn-secondary" style="width: 100%; justify-content: center; margin-top: 14px;">Profile Settings</a>
                @else
                    <div style="padding: 16px; background: var(--canvas-tint); border: 1px solid var(--border-cream); border-radius: 12px; font-size: 13px; line-height: 1.6; color: var(--ink-charcoal);">
                        Job applications are not available for your current role (<strong>{{ \App\Models\User::formatRoleLabel(auth()->user()->role) }}</strong>). Applications are open only to verified <strong>Student</strong> and <strong>Alumni</strong> accounts.
                    </div>
                @endif
            @else
                <div style="padding: 16px; background: var(--canvas-tint); border: 1px solid var(--border-cream); border-radius: 12px; font-size: 13px; line-height: 1.6; color: var(--ink-charcoal); margin-bottom: 14px;">
                    Please sign in with your student or alumni account to apply for this position.
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="/login" class="btn btn-primary" style="width: 100%; justify-content: center;">Sign In to Apply</a>
                    <a href="/register" class="btn btn-secondary" style="width: 100%; justify-content: center;">Create New Account</a>
                </div>
            @endauth
        </aside>

    </div>

</div>
@endsection
