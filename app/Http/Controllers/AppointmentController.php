<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('user_id', Auth::id())->with('doctor')->latest()->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $doctors = Doctor::all();
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'reason' => 'required'
        ]);

        Appointment::create($request->all() + ['user_id' => Auth::id()]);
        return redirect()->route('appointments.index')->with('success', 'Appointment booked!');
    }

    public function edit(Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) abort(403);
        $doctors = Doctor::all();
        return view('appointments.edit', compact('appointment', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) abort(403);
        $appointment->update($request->all());
        return redirect()->route('appointments.index')->with('success', 'Updated!');
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) abort(403);
        $appointment->delete();
        return back()->with('success', 'Appointment cancelled');
    }
}