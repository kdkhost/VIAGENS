<?php

namespace App\Http\Controllers;

use App\Models\PublicFormSubmission;
use App\Models\SystemNotification;
use App\Models\User;
use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicFormController extends Controller
{
    public function store(Request $request, string $type)
    {
        $allowed = ['contato', 'newsletter', 'parceiro', 'agenda', 'atendimento'];
        abort_unless(in_array($type, $allowed, true), 404);

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:180'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:180'],
            'destination' => ['nullable', 'string', 'max:180'],
            'preferred_date' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:4000'],
            'company' => ['nullable', 'string', 'max:180'],
            'profile' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:80'],
        ]);

        if (! filled($data['email'] ?? null) && ! filled($data['whatsapp'] ?? null)) {
            return ApiResponder::error('Informe e-mail ou WhatsApp para retorno.', ['contact' => ['Contato obrigatorio.']]);
        }

        $submission = PublicFormSubmission::query()->create([
            'form_type' => $type,
            'protocol' => 'FRM-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
            'name' => $data['name'] ?? $data['company'] ?? null,
            'email' => $data['email'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'subject' => $data['subject'] ?? $this->defaultSubject($type),
            'destination' => $data['destination'] ?? null,
            'preferred_date' => $data['preferred_date'] ?? null,
            'payload' => $data + ['ip' => $request->ip()],
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        User::query()->limit(5)->get()->each(function (User $user) use ($submission) {
            SystemNotification::query()->create([
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'category' => 'formulario_publico',
                'title' => 'Novo formulario publico',
                'message' => "{$submission->form_type} recebido com protocolo {$submission->protocol}.",
                'url' => route('admin.integrations.index', [], false),
                'metadata' => ['submission_id' => $submission->id],
            ]);
        });

        return ApiResponder::success('Formulario enviado com sucesso.', [
            'protocol' => $submission->protocol,
        ], 201);
    }

    private function defaultSubject(string $type): string
    {
        return match ($type) {
            'newsletter' => 'Inscricao em newsletter',
            'parceiro' => 'Cadastro de parceiro',
            'agenda' => 'Solicitacao de agenda',
            'atendimento' => 'Atendimento publico',
            default => 'Contato pelo site',
        };
    }
}
