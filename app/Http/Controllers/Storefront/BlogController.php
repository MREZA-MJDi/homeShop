<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $articles = BlogPost::query()->published()->latest('published_at')->paginate((int) config('storefront.pagination.articles', 9));
        $articles->through(fn (BlogPost $post) => $this->present($post));
        return view('storefront.blog.index', compact('articles'));
    }

    public function show(string $slug): View
    {
        $model = BlogPost::query()->published()->where('slug', $slug)->firstOrFail();
        $article = $this->present($model);
        return view('storefront.blog.show', compact('article'));
    }

    private function present(BlogPost $post): array
    {
        $cover = $post->cover_path;
        if ($cover && !str_starts_with($cover, 'http')) {
            $cover = Storage::disk('public')->url($cover);
        }
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'body_html' => $post->body_html,
            'cover_url' => $cover,
            'published_at_label' => $post->published_at_label,
        ];
    }
}
