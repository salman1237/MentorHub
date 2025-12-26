<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Mail\AppointmentConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $appointment = Appointment::create($validated);

        // Send confirmation email
        try {
            Mail::to($appointment->email)->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send appointment confirmation email: ' . $e->getMessage());
        }

        return redirect('/')->with('success', 'Your appointment request has been submitted successfully! Check your email for confirmation.');
    }
}
