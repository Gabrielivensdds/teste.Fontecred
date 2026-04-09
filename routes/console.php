<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('users:clean-expired')->daily();
