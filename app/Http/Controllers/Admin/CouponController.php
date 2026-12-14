<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CouponController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.coupons.index', [
            'coupons' => Coupon::query()->latest()->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.coupons.form', ['coupon' => new Coupon()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        Coupon::query()->create($this->validatedData($request));

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف ساخته شد.');
    }

    public function edit(Coupon $coupon): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $coupon->update($this->validatedData($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف به‌روزرسانی شد.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($coupon->used_count > 0) {
            $coupon->update(['is_active' => false]);
            return back()->with('success', 'این کد قبلاً در سفارش‌ها استفاده شده؛ به‌جای حذف، غیرفعال شد.');
        }

        $coupon->delete();

        return back()->with('success', 'کد تخفیف حذف شد.');
    }

    private function validatedData(Request $request, ?Coupon $coupon = null): array
    {
        $request->merge(['code' => mb_strtoupper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:60', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'integer', 'min:1'],
            'minimum_order' => ['required', 'integer', 'min:0'],
            'maximum_discount' => ['nullable', 'integer', 'min:1'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($data['type'] === 'percent' && $data['value'] > 100) {
            throw ValidationException::withMessages(['value' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.']);
        }

        if ($coupon && isset($data['usage_limit']) && $data['usage_limit'] < $coupon->used_count) {
            throw ValidationException::withMessages(['usage_limit' => 'سقف استفاده نمی‌تواند کمتر از تعداد استفاده‌شده باشد.']);
        }

        $data['code'] = mb_strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
