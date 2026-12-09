@extends('layouts.app')

@section('title', 'Administration Panel — Istanbul University Alumni Portal')
@section('meta_description', 'Central administration and data management panel for the Istanbul University Alumni Portal.')

@push('styles')
<style>
    .admin-hero {
        background: var(--iu-navy);
        color: #FFFFFF;
        border-radius: var(--radius-hero);
        padding: 32px 36px;
        margin-bottom: 28px;
        border: 1px solid rgba(212, 175, 55, 0.3);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .admin-hero h1 {
        font-family: var(--font-serif);
        font-size: 28px;
        color: #FFFFFF;
        margin: 6px 0 6px 0;
    }

    .admin-hero p {
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
    }

    .admin-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    @media (max-width: 992px) {
        .admin-kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 540px) {
        .admin-kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .admin-kpi-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-card);
        padding: 20px 22px;
        box-shadow: var(--shadow-subtle);
    }

    .admin-kpi-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--ink-secondary);
        margin-bottom: 8px;
    }

    .admin-kpi-value {
        font-family: var(--font-serif);
        font-size: 32px;
        font-weight: 700;
        color: var(--iu-navy);
        line-height: 1.1;
    }

    .admin-kpi-sub {
        font-size: 12px;
        color: var(--ink-secondary);
        margin-top: 6px;
    }

    .admin-section-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 28px 30px;
        margin-bottom: 28px;
        box-shadow: var(--shadow-card);
    }

    .admin-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding-bottom: 18px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-cream);
    }

    .admin-section-title {
        font-family: var(--font-serif);
        font-size: 21px;
        color: var(--iu-navy);
        margin: 0;
    }

    .admin-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .admin-table th {
        text-align: left;
        padding: 11px 12px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--ink-secondary);
        border-bottom: 2px solid var(--border-cream);
        white-space: nowrap;
    }

    .admin-table td {
        padding: 13px 12px;
        border-bottom: 1px solid var(--border-cream);
        vertical-align: middle;
        color: var(--ink-charcoal);
    }

    .admin-table tr:last-child td {
        border-bottom: none;
    }

    .admin-table tr:hover td {
        background: var(--surface-card-subtle);
    }

    .inline-action-form {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }

    .inline-select {
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid var(--border-cream);
        background: #FFFFFF;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--iu-navy);
        cursor: pointer;
    }

    .admin-filter-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .badge-navy {
        background: rgba(11, 27, 61, 0.1);
        color: var(--iu-navy);
        border: 1px solid rgba(11, 27, 61, 0.22);
    }
</style>
@endpush

