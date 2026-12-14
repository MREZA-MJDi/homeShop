<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    use AuthorizesStoreAdmin;

    public function edit(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.settings.edit', [
            'settings' => StoreSetting::query()->pluck('value', 'key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $request->validate([
            'seo_title' => ['required', 'string', 'max:180'],
            'seo_description' => ['required', 'string', 'max:320'],
            'seo_index_enabled' => ['nullable', 'boolean'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:180'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'telegram_url' => ['nullable', 'url', 'max:255'],
        ]);

        $data['seo_index_enabled'] = $request->boolean('seo_index_enabled') ? '1' : '0';

        foreach ($data as $key => $value) {
            StoreSetting::put($key, $value);
        }

        return back()->with('success', 'تنظیمات فروشگاه و سئو ذخیره شد.');
    }
}
