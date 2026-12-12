<?php
namespace App\Http\Controllers\Storefront;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\StorePage;
use Illuminate\View\View;
class ContentController extends Controller
{
    public function about(): View { return $this->page('about', 'storefront.pages.about'); }
    public function shipping(): View { return $this->page('shipping', 'storefront.pages.shipping'); }
    public function returns(): View { return $this->page('returns', 'storefront.pages.returns'); }
    public function terms(): View { return $this->page('terms', 'storefront.pages.policy'); }
    public function privacy(): View { return $this->page('privacy', 'storefront.pages.policy'); }
    public function faq(): View
    {
        $faqs = Faq::query()->active()->get();
        return view('storefront.pages.faq', compact('faqs'));
    }
    public function show(string $slug): View
    {
        $page = StorePage::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('storefront.pages.content', compact('page'));
    }
    private function page(string $slug, string $view): View
    {
        $page = StorePage::query()->where('slug', $slug)->where('is_published', true)->first();
        abort_unless($page, 404);
        return view($view, compact('page'));
    }
}
