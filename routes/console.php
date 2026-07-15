<?php

use Illuminate\Support\Facades\Schedule;

// Daily bill/subscription reminders at 9:00 AM.
Schedule::command('app:send-bill-reminders')->dailyAt('09:00');

// Generate recurring transactions on the 1st of every month at 00:05.
Schedule::command('app:generate-recurring')->monthlyOn(1, '00:05');
