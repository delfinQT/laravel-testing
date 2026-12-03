<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {

        $items = Equipment::orderBy('name')->paginate(10);
        $items = Equipment::query()
            ->when($request->query('q'), fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('equipment.index', ['items' => $items]);
    }

    public function create(): View
    {
        return view('equipment.create', ['equipment' => new Equipment]);
    }

    public function store(Request $request): RedirectResponse
    {
        Equipment::create($request->validate($this->rules()));

        return redirect()->route('equipment.index')->with('success', 'Equipment added.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipment.edit', ['equipment' => $equipment]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validate($this->rules($equipment)));

        return redirect()->route('equipment.index')->with('success', 'Equipment updated.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()->route('equipment.index')->with('success', 'Equipment deleted.');
    }

    private function rules(?Equipment $equipment = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'serial_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('equipment', 'serial_number')->ignore($equipment?->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['available', 'in_use', 'repair'])],
            'purchased_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
