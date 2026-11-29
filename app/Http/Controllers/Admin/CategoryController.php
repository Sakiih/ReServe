<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        $categories = FoodCategory::withCount('listings')
            ->orderBy('name')
            ->get()
            ->map(fn (FoodCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'description' => $cat->description,
                'is_active' => $cat->is_active,
                'listings_count' => $cat->listings_count,
            ]);

        return Inertia::render('Admin/Categories', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:food_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $category = FoodCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        $auditLogger->log(
            $request->user(),
            'food_category_created',
            "Menambahkan kategori makanan {$category->name}.",
            $category,
            null,
            $request->ip()
        );

        return back()->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(
        Request $request,
        FoodCategory $category,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('food_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        $auditLogger->log(
            $request->user(),
            'food_category_updated',
            "Memperbarui kategori makanan {$category->name}.",
            $category,
            null,
            $request->ip()
        );

        return back()->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function toggle(
        Request $request,
        FoodCategory $category,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $category->update(['is_active' => ! $category->is_active]);

        $auditLogger->log(
            $request->user(),
            'food_category_toggled',
            ($category->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." kategori makanan {$category->name}.",
            $category,
            ['is_active' => $category->is_active],
            $request->ip()
        );

        return back()->with('success', $category->is_active ? 'Kategori diaktifkan.' : 'Kategori dinonaktifkan.');
    }
}
