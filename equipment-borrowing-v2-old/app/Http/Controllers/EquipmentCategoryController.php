<?php

namespace App\Http\Controllers;

use App\Models\EquipmentCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentCategoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', EquipmentCategory::class);

        return view('borrowing.categories.index', [
            'categories' => EquipmentCategory::withCount('equipment')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('create', EquipmentCategory::class);

        $category = EquipmentCategory::create($request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:equipment_categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]));
        $audit->log('category.created', $category, "Category {$category->name} added.");

        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, EquipmentCategory $category, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('update', $category);

        $category->update($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('equipment_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]));
        $audit->log('category.updated', $category, "Category {$category->name} updated.");

        return back()->with('success', 'Category updated.');
    }

    public function destroy(EquipmentCategory $category, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('delete', $category);

        if ($category->equipment()->exists()) {
            return back()->with('error', 'Move or delete the equipment in this category first.');
        }

        $audit->log('category.deleted', $category, "Category {$category->name} deleted.");
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
