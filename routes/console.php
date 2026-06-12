<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\AuditLog;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('audit-logs:prune {--days=90}', function () {
    $days = max(1, (int) $this->option('days'));
    $deleted = AuditLog::where('created_at', '<', now()->subDays($days))->delete();

    $this->info("Pruned {$deleted} audit log record(s) older than {$days} days.");
})->purpose('Prune old administrative audit logs');

Schedule::command('audit-logs:prune --days=90')->dailyAt('02:15');
