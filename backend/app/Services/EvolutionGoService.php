<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class EvolutionGoService
{
    public function sendText(string $number, string $message): array
    {
        if (! config('services.evolution.base_url') || ! config('services.evolution.token')) {
            return [
                'status' => 'configuration_required',
                'message' => 'Configure EVOLUTION_API_URL e EVOLUTION_API_TOKEN para envio real.',
            ];
        }

        $url = rtrim((string) config('services.evolution.base_url'), '/')
            .'/message/sendText/'.config('services.evolution.instance');

        $response = Http::withHeaders([
            'apikey' => (string) config('services.evolution.token'),
        ])->acceptJson()->post($url, [
            'number' => preg_replace('/\D/', '', $number),
            'text' => $message,
        ]);

        $body = $response->json() ?: ['raw' => $response->body()];

        if ($response->failed()) {
            throw new RuntimeException($body['message'] ?? 'Falha ao enviar WhatsApp pela Evolution GO.');
        }

        return $body;
    }
}
