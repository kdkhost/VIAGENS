<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErpRecord;
use App\Services\ApiResponder;
use App\Services\AuditService;
use App\Services\ModuleRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function __construct(
        private readonly ModuleRegistry $modules,
        private readonly AuditService $audit,
    ) {
    }

    public function index(string $module)
    {
        $definition = $this->modules->findBySlug($module);

        return view('admin.modules.index', [
            'module' => $definition,
            'records' => ErpRecord::query()->where('module_slug', $module)->latest()->paginate(15),
        ]);
    }

    public function create(string $module)
    {
        $definition = $this->modules->findBySlug($module);

        return view('admin.modules.create', [
            'module' => $definition,
        ]);
    }

    public function show(string $module, ErpRecord $record)
    {
        $definition = $this->modules->findBySlug($module);
        $this->ensureRecordBelongsToModule($record, $definition);

        return view('admin.modules.show', [
            'module' => $definition,
            'record' => $record,
        ]);
    }

    public function edit(string $module, ErpRecord $record)
    {
        $definition = $this->modules->findBySlug($module);
        $this->ensureRecordBelongsToModule($record, $definition);

        return view('admin.modules.edit', [
            'module' => $definition,
            'record' => $record,
        ]);
    }

    public function data(Request $request, string $module)
    {
        $this->modules->findBySlug($module);
        $query = ErpRecord::query()->where('module_slug', $module);

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        return ApiResponder::success('Registros carregados.', [
            'records' => $query->latest()->paginate(15),
        ]);
    }

    public function store(Request $request, string $module)
    {
        $definition = $this->modules->findBySlug($module);
        $payload = $this->validatedPayload($request, $definition);
        
        // Processar upload de imagem
        if ($request->hasFile('imagem')) {
            $payload['imagem'] = $this->storeImage($request->file('imagem'));
        }

        $record = ErpRecord::query()->create([
            'erp_module_id' => $definition->id,
            'module_slug' => $definition->slug,
            'code' => strtoupper(substr($definition->slug, 0, 3)).'-'.now()->format('ymdHis'),
            'title' => $this->modules->titleField($payload, $definition),
            'status' => $payload['status'] ?? 'ativo',
            'amount' => $this->modules->amountField($payload),
            'starts_on' => $this->extractDate($payload, ['data_saida', 'embarque', 'vencimento', 'publicado_em']),
            'ends_on' => $this->extractDate($payload, ['data_retorno', 'validade']),
            'data' => $payload,
            'created_by' => $request->user()?->id,
            'updated_by' => $request->user()?->id,
        ]);

        $this->audit->record($request, 'create', $record, null, $record->toArray());

        return ApiResponder::success('Registro cadastrado com sucesso.', [
            'record' => $record,
            'redirect' => route('admin.modules.index', $definition->slug, false),
        ], 201);
    }

    public function update(Request $request, string $module, ErpRecord $record)
    {
        $definition = $this->modules->findBySlug($module);
        $this->ensureRecordBelongsToModule($record, $definition);

        $old = $record->toArray();
        $payload = $this->validatedPayload($request, $definition);
        
        // Processar upload de imagem
        if ($request->hasFile('imagem')) {
            $payload['imagem'] = $this->storeImage($request->file('imagem'));
        }
        
        // Remover imagem se solicitado
        if ($request->boolean('remove_imagem')) {
            $payload['imagem'] = null;
        }

        $record->update([
            'title' => $this->modules->titleField($payload, $definition),
            'status' => $payload['status'] ?? $record->status,
            'amount' => $this->modules->amountField($payload),
            'starts_on' => $this->extractDate($payload, ['data_saida', 'embarque', 'vencimento', 'publicado_em']),
            'ends_on' => $this->extractDate($payload, ['data_retorno', 'validade']),
            'data' => $payload,
            'updated_by' => $request->user()?->id,
        ]);

        $this->audit->record($request, 'update', $record, $old, $record->fresh()->toArray());

        return ApiResponder::success('Registro atualizado com sucesso.', [
            'record' => $record->fresh(),
            'redirect' => route('admin.modules.index', $definition->slug, false),
        ]);
    }

    public function destroy(Request $request, string $module, ErpRecord $record)
    {
        $definition = $this->modules->findBySlug($module);
        $this->ensureRecordBelongsToModule($record, $definition);

        $old = $record->toArray();
        $record->delete();
        $this->audit->record($request, 'delete', $record, $old, null);

        return ApiResponder::success('Registro excluido com sucesso.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif'],
        ]);

        $path = $this->storeImage($request->file('file'));

        return ApiResponder::success('Imagem enviada com sucesso.', [
            'path' => $path,
            'url' => Storage::url($path),
        ], 201);
    }

    private function ensureRecordBelongsToModule(ErpRecord $record, \App\Models\ErpModule $definition): void
    {
        abort_if($record->module_slug !== $definition->slug, 404);
    }

    private function validatedPayload(Request $request, \App\Models\ErpModule $definition): array
    {
        $rules = ['status' => ['nullable', Rule::in(['ativo', 'inativo', 'pendente', 'aprovado', 'cancelado'])]];

        foreach ($definition->fields as $field) {
            $fieldRules = [];
            $fieldRules[] = ($field['required'] ?? false) ? 'required' : 'nullable';
            $fieldRules[] = match ($field['type']) {
                'email' => 'email',
                'number' => 'numeric',
                'date' => 'date',
                'datetime' => 'date',
                default => 'string',
            };
            $rules[$field['name']] = $fieldRules;
        }

        return Validator::make($request->all(), $rules)->validate();
    }

    private function extractDate(array $payload, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (! empty($payload[$key])) {
                return Carbon::parse($payload[$key])->toDateString();
            }
        }

        return null;
    }

    private function storeImage($file): string
    {
        $path = $file->store('erp-images', 'public');
        return $path;
    }
}
