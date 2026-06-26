<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Controller;
use App\Models\ErpRecord;
use App\Services\ApiResponder;
use App\Services\ModuleRegistry;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function __construct(private readonly ModuleRegistry $modules)
    {
    }

    public function modules()
    {
        return ApiResponder::success('Modulos carregados.', [
            'modules' => $this->modules->all(),
        ]);
    }

    public function index(Request $request, string $module)
    {
        $this->modules->findBySlug($module);

        return ApiResponder::success('Registros carregados.', [
            'records' => ErpRecord::query()->where('module_slug', $module)->latest()->paginate((int) $request->input('per_page', 15)),
        ]);
    }

    public function show(string $module, ErpRecord $record)
    {
        abort_if($record->module_slug !== $module, 404);

        return ApiResponder::success('Registro carregado.', ['record' => $record]);
    }

    public function store(Request $request, string $module, ModuleController $controller)
    {
        return $controller->store($request, $module);
    }

    public function update(Request $request, string $module, ErpRecord $record, ModuleController $controller)
    {
        return $controller->update($request, $module, $record);
    }

    public function destroy(string $module, ErpRecord $record, ModuleController $controller)
    {
        return $controller->destroy(request(), $module, $record);
    }
}
