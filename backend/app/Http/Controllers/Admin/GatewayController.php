<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Services\ApiResponder;
use App\Services\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GatewayController extends Controller
{
    public function index()
    {
        return view('admin.gateways.index', [
            'gateways' => PaymentGateway::query()->withCount('transactions')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.gateways.form', [
            'gateway' => new PaymentGateway(['environment' => 'sandbox', 'is_active' => true, 'methods' => ['pix', 'boleto', 'cartao']]),
            'action' => route('admin.gateways.store'),
            'method' => 'post',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $gateway = PaymentGateway::query()->create($data);
        $this->normalizeDefault($gateway);
        $this->normalizeActive($gateway);

        return ApiResponder::success('Gateway cadastrado com sucesso.', [
            'gateway' => $gateway,
            'redirect' => route('admin.gateways.index', [], false),
        ], 201);
    }

    public function edit(PaymentGateway $gateway)
    {
        return view('admin.gateways.form', [
            'gateway' => $gateway,
            'action' => route('admin.gateways.update', $gateway),
            'method' => 'put',
        ]);
    }

    public function update(Request $request, PaymentGateway $gateway)
    {
        $gateway->update($this->validated($request, $gateway));
        $this->normalizeDefault($gateway);
        $this->normalizeActive($gateway);

        return ApiResponder::success('Gateway atualizado com sucesso.', [
            'gateway' => $gateway->fresh(),
            'redirect' => route('admin.gateways.index', [], false),
        ]);
    }

    public function activate(PaymentGateway $gateway)
    {
        PaymentGateway::query()->whereKeyNot($gateway->id)->update(['is_active' => false]);
        $gateway->update(['is_active' => true]);

        return ApiResponder::success('Gateway ativado com sucesso.', [
            'gateway' => $gateway->fresh(),
            'redirect' => route('admin.gateways.index', [], false),
        ]);
    }

    public function test(Request $request, PaymentGateway $gateway, PaymentGatewayManager $manager)
    {
        $payment = $manager->createPayment([
            'gateway' => $gateway->code,
            'method' => $request->input('method', 'pix'),
            'amount' => 1.00,
            'description' => 'Teste de gateway Role Carioca Viagens',
            'payer_email' => $request->input('payer_email', 'teste@rolecarioca.local'),
            'payer_document' => $request->input('payer_document', '00000000191'),
            'installments' => 1,
        ]);

        return ApiResponder::success('Teste do gateway executado.', [
            'payment' => $payment,
        ]);
    }

    private function normalizeDefault(PaymentGateway $gateway): void
    {
        if ($gateway->is_default) {
            PaymentGateway::query()->whereKeyNot($gateway->id)->update(['is_default' => false]);
        }
    }

    private function normalizeActive(PaymentGateway $gateway): void
    {
        if ($gateway->is_active) {
            PaymentGateway::query()->whereKeyNot($gateway->id)->update(['is_active' => false]);
        }
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?PaymentGateway $gateway = null): array
    {
        $uniqueCode = Rule::unique('payment_gateways', 'code');
        if ($gateway?->exists) {
            $uniqueCode->ignore($gateway->id);
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:80', $uniqueCode],
            'name' => ['required', 'string', 'max:160'],
            'provider' => ['required', 'in:mercadopago,asaas,pagseguro,pagarme,stripe,paypal,pix_proprio,boleto_proprio,cartao_manual'],
            'environment' => ['required', 'in:sandbox,production,local'],
            'methods' => ['nullable', 'array'],
            'methods.*' => ['in:pix,boleto,cartao,transferencia,manual'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'return_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'credentials' => ['nullable', 'array'],
            'settings' => ['nullable', 'array'],
        ]);

        return $data + [
            'methods' => [],
            'credentials' => [],
            'settings' => [],
            'is_active' => false,
            'is_default' => false,
            'sort_order' => 0,
        ];
    }
}
