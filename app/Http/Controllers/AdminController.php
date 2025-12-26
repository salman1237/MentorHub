<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\Appointment;
use App\Models\PageContent;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $mentorsCount = Mentor::count();
        $appointmentsCount = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        
        return view('admin.dashboard', compact('mentorsCount', 'appointmentsCount', 'pendingAppointments'));
    }
}
