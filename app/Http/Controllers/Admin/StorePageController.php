<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\StorePage;
use App\Support\Storefront\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StorePageController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.pages.index', ['pages' => StorePage::query()->orderBy('title')->paginate(25)]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.pages.form', ['page' => new StorePage()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        StorePage::query()->create($this->validatedData($request));

        return redirect()->route('admin.pages.index')->with('success', 'صفحه جدید ساخته شد.');
    }

    public function edit(StorePage $page): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, StorePage $page): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $page->update($this->validatedData($request, $page));

        return redirect()->route('admin.pages.index')->with('success', 'صفحه به‌روزرسانی شد.');
    }

    public function destroy(StorePage $page): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if (in_array($page->slug, ['about', 'shipping', 'returns', 'privacy', 'terms'], true)) {
            return back()->withErrors(['page' => 'صفحات پایه فروشگاه از این بخش قابل حذف نیستند.']);
        }

        $page->delete();

        return back()->with('success', 'صفحه حذف شد.');
    }

    private function validatedData(Request $request, ?StorePage $page = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('store_pages', 'slug')->ignore($page?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'body_html' => ['nullable', 'string', 'max:100000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['slug']);
        $data['body_html'] = HtmlSanitizer::clean($data['body_html'] ?? null);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
