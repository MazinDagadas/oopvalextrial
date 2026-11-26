<?php

namespace App\Http\Controllers;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Exceptions\BorrowingException;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Equipment::class);

        $equipment = Equipment::with('category')
            ->search($request->query('q'))
            ->when($request->query('category_id'), fn ($q, $v) => $q->where('equipment_category_id', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('condition'), fn ($q, $v) => $q->where('condition', $v))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('borrowing.equipment.index', [
            'equipment' => $equipment,
            'categories' => EquipmentCategory::orderBy('name')->get(),
            'statuses' => EquipmentStatus::cases(),
            'conditions' => EquipmentCondition::cases(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Equipment::class);

        return view('borrowing.equipment.form', $this->formData(new Equipment()));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('create', Equipment::class);

        $equipment = Equipment::register($this->validated($request));
        $audit->log('equipment.created', $equipment, "Equipment {$equipment->name} ({$equipment->asset_tag}) added.");

        return redirect()->route('equipment.index')->with('success', 'Equipment added.');
    }

    public function edit(Equipment $equipment): View
    {
        Gate::authorize('update', $equipment);

        return view('borrowing.equipment.form', $this->formData($equipment));
    }

    public function update(Request $request, Equipment $equipment, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('update', $equipment);

        try {
            $equipment->updateDetails($this->validated($request, $equipment));
        } catch (BorrowingException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $audit->log('equipment.updated', $equipment, "Equipment {$equipment->name} ({$equipment->asset_tag}) updated.", $equipment->getChanges());

        return redirect()->route('equipment.index')->with('success', 'Equipment updated.');
    }

    public function destroy(Equipment $equipment, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('delete', $equipment);

        if ($equipment->borrowItems()->exists()) {
            return back()->with('error', 'This equipment has borrowing history. Set it to retired instead of deleting it.');
        }

        $audit->log('equipment.deleted', $equipment, "Equipment {$equipment->name} ({$equipment->asset_tag}) deleted.");
        $equipment->delete();

        return redirect()->route('equipment.index')->with('success', 'Equipment deleted.');
    }

    private function formData(Equipment $equipment): array
    {
        return [
            'equipment' => $equipment,
            'categories' => EquipmentCategory::orderBy('name')->get(),
            'statuses' => EquipmentStatus::cases(),
            'conditions' => EquipmentCondition::cases(),
        ];
    }

    private function validated(Request $request, ?Equipment $equipment = null): array
    {
        return $request->validate([
            'equipment_category_id' => ['required', 'exists:equipment_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'asset_tag' => ['required', 'string', 'max:100', Rule::unique('equipment', 'asset_tag')->ignore($equipment?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(EquipmentStatus::class)],
            'condition' => ['required', Rule::enum(EquipmentCondition::class)],
            'quantity_total' => ['required', 'integer', 'min:1', 'max:10000'],
            'replacement_value' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);
    }
}
