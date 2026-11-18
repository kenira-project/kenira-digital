<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TemplateController extends Controller
{
    private function rules(): array
    {
        $warna = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];

        return [
            'name'        => ['required', 'string', 'max:60'],
            'category_id' => ['required', 'exists:categories,id'],
            'demo_slug'   => ['nullable', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:60'],
        ];
    }

    private function messages(): array
    {

        return [
            'demo_slug.regex' => 'Hanya huruf kecil, angka, dan tanda strip. Contoh: melati',
            'category_id.required' => 'Pilih kategori.',
            'category_id.exists'   => 'Kategori tidak ditemukan.',
         
        ];
    }

    public function index()
    {
        return view('admin.templates.index', [
            'templates' => Template::with('category')->ordered()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.templates.form', [
            'template' => new Template([
                'category_id' => Category::ordered()->value('id'),
                            'is_visible'  => true,
            ]),
            'categories' => Category::ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

Template::create($data + [
    'color_a'    => '#f3e9dc',   // kolom lama, tidak dipakai lagi
    'color_b'    => '#d8bfa0',
    'color_ink'  => '#4a3b2a',
    'is_visible' => $request->boolean('is_visible'),
    'sort_order' => (int) Template::max('sort_order') + 1,
]);

return redirect()->route('admin.templates')->with('status', 'Template ditambahkan.');
    }

    public function edit(Template $template)
    {
        return view('admin.templates.form', [
            'template'   => $template,
            'categories' => Category::ordered()->get(),
        ]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $template->update($data + ['is_visible' => $request->boolean('is_visible')]);

        return redirect()->route('admin.templates')->with('status', 'Template diperbarui.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('admin.templates')->with('status', 'Template dihapus.');
    }

    public function toggle(Template $template): RedirectResponse
    {
        $template->update(['is_visible' => ! $template->is_visible]);

        return back()->with('status', $template->is_visible ? 'Template ditampilkan.' : 'Template disembunyikan.');
    }

    public function move(Template $template, string $arah): RedirectResponse
    {
        $items = Template::ordered()->get()->values();
        $i = $items->search(fn ($t) => $t->id === $template->id);
        $j = $arah === 'naik' ? $i - 1 : $i + 1;

        if ($i !== false && isset($items[$j])) {
            $list = $items->all();
            [$list[$i], $list[$j]] = [$list[$j], $list[$i]];

            DB::transaction(function () use ($list) {
                foreach ($list as $urutan => $t) {
                    $t->update(['sort_order' => $urutan]);
                }
            });
        }

        return back();
    }
}