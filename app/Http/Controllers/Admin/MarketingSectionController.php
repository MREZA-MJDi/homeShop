<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\StorefrontSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class MarketingSectionController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.marketing.sections', [
            'sections' => StorefrontSection::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, StorefrontSection $section): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:180'],
            'title' => ['nullable', 'string', 'max:240'],
            'description' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
            'content_json' => ['nullable', 'string', 'max:20000'],
            'headline_emphasis' => ['nullable', 'string', 'max:180'],
            'primary_label' => ['nullable', 'string', 'max:100'],
            'secondary_label' => ['nullable', 'string', 'max:100'],
            'button' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:240'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $content = $section->content ?? [];
        if (filled($data['content_json'] ?? null)) {
            try {
                $content = json_decode($data['content_json'], true, 32, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                throw ValidationException::withMessages([
                    'content_json' => 'ساختار محتوای تکمیلی JSON معتبر نیست.',
                ]);
            }

            if (!is_array($content)) {
                throw ValidationException::withMessages([
                    'content_json' => 'محتوای تکمیلی باید یک شیء یا آرایه JSON باشد.',
                ]);
            }
        }

        foreach (['headline_emphasis', 'primary_label', 'secondary_label', 'button', 'note'] as $contentKey) {
            if (array_key_exists($contentKey, $data)) {
                if (filled($data[$contentKey])) {
                    $content[$contentKey] = trim($data[$contentKey]);
                } else {
                    unset($content[$contentKey]);
                }
            }
        }

        $oldImage = data_get($section->content, 'image');
        if ($request->hasFile('image')) {
            $content['image'] = $request->file('image')->store('storefront/sections', 'public');
        }

        $section->fill([
            'eyebrow' => $data['eyebrow'] ?? null,
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
            'content' => $content,
        ])->save();
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with('success', 'تغییرات بخش ذخیره شد.');
    }
}
