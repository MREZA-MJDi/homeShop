<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Services\Storefront\CartService;
use App\Services\Storefront\CheckoutService;
use App\Support\Storefront\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cart)
    {
        $cartItems = $cart->items();
        if (count($cartItems) === 0) {
            return redirect()->route('storefront.cart.index')->with('error', 'برای ادامه، ابتدا محصولی به سبد خرید اضافه کن.');
        }

        $shippingMethods = ShippingMethod::query()->active()->get();
        $selectedShipping = $shippingMethods->first();
        $summary = $cart->summary();
        $summary['shipping'] = (int) ($selectedShipping?->price ?? 0);
        $summary['shipping_label'] = $selectedShipping?->price_label ?? 'روش ارسال هنوز تنظیم نشده است';
        $summary['total'] = max(0, $summary['subtotal'] - $summary['discount']) + $summary['shipping'];

        $paymentMethods = collect(config('storefront.payment_methods', []))->filter(fn ($method) => (bool) ($method['enabled'] ?? false))->values();
        $addresses = Auth::check() ? CustomerAddress::query()->where('user_id', Auth::id())->orderByDesc('is_default')->latest()->get() : collect();

        return view('storefront.checkout.index', [
            'cartItems' => $cartItems,
            'cartSummary' => $summary,
            'addresses' => $addresses,
            'shippingMethods' => $shippingMethods,
            'paymentMethods' => $paymentMethods,
            'provinces' => config('storefront.provinces', []),
        ]);
    }

    public function store(Request $request, CheckoutService $checkout, CartService $cart)
    {
        $request->merge(['phone' => PhoneNumber::normalize((string) $request->input('phone'))]);
        $hasSavedAddresses = $request->user() ? CustomerAddress::query()->where('user_id', $request->user()->id)->exists() : false;
        $rules = [
            'address_id' => ['nullable', 'integer'],
            'shipping_method_id' => ['required', 'integer', 'exists:shipping_methods,id'],
            'payment_method' => ['required', 'string', 'max:40'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
        ];

        if (!$hasSavedAddresses || !$request->filled('address_id')) {
            $rules += [
                'recipient_name' => ['required', 'string', 'max:160'],
                'phone' => ['required', 'string', 'max:24', 'regex:/^09\d{9}$/'],
                'province' => ['required', 'string', 'max:100', 'in:'.implode(',', config('storefront.provinces', []))],
                'city' => ['required', 'string', 'max:100'],
                'address' => ['required', 'string', 'max:2000'],
                'postal_code' => ['required', 'string', 'max:20'],
                'unit' => ['nullable', 'string', 'max:60'],
            ];
        }

        $data = $request->validate($rules);
        $order = $checkout->place($data, $request->user()?->id);
        $cart->clear();
        session()->put('avand_last_order_number', $order->number);

        return redirect()->route('storefront.checkout.success', $order->number)
            ->with('success', 'سفارش با موفقیت ثبت شد.');
    }

    public function success(string $orderNumber): View
    {
        $order = Order::query()->where('number', $orderNumber)->firstOrFail();
        $isOwner = Auth::check() && $order->user_id === Auth::id();
        $isCurrentSession = session('avand_last_order_number') === $order->number;
        abort_unless($isOwner || $isCurrentSession, 404);

        return view('storefront.cart.success', ['orderNumber' => $order->number, 'order' => $order]);
    }
}
