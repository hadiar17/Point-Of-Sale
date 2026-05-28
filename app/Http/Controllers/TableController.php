<?php
// app/Http/Controllers/TableController.php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount([
            'activeOrder as has_active_order' => fn($q) => $q->whereNotIn('status', ['paid', 'cancelled'])
        ])->orderBy('name')->paginate(20);

        return view('tables.index', compact('tables'));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:50|unique:tables,name',
            'capacity'  => 'required|integer|min:1|max:50',
            'location'  => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        Table::create([
            'name'      => $validated['name'],
            'capacity'  => $validated['capacity'],
            'location'  => $validated['location'] ?? null,
            'status'    => 'available',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function show(Table $table)
    {
        $table->load(['activeOrder.items']);
        $history = $table->hasMany(\App\Models\Order::class)
                         ->whereIn('status', ['paid', 'cancelled'])
                         ->latest()->limit(10)->get();
        return view('tables.show', compact('table', 'history'));
    }

    public function edit(Table $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:50|unique:tables,name,' . $table->id,
            'capacity'  => 'required|integer|min:1|max:50',
            'location'  => 'nullable|string|max:100',
            'status'    => 'required|in:available,occupied,reserved,cleaning',
            'is_active' => 'boolean',
        ]);

        $table->update([
            'name'      => $validated['name'],
            'capacity'  => $validated['capacity'],
            'location'  => $validated['location'] ?? null,
            'status'    => $validated['status'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('tables.index')
            ->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        if ($table->activeOrder) {
            return back()->with('error', 'Meja tidak bisa dihapus karena sedang ada order aktif.');
        }
        $table->delete();
        return back()->with('success', 'Meja berhasil dihapus.');
    }

    // API: daftar meja yang available
    public function apiAvailable()
    {
        $tables = Table::active()
            ->where('status', 'available')
            ->get(['id', 'name', 'capacity', 'location']);

        return response()->json($tables);
    }
}