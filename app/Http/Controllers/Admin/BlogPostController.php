<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Support\Storefront\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.blog.index', [
            'posts' => BlogPost::query()->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.blog.form', ['post' => new BlogPost()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request);
        $data['cover_path'] = $request->file('cover')?->store('blog', 'public');
        unset($data['cover']);
        BlogPost::query()->create($data);

        return redirect()->route('admin.blog.index')->with('success', 'مقاله ثبت شد.');
    }

    public function edit(BlogPost $post): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.blog.form', compact('post'));
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $this->validatedData($request, $post);
        if ($request->hasFile('cover')) {
            if ($post->cover_path) {
                Storage::disk('public')->delete($post->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('blog', 'public');
        }
        unset($data['cover']);
        $post->update($data);

        return redirect()->route('admin.blog.index')->with('success', 'مقاله به‌روزرسانی شد.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($post->cover_path) {
            Storage::disk('public')->delete($post->cover_path);
        }
        $post->delete();

        return back()->with('success', 'مقاله حذف شد.');
    }

    private function validatedData(Request $request, ?BlogPost $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:240', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'body_html' => ['required', 'string', 'max:100000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $slug = Str::slug((string) ($data['slug'] ?? ''));
        $data['slug'] = $slug !== '' ? $slug : ($post?->slug ?: 'article-'.Str::lower(Str::random(8)));
        $data['body_html'] = HtmlSanitizer::clean($data['body_html'] ?? null);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? $post?->published_at ?? now()) : null;

        return $data;
    }
}
