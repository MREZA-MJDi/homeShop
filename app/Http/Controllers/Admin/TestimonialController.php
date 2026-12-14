<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\StorefrontTestimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.testimonials.index', [
            'testimonials' => StorefrontTestimonial::query()->orderBy('sort_order')->latest('id')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.testimonials.form', ['testimonial' => new StorefrontTestimonial()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        StorefrontTestimonial::query()->create($this->validatedData($request) + ['is_demo' => false]);

        return redirect()->route('admin.testimonials.index')->with('success', 'دیدگاه ثبت شد.');
    }

    public function edit(StorefrontTestimonial $testimonial): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, StorefrontTestimonial $testimonial): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $testimonial->update($this->validatedData($request) + ['is_demo' => false]);

        return redirect()->route('admin.testimonials.index')->with('success', 'دیدگاه به‌روزرسانی شد.');
    }

    public function destroy(StorefrontTestimonial $testimonial): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $testimonial->delete();

        return back()->with('success', 'دیدگاه حذف شد.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:140'],
            'customer_label' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:1500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
