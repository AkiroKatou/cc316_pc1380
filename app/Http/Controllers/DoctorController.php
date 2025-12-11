<?php
namespace App\Http\Controllers;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    public function create() { return view('doctors.create'); }
    public function store(Request $request)
    {
        Doctor::create($request->validate([
            'name' => 'required', 'specialty' => 'required',
            'phone' => 'required', 'schedule' => 'required'
        ]));
        return redirect()->route('doctors.index');
    }

    public function edit(Doctor $doctor) { return view('doctors.edit', compact('doctor')); }
    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($request->validate([
            'name' => 'required', 'specialty' => 'required',
            'phone' => 'required', 'schedule' => 'required'
        ]));
        return redirect()->route('doctors.index');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return back();
    }
}