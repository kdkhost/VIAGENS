<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;

class QuotesController extends Controller
{
    public function index()
    {
        $customer = auth('customer')->user();

        $quotes = QuoteRequest::query()
            ->where('customer_id', $customer->id)
            ->latest()
            ->get();

        return view('client.quotes.index', compact('quotes'));
    }

    public function show(QuoteRequest $quote)
    {
        $customer = auth('customer')->user();

        abort_if($quote->customer_id !== $customer->id, 403);

        return view('client.quotes.show', compact('quote'));
    }
}
