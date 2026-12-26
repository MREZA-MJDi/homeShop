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
            'cod_enabled' => ['nullable', 'boolean'],
            'manual_transfer_enabled' => ['nullable', 'boolean'],
            'manual_transfer_instructions' => ['nullable', 'string', 'max:1600'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:180'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'telegram_url' => ['nullable', 'url', 'max:255'],
            'enamad_enabled' => ['nullable', 'boolean'],
            'enamad_id' => ['nullable', 'required_if:enamad_enabled,1', 'string', 'regex:/\A[0-9]{1,32}\z/'],
            'enamad_code' => ['nullable', 'required_if:enamad_enabled,1', 'string', 'regex:/\A[A-Za-z0-9_-]{1,160}\z/'],
        ], [
            'enamad_id.required_if' => 'برای فعال‌سازی اینماد، شناسه نماد را وارد کنید.',
            'enamad_id.regex' => 'شناسه اینماد باید فقط شامل عدد باشد.',
            'enamad_code.required_if' => 'برای فعال‌سازی اینماد، کد رسمی دریافتی را وارد کنید.',
            'enamad_code.regex' => 'فرمت کد اینماد معتبر نیست.',
        ]);

        $data['seo_index_enabled'] = $request->boolean('seo_index_enabled') ? '1' : '0';
        $data['cod_enabled'] = $request->boolean('cod_enabled') ? '1' : '0';
        $data['manual_transfer_enabled'] = $request->boolean('manual_transfer_enabled') ? '1' : '0';
        $data['enamad_enabled'] = $request->boolean('enamad_enabled') ? '1' : '0';

        $keyMap = [
            'cod_enabled' => 'payment_cod_enabled',
            'manual_transfer_enabled' => 'payment_manual_transfer_enabled',
            'manual_transfer_instructions' => 'payment_manual_transfer_instructions',
        ];

        foreach ($data as $key => $value) {
            StoreSetting::put($keyMap[$key] ?? $key, $value);
        }

        return back()->with('success', 'تنظیمات فروشگاه، هویت، ارتباط، پرداخت، اینماد و سئو ذخیره شد.');
    }
}
