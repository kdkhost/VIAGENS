<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ReservationsController extends Controller
{
    public function index()
    {
        $customer = auth('customer')->user();

        $reservations = Reservation::query()
            ->where('customer_id', $customer->id)
            ->with('payments')
            ->latest()
            ->get();

        return view('client.reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $customer = auth('customer')->user();

        abort_if($reservation->customer_id !== $customer->id, 403);

        $reservation->load('payments');

        return view('client.reservations.show', compact('reservation'));
    }
}
