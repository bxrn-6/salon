<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Service;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('service')->latest()->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_contact' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $service = Service::findOrFail($request->service_id);

        Appointment::create([
            'service_id' => $request->service_id,
            'customer_name' => $request->customer_name,
            'customer_contact' => $request->customer_contact,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'price' => $service->price,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Booking created successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load('service', 'payment');
        return view('appointments.show', compact('appointment'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Booking deleted successfully.');
    }
}
