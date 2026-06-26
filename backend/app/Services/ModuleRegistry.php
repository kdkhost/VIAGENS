<?php

namespace App\Services;

use App\Models\ErpModule;
use Illuminate\Support\Collection;

class ModuleRegistry
{
    public function all(): Collection
    {
        return ErpModule::query()
            ->where('is_active', true)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function grouped(): Collection
    {
        return $this->all()->groupBy('group');
    }

    public function findBySlug(string $slug): ErpModule
    {
        return ErpModule::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function titleField(array $payload, ErpModule $module): string
    {
        foreach (['titulo', 'nome', 'razao_social', 'descricao', 'campanha', 'assunto'] as $field) {
            if (! empty($payload[$field])) {
                return (string) $payload[$field];
            }
        }

        $firstField = $module->fields[0]['name'] ?? 'registro';

        return (string) ($payload[$firstField] ?? 'Registro '.$module->name);
    }

    public function amountField(array $payload): ?float
    {
        foreach (['valor', 'preco', 'diaria', 'amount', 'orcamento', 'valor_estimado'] as $field) {
            if (array_key_exists($field, $payload) && $payload[$field] !== null && $payload[$field] !== '') {
                $normalized = preg_replace('/[^0-9,\.-]/', '', (string) $payload[$field]);
                $normalized = str_replace('.', '', (string) $normalized);
                $normalized = str_replace(',', '.', $normalized);

                return (float) $normalized;
            }
        }

        return null;
    }
}
