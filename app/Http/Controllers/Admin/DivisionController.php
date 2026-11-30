<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\ActivityLogger;

class DivisionController extends Controller
{
    public function index()
    {
        return view('admin.divisions.index');
    }

    public function data(Request $request)
    {
        $query = Division::query()->withCount('members');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $divisions = $query->orderBy('name')->paginate(10);

        $items = $divisions->getCollection()->map(function ($division) {
            return [
                'id' => $division->id,
                'name' => $division->name,
                'slug' => $division->slug,
                'description' => $division->description,
                'member_count' => $division->members_count,
                'created_at' => $division->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'divisions' => $items,
            'pagination' => [
                'current_page' => $divisions->currentPage(),
                'last_page' => $divisions->lastPage(),
                'total' => $divisions->total(),
                'per_page' => $divisions->perPage(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'management_period_id' => 'nullable|exists:management_periods,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = $this->generateSlug($validated['name'], $validated['management_period_id'] ?? null);
        $validated['user_id'] = auth()->id();

        $division = Division::create($validated);

        ActivityLogger::log('divisions.create', $division, ['name' => $division->name]);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil ditambahkan!',
            'division' => $division,
        ], 201);
    }

    public function edit(Division $division)
    {
        return response()->json([
            'success' => true,
            'division' => [
                'id' => $division->id,
                'name' => $division->name,
                'description' => $division->description,
            ],
        ]);
    }

    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'management_period_id' => 'nullable|exists:management_periods,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $periodId = $validated['management_period_id'] ?? null;
        $slug = $division->name === $validated['name']
            ? $division->slug
            : $this->generateSlug($validated['name'], $periodId, $division->id);

        $division->update([
            'management_period_id' => $periodId,
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLogger::log('divisions.update', $division, ['name' => $division->name]);

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil diperbarui!',
        ]);
    }

    public function destroy(Division $division)
    {
        ActivityLogger::log('divisions.destroy', $division, ['name' => $division->name]);
        $division->delete();

        return response()->json([
            'success' => true,
            'message' => 'Divisi berhasil dihapus!',
        ]);
    }

    private function generateSlug(string $name, ?int $periodId = null, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'divisi';
        $slug = $baseSlug;
        $counter = 2;
        while (Division::query()
            ->when($periodId, fn ($query) => $query->where('management_period_id', $periodId))
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }
        return $slug;
    }
}
