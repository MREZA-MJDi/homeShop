<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Storefront\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(Request $request): View
    {
        $this->authorizeStoreAdmin();

        $products = Product::query()
            ->with(['category:id,name', 'brand:id,name'])
            ->when($request->filled('q'), fn ($query) => $query->where(function ($q) use ($request) {
                $term = trim((string) $request->input('q'));
                $q->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%");
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'brands' => \App\Models\Brand::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request);
        $data['image_path'] = $request->file('image')?->store('products', 'public');
        unset($data['image']);

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'محصول جدید با موفقیت ثبت شد.');
    }

    public function edit(Product $product): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'brands' => \App\Models\Brand::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request, $product);
        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'اطلاعات محصول به‌روزرسانی شد.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return back()->with('success', 'محصول حذف شد.');
    }

    private function validatedData(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:240', Rule::unique('products', 'slug')->ignore($product?->id)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product?->id)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description_html' => ['nullable', 'string', 'max:50000'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => ['nullable', 'integer', 'min:0', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $normalizedSlug = Str::slug((string) ($data['slug'] ?? ''));
        $data['slug'] = $normalizedSlug !== ''
            ? $normalizedSlug
            : ($product?->slug ?: 'product-'.Str::lower(Str::random(8)));
        $data['description_html'] = HtmlSanitizer::clean($data['description_html'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['is_active'] ? ($product?->published_at ?? now()) : null;

        return $data;
    }
}
