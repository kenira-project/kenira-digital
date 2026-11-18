<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::ordered()->withCount('templates')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            ['name' => ['required', 'string', 'max:60', 'unique:categories,name']],
            ['name.unique' => 'Kategori itu sudah ada.']
        );

        Category::create([
            'name'       => $data['name'],
            'sort_order' => (int) Category::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.categories')->with('status', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate(
            ['name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category->id)]],
            ['name.unique' => 'Kategori itu sudah ada.']
        );

        $category->update($data);

        return back()->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->templates()->exists()) {
            return back()->withErrors(['delete' => 'Kategori masih dipakai template. Pindahkan atau hapus template-nya dulu.']);
        }

        $category->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    public function move(Category $category, string $arah): RedirectResponse
    {
        $items = Category::ordered()->get()->values();
        $i = $items->search(fn ($c) => $c->id === $category->id);
        $j = $arah === 'naik' ? $i - 1 : $i + 1;

        if ($i !== false && isset($items[$j])) {
            $list = $items->all();
            [$list[$i], $list[$j]] = [$list[$j], $list[$i]];

            DB::transaction(function () use ($list) {
                foreach ($list as $urutan => $c) {
                    $c->update(['sort_order' => $urutan]);
                }
            });
        }

        return back();
    }
}