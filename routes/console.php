<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:ensure-admin', function () {
    $adminEmail = strtolower(trim((string) config('app.admin_email', '')));

    if ($adminEmail === '') {
        $this->line('[ensure-admin] ADMIN_EMAIL is not set; skipping.');
        return;
    }

    if (!Schema::hasTable('users')) {
        $this->warn('[ensure-admin] users table does not exist yet; skipping.');
        return;
    }

    $user = User::whereRaw('LOWER(email) = ?', [$adminEmail])->first();

    if (!$user) {
        $this->line("[ensure-admin] No user found for {$adminEmail} yet; will promote automatically upon registration.");
        return;
    }

    if ($user->role === User::ROLE_ADMIN) {
        $this->info("[ensure-admin] {$adminEmail} already has admin role.");
        return;
    }

    $user->role = User::ROLE_ADMIN;
    $user->save();

    $this->info("[ensure-admin] Promoted {$adminEmail} to admin role.");
})->purpose('Ensure the configured ADMIN_EMAIL user has the admin role');
