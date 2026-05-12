<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function create($slug)
    {
        $doctor = Doctor::where('slug', $slug)
            ->where('status', 1)
            ->with('hospital')
            ->firstOrFail();

        $specialtyNames = [];
        if ($doctor->specialty_ids) {
            $specialtyNames = Specialty::whereIn('id', $doctor->specialty_ids)->pluck('name')->toArray();
        }

        $availableSlots = $this->generateTimeSlots();

        return view('frontend.appointments.create', compact('doctor', 'specialtyNames', 'availableSlots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'nullable',
            'reason' => 'nullable|string',
        ]);

        $time = $request->appointment_time ?? '09:00:00';

        $appointment = Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => Auth::id() ?? null,
            'scheduled_at' => $request->appointment_date.' '.$time,
            'reason' => $request->reason,
            'status' => 'scheduled',
        ]);

        return redirect()->route('appointments.success', ['id' => $appointment->id]);
    }

    public function success($id)
    {
        $appointment = Appointment::with('doctor.hospital')->findOrFail($id);

        return view('frontend.appointments.success', compact('appointment'));
    }

    private function generateTimeSlots()
    {
        $slots = [];
        for ($hour = 9; $hour <= 17; $hour++) {
            $slots[] = sprintf('%02d:00', $hour);
            $slots[] = sprintf('%02d:30', $hour);
        }

        return $slots;
    }
}