@section('content')
<div class="container">

    <!-- Admin Header Banner -->
    <section class="admin-hero">
        <div>
            <span class="badge-pill badge-gold" style="background: rgba(212, 175, 55, 0.18); color: var(--iu-gold); border-color: rgba(212, 175, 55, 0.45);">
                Administrator Access Active • RBAC Protected
            </span>
            <h1>Istanbul University Administration Panel</h1>
            <p>
                Active Administrator: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}) —
                Manage user roles, job postings, candidate applications, and announcements directly from here.
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="/users/create" class="btn btn-gold btn-sm">Add New User</a>
            <a href="/job-postings/create" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.25);">New Posting</a>
            <a href="/announcements/create" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.25);">New Announcement</a>
        </div>
    </section>

    <!-- Live System KPIs -->
    <section class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <div class="admin-kpi-label">Total Users</div>
            <div class="admin-kpi-value">{{ $stats['total_users'] }}</div>
            <div class="admin-kpi-sub">
                {{ $stats['students_count'] }} Students • {{ $stats['alumni_count'] }} Alumni • {{ $stats['academics_count'] }} Academics • {{ $stats['admins_count'] }} Admins
            </div>
        </div>

        <div class="admin-kpi-card" style="border-left: 4px solid var(--iu-gold);">
            <div class="admin-kpi-label">Pending Verification (Unverified)</div>
            <div class="admin-kpi-value" style="color: var(--iu-crimson);">{{ $stats['unverified_users'] }}</div>
            <div class="admin-kpi-sub">Newly registered accounts awaiting role assignment</div>
        </div>

        <div class="admin-kpi-card">
            <div class="admin-kpi-label">Career Postings & Applications</div>
            <div class="admin-kpi-value">{{ $stats['jobs_count'] }} / {{ $stats['applications_count'] }}</div>
            <div class="admin-kpi-sub">Active job postings and total candidate applications</div>
        </div>

        <div class="admin-kpi-card">
            <div class="admin-kpi-label">Institutional Announcements</div>
            <div class="admin-kpi-value">{{ $stats['announcements_count'] }}</div>
            <div class="admin-kpi-sub">All published and archived announcements</div>
        </div>
    </section>

    <!-- 1. User & Role Management Section -->
    <section class="admin-section-card" id="users-section">
        <div class="admin-section-header">
            <div>
                <h2 class="admin-section-title">User & Role Management</h2>
                <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                    Approve unverified accounts and assign roles, or update existing user roles directly.
                </p>
            </div>
            <span class="badge-pill badge-neutral">{{ $users->count() }} Records Listed</span>
        </div>

        <div class="admin-filter-row">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="/admin" class="filter-pill {{ empty($roleFilter) ? 'active' : '' }}">All</a>
                <a href="/admin?role=unverified" class="filter-pill {{ $roleFilter === 'unverified' ? 'active' : '' }}">Unverified ({{ $stats['unverified_users'] }})</a>
                <a href="/admin?role=student" class="filter-pill {{ $roleFilter === 'student' ? 'active' : '' }}">Student</a>
                <a href="/admin?role=alumni" class="filter-pill {{ $roleFilter === 'alumni' ? 'active' : '' }}">Alumni</a>
                <a href="/admin?role=academics" class="filter-pill {{ $roleFilter === 'academics' ? 'active' : '' }}">Academics</a>
                <a href="/admin?role=admin" class="filter-pill {{ $roleFilter === 'admin' ? 'active' : '' }}">Administrator</a>
            </div>

            <form action="/admin" method="GET" style="display: flex; gap: 8px; align-items: center;">
                @if ($roleFilter)
                    <input type="hidden" name="role" value="{{ $roleFilter }}">
                @endif
                <input type="text" name="search" class="form-control" style="padding: 7px 12px; font-size: 13px; width: 230px;" placeholder="Search by name, email, or department..." value="{{ $search }}">
                <button type="submit" class="btn btn-sapphire btn-sm">Search</button>
            </form>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Faculty / Department</th>
                        <th>Current Role</th>
                        <th>Change Role / Verify</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td style="font-family: var(--font-mono); font-size: 12px; color: var(--ink-secondary);">#{{ $u->id }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--iu-navy);">{{ $u->name }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ $u->email }}</div>
                            </td>
                            <td>
                                <div>{{ $u->department ?: 'Not specified' }}</div>
                                @if ($u->graduation_year)
                                    <div style="font-size: 11.5px; color: var(--ink-secondary);">Graduation: {{ $u->graduation_year }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge-pill {{ \App\Models\User::formatRoleBadgeClass($u->role) }}" style="font-size: 11px;">
                                    {{ \App\Models\User::formatRoleLabel($u->role) }}
                                </span>
                            </td>
                            <td>
                                <form action="/admin/users/{{ $u->id }}/role" method="POST" class="inline-action-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="inline-select" aria-label="User Role">
                                        <option value="unverified" {{ $u->role === 'unverified' ? 'selected' : '' }}>Unverified</option>
                                        <option value="student" {{ $u->role === 'student' ? 'selected' : '' }}>Student</option>
                                        <option value="alumni" {{ $u->role === 'alumni' ? 'selected' : '' }}>Alumni</option>
                                        <option value="academics" {{ in_array($u->role, ['academics', 'academician'], true) ? 'selected' : '' }}>Academics</option>
                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Administrator</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm" style="padding: 6px 12px; font-size: 12px;">Update</button>
                                </form>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="/users/{{ $u->id }}/edit" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                @if ((int) $u->id !== (int) auth()->id())
                                    <form action="/admin/users/{{ $u->id }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 28px; color: var(--ink-secondary);">
                                No users found matching the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 2. Candidate Applications Manipulation -->
    <section class="admin-section-card" id="applications-section">
        <div class="admin-section-header">
            <div>
                <h2 class="admin-section-title">Candidate Application Management</h2>
                <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                    Update the review status of all career applications directly from here.
                </p>
            </div>
            <span class="badge-pill badge-neutral">{{ $applications->count() }} Applications</span>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Candidate</th>
                        <th>Posting & Organization</th>
                        <th>Update Status</th>
                        <th style="text-align: right;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $app)
                        <tr>
                            <td style="font-family: var(--font-mono); font-size: 12px;">#{{ $app->id }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--iu-navy);">{{ $app->user->name ?? 'Unknown' }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ $app->user->email ?? '' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ $app->jobPosting->title ?? 'Posting Removed' }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ $app->jobPosting->company ?? '' }}</div>
                            </td>
                            <td>
                                <form action="/admin/applications/{{ $app->id }}/status" method="POST" class="inline-action-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="inline-select">
                                        <option value="pending" {{ $app->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewing" {{ $app->status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                                        <option value="shortlisted" {{ $app->status === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                        <option value="accepted" {{ $app->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $app->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <button type="submit" class="btn btn-sapphire btn-sm" style="padding: 6px 12px; font-size: 12px;">Save</button>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <a href="/applications/{{ $app->id }}" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px;">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 24px; color: var(--ink-secondary);">No applications on record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3. Announcements Manipulation -->
    <section class="admin-section-card" id="announcements-section">
        <div class="admin-section-header">
            <div>
                <h2 class="admin-section-title">Announcement Management</h2>
                <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                    Pin announcements to the top, archive them, or remove them permanently.
                </p>
            </div>
            <a href="/announcements/create" class="btn btn-primary btn-sm">Publish New Announcement</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title & Category</th>
                        <th>Status</th>
                        <th style="text-align: right;">Quick Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $ann)
                        <tr>
                            <td style="font-family: var(--font-mono); font-size: 12px;">#{{ $ann->id }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--iu-navy);">{{ $ann->title }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ $ann->category }} • {{ $ann->author }}</div>
                            </td>
                            <td>
                                @if ($ann->pinned)
                                    <span class="badge-pill badge-gold" style="font-size: 11px;">Pinned</span>
                                @endif
                                <span class="badge-pill {{ $ann->is_active ? 'badge-crimson' : 'badge-neutral' }}" style="font-size: 11px;">
                                    {{ $ann->is_active ? 'Published' : 'Archived' }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/announcements/{{ $ann->id }}/toggle" method="POST" style="display: inline; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="field" value="pinned">
                                    <button type="submit" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px;">
                                        {{ $ann->pinned ? 'Unpin' : 'Pin' }}
                                    </button>
                                </form>
                                <form action="/admin/announcements/{{ $ann->id }}/toggle" method="POST" style="display: inline; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="field" value="is_active">
                                    <button type="submit" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px;">
                                        {{ $ann->is_active ? 'Archive' : 'Publish' }}
                                    </button>
                                </form>
                                <form action="/admin/announcements/{{ $ann->id }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 24px; color: var(--ink-secondary);">No announcements on record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. Job Postings Manipulation -->
    <section class="admin-section-card" id="jobs-section">
        <div class="admin-section-header">
            <div>
                <h2 class="admin-section-title">Job & Internship Posting Management</h2>
                <p style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;">
                    Review, edit, or remove published career postings.
                </p>
            </div>
            <a href="/job-postings/create" class="btn btn-primary btn-sm">Add New Posting</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Position & Organization</th>
                        <th>Posted By</th>
                        <th>Applications</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobPostings as $job)
                        <tr>
                            <td style="font-family: var(--font-mono); font-size: 12px;">#{{ $job->id }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--iu-navy);">{{ $job->title }}</div>
                                <div style="font-size: 12px; color: var(--ink-secondary);">{{ $job->company }} • {{ $job->city ?? 'Not specified' }}</div>
                            </td>
                            <td style="font-size: 12.5px;">{{ $job->user->name ?? 'System' }}</td>
                            <td><span class="badge-pill badge-neutral">{{ $job->applications->count() }} Candidates</span></td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="/job-postings/{{ $job->id }}/edit" class="btn btn-secondary btn-sm" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                <form action="/admin/job-postings/{{ $job->id }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this job posting?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px; font-size: 12px;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 24px; color: var(--ink-secondary);">No job postings on record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
