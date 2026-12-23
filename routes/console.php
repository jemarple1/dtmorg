<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:send')->everyFifteenMinutes()->withoutOverlapping(10)->onOneServer();
Schedule::command('posts:publish-scheduled')->everyFiveMinutes()->withoutOverlapping(10)->onOneServer();
Schedule::command('prayer-requests:distribute')->hourly()->withoutOverlapping(20)->onOneServer();
Schedule::command('prayer-requests:send-daily-reports')->dailyAt('07:00')->withoutOverlapping(30)->onOneServer();
