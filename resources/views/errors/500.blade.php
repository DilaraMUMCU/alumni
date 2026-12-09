@extends('layouts.app')

@section('title', ($statusCode ?? 500) . ' — Server Error | Istanbul University Alumni Portal')
@section('meta_description', 'An unexpected server error occurred while processing your request.')

@section('content')
@php
    $code = $statusCode ?? 500;
    $pageReason = $reason ?? 'An unexpected server-side error occurred while processing your request. Please verify your submitted information and try again.';
    $reqMethod = $method ?? strtoupper(request()->method());
    $reqPath = $path ?? '/' . ltrim(request()->path(), '/');
    $reqTime = $timestamp ?? now()->format('Y-m-d H:i:s');
@endphp

<div class="container" style="max-width: 720px; margin-top: 16px; margin-bottom: 48px;">
    <div class="card" style="padding: 44px 38px; text-align: center;">
        <div style="margin: 0 auto 18px auto; width: 68px; height: 68px; display: flex; align-items: center; justify-content: center;">
            <img src="/images/iu-logo.svg" alt="Istanbul University Logo" style="width: 68px; height: 68px; object-fit: contain;">
        </div>

        <span class="badge-pill badge-crimson" style="margin-bottom: 12px;">
            Server Error ({{ $code }})
        </span>

        <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--iu-navy); margin-bottom: 12px; line-height: 1.3;">
            Your Request Could Not Be Completed
        </h1>

        <p style="font-size: 15px; line-height: 1.7; color: var(--ink-charcoal); max-width: 560px; margin: 0 auto 24px auto;">
            {{ $pageReason }}
        </p>

        <!-- Error Detail Box -->
        <div style="background: var(--canvas-tint); border: 1px solid var(--border-cream); border-left: 4px solid var(--iu-crimson); border-radius: 14px; padding: 18px 22px; text-align: left; max-width: 540px; margin: 0 auto 28px auto; font-size: 13.5px;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(12, 23, 84, 0.08); gap: 12px; flex-wrap: wrap;">
                <span style="color: var(--ink-secondary); font-weight: 600;">Request:</span>
                <code style="font-size: 12.5px; color: var(--iu-navy);">{{ $reqMethod }} {{ $reqPath }}</code>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0 2px 0; gap: 12px; flex-wrap: wrap;">
                <span style="color: var(--ink-secondary); font-weight: 600;">Timestamp:</span>
                <span style="color: var(--ink-charcoal);">{{ $reqTime }}</span>
            </div>
        </div>

        <!-- Safe Navigation Actions -->
        <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap;">
            <a href="javascript:history.back()" class="btn btn-primary">Go Back</a>
            <a href="/" class="btn btn-secondary">Home</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="/admin" class="btn btn-secondary">Admin Panel</a>
                @else
                    <a href="/profile/dashboard" class="btn btn-secondary">My Dashboard</a>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
