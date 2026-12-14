<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.brands.index', [
            'brands' => Brand::query()->withCount('products')->orderBy('name')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.brands.form', ['brand' => new Brand()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request);
        $data['logo_path'] = $request->file('logo')?->store('brands', 'public');
        unset($data['logo']);
        Brand::query()->create($data);

        return redirect()->route('admin.brands.index')->with('success', 'برند جدید ثبت شد.');
    }

    public function edit(Brand $brand): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.brands.form', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request, $brand);
        $oldLogo = $brand->logo_path;
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('brands', 'public');
        }
        unset($data['logo']);
        $brand->update($data);
        if ($request->hasFile('logo') && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('admin.brands.index')->with('success', 'اطلاعات برند به‌روزرسانی شد.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($brand->products()->exists()) {
            return back()->withErrors(['brand' => 'این برند هنوز به محصول متصل است؛ ابتدا برند محصولات را تغییر دهید.']);
        }

        if ($brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
        }
        $brand->delete();

        return back()->with('success', 'برند حذف شد.');
    }

    private function validatedData(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('brands', 'slug')->ignore($brand?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug((string) ($data['slug'] ?? ''));
        $data['slug'] = $slug !== '' ? $slug : ($brand?->slug ?: 'brand-'.Str::lower(Str::random(8)));
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
