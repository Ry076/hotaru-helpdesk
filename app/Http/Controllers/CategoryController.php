<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Memastikan hanya Admin yang dapat mengakses fitur kategori.
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }

    // Menampilkan seluruh kategori.
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Category::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    // Menampilkan formulir tambah kategori.
    public function create()
    {
        $this->authorizeAdmin();

        return view('categories.create');
    }

    // Menyimpan kategori baru.
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan formulir edit kategori.
    public function edit(Category $category)
    {
        $this->authorizeAdmin();

        return view('categories.edit', compact('category'));
    }

    // Memperbarui kategori.
    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan kategori.
    public function toggleStatus(Category $category)
    {
        $this->authorizeAdmin();

        $category->update([
            'is_active' => !$category->is_active,
        ]);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                $category->is_active
                    ? 'Kategori berhasil diaktifkan.'
                    : 'Kategori berhasil dinonaktifkan.'
            );
    }

    // Menghapus kategori.
    public function destroy(Category $category)
    {
        $this->authorizeAdmin();

        // Mencegah penghapusan kategori yang masih digunakan tiket.
        if ($category->tickets()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan oleh tiket. Silakan nonaktifkan kategori tersebut.'
                );
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}