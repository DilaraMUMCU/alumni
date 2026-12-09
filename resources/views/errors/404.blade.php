@extends('layouts.app')

@section('title', '404 — Page Not Found | Istanbul University Alumni Portal')
@section('meta_description', 'The requested resource or page could not be found. Guardian 404 protection shield.')

@push('styles')
<style>
    .guardian-container {
        max-width: 760px;
        margin: 20px auto 40px auto;
        text-align: center;
    }

    .guardian-card {
        background: #FFFFFF;
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 44px 36px;
        box-shadow: var(--shadow-card);
    }

    .guardian-emblem-badge {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--iu-crimson) 0%, var(--iu-crimson-hover) 100%);
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px auto;
        border: 3px solid var(--iu-gold);
        box-shadow: 0 8px 24px rgba(138, 21, 56, 0.25);
    }

    .guardian-code {
        font-family: var(--font-serif);
        font-size: 64px;
        font-weight: 700;
        color: var(--iu-crimson);
        line-height: 1;
        letter-spacing: -2px;
        margin-bottom: 6px;
    }

    .diagnostic-panel {
        background: var(--canvas-tint);
        border: 1px solid var(--border-cream);
        border-radius: 14px;
        padding: 20px;
        text-align: left;
        margin: 24px 0;
        font-family: var(--font-mono);
        font-size: 13px;
    }

    .diagnostic-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid rgba(12, 23, 84, 0.06);
    }

    .diagnostic-row:last-child {
        border-bottom: none;
    }

    .diagnostic-label {
        color: var(--ink-secondary);
        font-weight: 600;
    }

    .diagnostic-val {
        color: var(--iu-navy);
        font-weight: 600;
        word-break: break-all;
    }

    /* Countdown bar */
    .countdown-bar-container {
        background: rgba(12, 23, 84, 0.08);
        height: 6px;
        border-radius: var(--radius-pill);
        overflow: hidden;
        margin: 20px 0;
    }

    .countdown-bar-fill {
        background: linear-gradient(90deg, var(--iu-crimson), var(--iu-gold));
        height: 100%;
        width: 100%;
        transition: width 1s linear;
    }
</style>
@endpush

@section('content')
<div class="container guardian-container">

    <div class="guardian-card">
        <!-- University Logo -->
        <div style="margin: 0 auto 20px auto; width: 72px; height: 72px; display: flex; align-items: center; justify-content: center;">
            <img src="/images/iu-logo.svg" alt="Istanbul University Logo" style="width: 72px; height: 72px; object-fit: contain;">
        </div>

        <div class="guardian-code">404</div>

        <h1 style="font-size: 28px; color: var(--iu-navy); margin-bottom: 8px;">
            Requested Resource <em>Not Found</em>
        </h1>

        <p style="color: var(--ink-secondary); max-width: 580px; margin: 0 auto 16px auto; font-size: 14.5px;">
            The web page or resource you requested does not exist on the server. The Guardian shield has been activated for security and route integrity.
        </p>

        <!-- Redirect Countdown Progress Bar -->
        <div style="max-width: 480px; margin: 0 auto;">
            <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; color: var(--ink-secondary); font-weight: 600;">
                <span>Automatic Redirect to Home:</span>
                <span id="countdownText" style="color: var(--iu-crimson); font-weight: 700;">5 seconds</span>
            </div>
            <div class="countdown-bar-container">
                <div class="countdown-bar-fill" id="countdownFill"></div>
            </div>
            <div style="display: flex; justify-content: center; gap: 8px; margin-bottom: 20px;">
                <button type="button" id="pauseBtn" class="btn btn-secondary btn-sm" style="font-size: 11.5px; padding: 4px 12px;">
                    Pause Countdown
                </button>
            </div>
        </div>

        <!-- Diagnostic Inspector Panel -->
        <div class="diagnostic-panel">
            <div class="diagnostic-row">
                <span class="diagnostic-label">Requested Path:</span>
                <span class="diagnostic-val" style="color: var(--iu-crimson);">{{ $path ?? request()->getRequestUri() }}</span>
            </div>
            <div class="diagnostic-row">
                <span class="diagnostic-label">HTTP Method:</span>
                <span class="diagnostic-val">{{ $method ?? request()->method() }}</span>
            </div>
            <div class="diagnostic-row">
                <span class="diagnostic-label">Error Timestamp:</span>
                <span class="diagnostic-val">{{ $timestamp ?? date('Y-m-d H:i:s') }}</span>
            </div>
            <div class="diagnostic-row">
                <span class="diagnostic-label">System Notice:</span>
                <span class="diagnostic-val" style="font-family: var(--font-sans); font-size: 12px;">{{ $reason ?? 'Resource not found on the server.' }}</span>
            </div>
        </div>

        <!-- Safe Navigation Pills -->
        <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap; margin-top: 24px;">
            <a href="/" class="btn btn-primary btn-lg">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Return to Home Now</span>
            </a>
            <a href="/users" class="btn btn-secondary">
                Alumni Directory
            </a>
            <a href="/job-postings" class="btn btn-secondary">
                Career Postings
            </a>
            <a href="/announcements" class="btn btn-secondary">
                Announcements
            </a>
        </div>
    </div>

</div>

@push('scripts')
<script>
    let timeLeft = 5;
    let isPaused = false;
    const countdownText = document.getElementById('countdownText');
    const countdownFill = document.getElementById('countdownFill');
    const pauseBtn = document.getElementById('pauseBtn');

    const timer = setInterval(() => {
        if (!isPaused) {
            timeLeft--;
            if (countdownText) countdownText.textContent = `${timeLeft} seconds`;
            if (countdownFill) countdownFill.style.width = `${(timeLeft / 5) * 100}%`;

            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = '/';
            }
        }
    }, 1000);

    if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            if (isPaused) {
                pauseBtn.textContent = 'Resume';
                pauseBtn.classList.add('btn-primary');
                pauseBtn.classList.remove('btn-secondary');
            } else {
                pauseBtn.textContent = 'Pause Countdown';
                pauseBtn.classList.remove('btn-primary');
                pauseBtn.classList.add('btn-secondary');
            }
        });
    }
</script>
@endpush
@endsection
