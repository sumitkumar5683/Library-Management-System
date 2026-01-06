<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeeTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeType::withCount('payments');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $feeTypes = $query->latest()->paginate(10);

        return view('fees.types.index', compact('feeTypes'));
    }

    public function create()
    {
        return view('fees.types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:one_time,monthly,quarterly,yearly',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        FeeType::create($validated);

        return redirect()->route('fee-types.index')->with('success', 'Fee type created successfully.');
    }

    public function edit(FeeType $feeType)
    {
        return view('fees.types.edit', compact('feeType'));
    }

    public function update(Request $request, FeeType $feeType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:one_time,monthly,quarterly,yearly',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $feeType->update($validated);

        return redirect()->route('fee-types.index')->with('success', 'Fee type updated successfully.');
    }

    public function destroy(FeeType $feeType)
    {
        if ($feeType->payments()->count() > 0) {
            return back()->with('error', 'Cannot delete fee type with existing payments.');
        }

        $feeType->delete();

        return redirect()->route('fee-types.index')->with('success', 'Fee type deleted successfully.');
    }
}
