<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use Illuminate\Http\Request;

class PaymentReturnController extends Controller
{
    public function show(Request $request, string $gateway, PaymentTransaction $transaction)
    {
        if ($transaction->gateway !== $gateway && $transaction->paymentGateway?->code !== $gateway) {
            abort(404);
        }

        $status = (string) ($request->query('status') ?: $request->query('collection_status') ?: $request->query('payment_status') ?: '');
        if ($status !== '') {
            $transaction->update([
                'status' => $status,
                'paid_at' => in_array($status, ['approved', 'paid', 'recebido', 'confirmed'], true) ? now() : $transaction->paid_at,
                'response_payload' => array_merge($transaction->response_payload ?? [], ['return_query' => $request->query()]),
            ]);
        }

        return view('payments.return', [
            'transaction' => $transaction->fresh(['reservation', 'customer', 'paymentGateway']),
        ]);
    }
}
