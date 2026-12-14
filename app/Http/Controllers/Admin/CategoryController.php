<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('products')->with('parent:id,name')->orderBy('sort_order')->orderBy('name')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $data = $this->validatedData($request);
        $data['image_path'] = $request->file('image')?->store('categories', 'public');
        unset($data['image']);
        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی ثبت شد.');
    }

    public function edit(Category $category): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::query()->whereKeyNot($category->id)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $data = $this->validatedData($request, $category);
        $oldImage = $category->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }
        unset($data['image']);
        $category->update($data);
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی به‌روزرسانی شد.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($category->products()->exists() || $category->children()->exists()) {
            return back()->withErrors(['category' => 'برای حذف، ابتدا محصولات و زیر‌دسته‌های این دسته‌بندی را منتقل کنید.']);
        }

        if ($category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }
        $category->delete();

        return back()->with('success', 'دسته‌بندی حذف شد.');
    }

    private function validatedData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn([$category?->id])],
            'description' => ['nullable', 'string', 'max:5000'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $parentId = $data['parent_id'] ?? null;
        $visited = [];
        while ($category && $parentId) {
            if ((int) $parentId === (int) $category->id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'یک دسته‌بندی نمی‌تواند زیرمجموعه خودش یا یکی از زیرمجموعه‌هایش باشد.',
                ]);
            }
            if (isset($visited[$parentId])) {
                break;
            }
            $visited[$parentId] = true;
            $parentId = Category::query()->whereKey($parentId)->value('parent_id');
        }

        $normalizedSlug = Str::slug((string) ($data['slug'] ?? ''));
        $data['slug'] = $normalizedSlug !== ''
            ? $normalizedSlug
            : ($category?->slug ?: 'category-'.Str::lower(Str::random(8)));
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
