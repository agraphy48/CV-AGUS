<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the Closure based console
| commands. Each closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

// Auto-sync Google Scholar publications every 6 hours
Schedule::command('scholar:sync')->everySixHours()->withoutOverlapping();

// AI Generator: checks DB-configured "Jadwal Pembuatan Otomatis" / "Jadwal Publish Otomatis" times
// every minute and acts on whichever slot(s) match "now". Requires `php artisan schedule:run` to be
// invoked every minute by the server crontab - see report for the exact cron entry.
Schedule::command('ai:schedule:run')->everyMinute()->withoutOverlapping();