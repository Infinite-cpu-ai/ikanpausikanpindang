<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\ScheduleSlot;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'event' => config('event'),
            'slots' => ScheduleSlot::orderBy('id')->get(),
            'registrations' => Registration::latest()->get(),
        ]);
    }
}
