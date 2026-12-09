<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['q'] ?? '');

        $categories = Category::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'ilike', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:100', $this->uniqueCategoryName()],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('status', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:100', $this->uniqueCategoryName($category->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('status', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) !== '23503') {
                throw $exception;
            }

            return redirect()->route('categories.index')
                ->with('status', 'Kategori masih dipakai oleh perlengkapan. Kamu bisa menonaktifkannya lewat Edit.');
        }

        return redirect()->route('categories.index')
            ->with('status', 'Kategori berhasil dihapus.');
    }

    private function uniqueCategoryName(?int $exceptId = null): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($exceptId): void {
            $exists = Category::query()
                ->whereRaw('LOWER(name) = LOWER(?)', [trim($value)])
                ->when($exceptId !== null, function ($query) use ($exceptId) {
                    $query->where('id', '<>', $exceptId);
                })
                ->exists();

            if ($exists) {
                $fail('Nama kategori sudah digunakan.');
            }
        };
    }

    public function browse()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(10);

        return view('categories.browse', compact('categories'));
    }
    public function products(Category $category)
    {
        abort_unless($category->is_active, 404);

        $perlengkapans = $category->perlengkapans()
            ->where('is_active', true)
            ->orderBy('nama')
            ->paginate(12);

        return view('categories.products', compact(
            'category',
            'perlengkapans'
        ));
    }
}
