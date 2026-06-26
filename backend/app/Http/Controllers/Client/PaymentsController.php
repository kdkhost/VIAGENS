<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;

class PaymentsController extends Controller
{
    public function index()
    {
        $customer = auth('customer')->user();

        $payments = PaymentTransaction::query()
            ->where('customer_id', $customer->id)
            ->with('reservation')
            ->latest()
            ->get();

        return view('client.payments.index', compact('payments'));
    }
}
