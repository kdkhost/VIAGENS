<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\QuoteRequest;
use App\Models\SystemNotification;
use App\Models\User;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicQuoteController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:180'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'destination' => ['required', 'string', 'max:160'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'travelers' => ['nullable', 'integer', 'min:1', 'max:200'],
            'budget' => ['nullable'],
            'message' => ['nullable', 'string', 'max:3000'],
            'source' => ['nullable', 'string', 'max:80'],
        ]);

        $customer = null;
        if (! empty($data['email'])) {
            $customer = Customer::query()->firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'whatsapp' => $data['whatsapp'],
                    'phone' => $data['whatsapp'],
                    'status' => 'lead',
                ],
            );
        }

        $quote = QuoteRequest::query()->create([
            'customer_id' => $customer?->id,
            'protocol' => 'ORC-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'whatsapp' => $data['whatsapp'],
            'destination' => $data['destination'],
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'travelers' => $data['travelers'] ?? 1,
            'budget' => $this->money($data['budget'] ?? null),
            'source' => $data['source'] ?? 'site',
            'status' => 'novo',
            'payload' => $data,
        ]);

        User::query()->whereHas('roles', fn ($query) => $query->where('name', 'Super Administrador'))
            ->get()
            ->each(fn (User $user) => SystemNotification::query()->create([
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'category' => 'orcamento',
                'title' => 'Novo orcamento recebido',
                'message' => $quote->name.' solicitou viagem para '.$quote->destination.'.',
                'url' => route('admin.operations.index', [], false),
                'metadata' => ['quote_request_id' => $quote->id],
            ]));

        return ApiResponder::success('Orcamento recebido com sucesso. Nossa equipe entrara em contato.', [
            'protocol' => $quote->protocol,
        ], 201);
    }

    private function money(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = preg_replace('/[^0-9,\.-]/', '', (string) $value);
        $normalized = str_replace('.', '', (string) $normalized);
        $normalized = str_replace(',', '.', $normalized);

        return (float) $normalized;
    }
}
