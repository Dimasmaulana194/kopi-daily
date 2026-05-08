<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        return view('reservasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'email'            => 'required|email|max:255',
            'phone'            => 'required|string|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'number_of_people' => 'required|integer|min:1|max:50',
            'special_request'  => 'nullable|string',
        ]);

        Reservation::create($validated);

        return redirect()->route('reservasi.create')
            ->with('success', 'Reservasi berhasil dibuat! Kami akan mengkonfirmasi segera.');
    }
}
