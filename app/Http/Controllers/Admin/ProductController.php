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
        $data['gallery'] = $this->storeGallery($request);
        unset($data['image'], $data['gallery_images'], $data['remove_gallery'], $data['highlights_text'], $data['variants_json'], $data['specifications_json']);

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
        $oldImage = $product->image_path;
        $removedGallery = collect($request->input('remove_gallery', []))->intersect((array) ($product->gallery ?? []));
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        $data['gallery'] = $this->storeGallery($request, (array) ($product->gallery ?? []));
        unset($data['image'], $data['gallery_images'], $data['remove_gallery'], $data['highlights_text'], $data['variants_json'], $data['specifications_json']);

        $product->update($data);
        foreach ($removedGallery as $removedPath) {
            Storage::disk('public')->delete($removedPath);
        }
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.products.index')->with('success', 'اطلاعات محصول به‌روزرسانی شد.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        foreach ((array) ($product->gallery ?? []) as $galleryImage) {
            Storage::disk('public')->delete($galleryImage);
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
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => ['nullable', 'integer', 'min:0', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string', 'max:255'],
            'highlights_text' => ['nullable', 'string', 'max:5000'],
            'variants_json' => ['nullable', 'string', 'max:12000'],
            'specifications_json' => ['nullable', 'string', 'max:12000'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $normalizedSlug = Str::slug((string) ($data['slug'] ?? ''));
        $data['slug'] = $normalizedSlug !== ''
            ? $normalizedSlug
            : ($product?->slug ?: 'product-'.Str::lower(Str::random(8)));
        $data['description_html'] = HtmlSanitizer::clean($data['description_html'] ?? null);
        $data['highlights'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['highlights_text'] ?? '')))->map(fn ($value) => trim($value))->filter()->values()->all();
        $data['variants'] = $this->decodeJsonList($data['variants_json'] ?? null, 'variants_json', ['id', 'label']);
        if ($data['variants'] && collect($data['variants'])->every(fn ($variant) => array_key_exists('stock', $variant))) {
            $data['stock'] = (int) collect($data['variants'])->sum(fn ($variant) => (int) $variant['stock']);
        }
        $data['specifications'] = $this->decodeJsonList($data['specifications_json'] ?? null, 'specifications_json');
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['is_active'] ? ($product?->published_at ?? now()) : null;

        return $data;
    }

    private function storeGallery(Request $request, array $existing = []): array
    {
        $remove = collect($request->input('remove_gallery', []));
        $gallery = collect($existing)->reject(fn ($path) => $remove->contains($path))->values();
        $uploads = $request->file('gallery_images', []);
        if ($gallery->count() + count($uploads) > 8) {
            throw \Illuminate\Validation\ValidationException::withMessages(['gallery_images' => 'گالری هر محصول حداکثر ۸ تصویر دارد.']);
        }
        foreach ($uploads as $image) {
            $gallery->push($image->store('products/gallery', 'public'));
        }

        return $gallery->take(8)->values()->all();
    }

    private function decodeJsonList(?string $json, string $field, array $requiredKeys = []): array
    {
        if (blank($json)) {
            return [];
        }

        try {
            $items = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw \Illuminate\Validation\ValidationException::withMessages([$field => 'ساختار JSON معتبر نیست.']);
        }

        if (!is_array($items) || !array_is_list($items)) {
            throw \Illuminate\Validation\ValidationException::withMessages([$field => 'مقدار باید یک آرایه JSON باشد.']);
        }

        foreach ($items as $item) {
            if (!is_array($item) || collect($requiredKeys)->contains(fn ($key) => blank($item[$key] ?? null))) {
                throw \Illuminate\Validation\ValidationException::withMessages([$field => 'ساختار هر ردیف کامل و معتبر نیست.']);
            }
            if ($field === 'variants_json') {
                if (mb_strlen((string) $item['id']) > 100 || mb_strlen((string) $item['label']) > 160) {
                    throw \Illuminate\Validation\ValidationException::withMessages([$field => 'شناسه تنوع یا عنوان آن بیش از حد طولانی است.']);
                }
                foreach (['stock', 'price', 'compare_at_price'] as $numericField) {
                    if (array_key_exists($numericField, $item) && (!is_numeric($item[$numericField]) || (float) $item[$numericField] < 0)) {
                        throw \Illuminate\Validation\ValidationException::withMessages([$field => 'موجودی و قیمت هر تنوع باید عددی و نامنفی باشد.']);
                    }
                }
            }
        }

        return $items;
    }
}
