<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.shipping.index', [
            'methods' => ShippingMethod::query()->orderBy('sort_order')->orderBy('id')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.shipping.form', ['method' => new ShippingMethod()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        ShippingMethod::query()->create($this->validatedData($request));

        return redirect()->route('admin.shipping.index')->with('success', 'روش ارسال ثبت شد.');
    }

    public function edit(ShippingMethod $shippingMethod): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.shipping.form', ['method' => $shippingMethod]);
    }

    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $this->authorizeStoreAdmin();
        $shippingMethod->update($this->validatedData($request));

        return redirect()->route('admin.shipping.index')->with('success', 'روش ارسال به‌روزرسانی شد.');
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        if ($shippingMethod->orders()->exists()) {
            $shippingMethod->update(['is_active' => false]);
            return back()->with('success', 'این روش در سفارش‌های قبلی استفاده شده؛ به‌جای حذف، غیرفعال شد.');
        }

        $shippingMethod->delete();

        return back()->with('success', 'روش ارسال حذف شد.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
