<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\PaymentTransaction;
use App\Models\PaymentGateway;
use App\Models\QuoteRequest;
use App\Models\Reservation;
use App\Services\ApiResponder;
use App\Services\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OperationsController extends Controller
{
    public function index()
    {
        return view('admin.operations.index', [
            'customers' => Customer::query()->orderBy('name')->limit(200)->get(),
            'quotes' => QuoteRequest::query()->with('customer')->latest()->limit(30)->get(),
            'reservations' => Reservation::query()->with('customer')->latest()->limit(30)->get(),
            'payments' => PaymentTransaction::query()->with(['customer', 'reservation'])->latest()->limit(30)->get(),
        ]);
    }

    public function createReservationForm()
    {
        return view('admin.operations.create-reservation', [
            'customers' => Customer::query()->orderBy('name')->limit(200)->get(),
        ]);
    }

    public function createPaymentForm()
    {
        return view('admin.operations.create-payment', [
            'customers' => Customer::query()->orderBy('name')->limit(200)->get(),
            'reservations' => Reservation::query()->latest()->limit(200)->get(),
            'gateways' => PaymentGateway::query()->where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get(),
        ]);
    }

    public function editQuote(QuoteRequest $quote)
    {
        return view('admin.operations.edit-quote', [
            'quote' => $quote,
        ]);
    }

    public function createReservation(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date'],
            'travelers' => ['nullable', 'integer', 'min:1'],
            'gross_amount' => ['required'],
        ]);

        $reservation = Reservation::query()->create([
            'customer_id' => $data['customer_id'] ?? null,
            'code' => 'RSV-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'title' => $data['title'],
            'starts_on' => $data['starts_on'] ?? null,
            'ends_on' => $data['ends_on'] ?? null,
            'travelers' => $data['travelers'] ?? 1,
            'gross_amount' => $this->money($data['gross_amount']),
            'status' => 'orcamento',
        ]);

        return ApiResponder::success('Reserva criada com sucesso.', [
            'reservation' => $reservation,
            'redirect' => route('admin.operations.index', [], false),
        ], 201);
    }

    public function createPayment(Request $request, PaymentGatewayManager $gateways)
    {
        $data = $request->validate([
            'gateway' => ['nullable', 'string', 'exists:payment_gateways,code'],
            'reservation_id' => ['nullable', 'exists:reservations,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'method' => ['required', 'in:pix,boleto,cartao,transferencia,manual'],
            'amount' => ['required'],
            'description' => ['required', 'string', 'max:255'],
            'payer_email' => ['required', 'email'],
            'payer_document' => ['nullable', 'string', 'max:30'],
            'card_token' => ['nullable', 'string'],
            'payment_method_id' => ['nullable', 'string', 'max:80'],
            'installments' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $data['amount'] = $this->money($data['amount']);

        $payment = $gateways->createPayment($data);

        return ApiResponder::success('Pagamento registrado com sucesso.', [
            'payment' => $payment,
            'redirect' => route('admin.operations.index', [], false),
        ], 201);
    }

    public function updateQuote(Request $request, QuoteRequest $quote)
    {
        $quote->update($request->validate([
            'status' => ['required', 'in:novo,em_atendimento,proposta_enviada,convertido,perdido'],
        ]));

        return ApiResponder::success('Orcamento atualizado com sucesso.', [
            'quote' => $quote->fresh(),
            'redirect' => route('admin.operations.index', [], false),
        ]);
    }

    private function money(mixed $value): float
    {
        $normalized = preg_replace('/[^0-9,\.-]/', '', (string) $value);
        $normalized = str_replace('.', '', (string) $normalized);
        $normalized = str_replace(',', '.', $normalized);

        return (float) $normalized;
    }
}
