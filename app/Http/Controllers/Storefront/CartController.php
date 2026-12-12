<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Storefront\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        return view('storefront.cart.index', [
            'cartItems' => $cart->items(),
            'cartSummary' => $cart->summary(),
        ]);
    }

    public function store(Request $request, CartService $cart)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'variant_id' => ['nullable', 'string', 'max:100'],
        ]);
        $product = Product::query()->published()->findOrFail($data['product_id']);
        $cart->add($product, (int) ($data['quantity'] ?? 1), $data['variant_id'] ?? null);

        return back()->with('success', 'محصول به سبد خرید اضافه شد.');
    }

    public function update(Request $request, string $itemId, CartService $cart)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart->update($itemId, (int) $data['quantity']);
        return back()->with('success', 'تعداد کالا به‌روزرسانی شد.');
    }

    public function destroy(string $itemId, CartService $cart)
    {
        $cart->remove($itemId);
        return back()->with('success', 'کالا از سبد خرید حذف شد.');
    }

    public function coupon(Request $request, CartService $cart)
    {
        $data = $request->validate(['coupon_code' => ['required', 'string', 'max:60']]);
        $cart->applyCoupon($data['coupon_code']);
        return back()->with('success', 'کد تخفیف با موفقیت اعمال شد.');
    }
}
