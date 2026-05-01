<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Appointment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('appointment.service')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function create(Appointment $appointment)
    {
        return view('payments.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $request->amount,
            'status' => 'paid',
            'payment_date' => now(),
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully.');
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => $request->status,
            'payment_date' => $request->status === 'paid' ? now() : null,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment status updated successfully.');
    }
}
