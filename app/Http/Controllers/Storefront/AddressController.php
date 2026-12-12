<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Support\Storefront\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = CustomerAddress::query()->where('user_id', $request->user()->id)->orderByDesc('is_default')->latest()->get();
        return view('storefront.account.addresses.index', compact('addresses'));
    }

    public function create(): View
    {
        return view('storefront.account.addresses.form', ['address' => null, 'provinces' => config('storefront.provinces', [])]);
    }

    public function edit(Request $request, int $addressId): View
    {
        $address = CustomerAddress::query()->where('user_id', $request->user()->id)->findOrFail($addressId);
        return view('storefront.account.addresses.form', ['address' => $address, 'provinces' => config('storefront.provinces', [])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $makeDefault = (bool) ($data['is_default'] ?? false);
        unset($data['is_default']);
        if ($makeDefault || !CustomerAddress::query()->where('user_id', $request->user()->id)->exists()) {
            CustomerAddress::query()->where('user_id', $request->user()->id)->update(['is_default' => false]);
            $makeDefault = true;
        }
        $data['is_default'] = $makeDefault;
        CustomerAddress::query()->create($data);
        return redirect()->route('storefront.account.addresses.index')->with('success', 'نشانی جدید ذخیره شد.');
    }

    public function update(Request $request, int $addressId)
    {
        $address = CustomerAddress::query()->where('user_id', $request->user()->id)->findOrFail($addressId);
        $data = $this->validated($request);
        $makeDefault = (bool) ($data['is_default'] ?? false);
        unset($data['is_default']);
        if ($makeDefault) {
            CustomerAddress::query()->where('user_id', $request->user()->id)->where('id', '!=', $address->id)->update(['is_default' => false]);
        }
        $data['is_default'] = $makeDefault;
        $address->update($data);
        return redirect()->route('storefront.account.addresses.index')->with('success', 'نشانی به‌روزرسانی شد.');
    }

    public function destroy(Request $request, int $addressId)
    {
        $address = CustomerAddress::query()->where('user_id', $request->user()->id)->findOrFail($addressId);
        $wasDefault = $address->is_default;
        $address->delete();
        if ($wasDefault) {
            CustomerAddress::query()->where('user_id', $request->user()->id)->latest()->first()?->update(['is_default' => true]);
        }
        return back()->with('success', 'نشانی حذف شد.');
    }

    private function validated(Request $request): array
    {
        $request->merge(['phone' => PhoneNumber::normalize((string) $request->input('phone'))]);
        return $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'recipient_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^09\d{9}$/'],
            'province' => ['required', 'string', 'max:100', 'in:'.implode(',', config('storefront.provinces', []))],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:2000'],
            'postal_code' => ['required', 'string', 'max:20'],
            'unit' => ['nullable', 'string', 'max:60'],
            'is_default' => ['nullable', 'boolean'],
        ]);
    }
}
