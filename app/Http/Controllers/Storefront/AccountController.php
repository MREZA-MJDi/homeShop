<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Storefront\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $recentOrders = Order::query()->where('user_id', $user->id)->latest()->limit(5)->get();
        $stats = [
            'orders_count' => Order::query()->where('user_id', $user->id)->count(),
            'processing_count' => Order::query()->where('user_id', $user->id)->whereIn('status', ['pending', 'processing', 'shipped'])->count(),
            'wishlist_count' => count(session('avand_storefront_wishlist', [])),
        ];
        return view('storefront.account.index', ['user' => $user, 'recentOrders' => $recentOrders, 'accountStats' => $stats]);
    }

    public function orders(Request $request): View
    {
        $orders = Order::query()->where('user_id', $request->user()->id)->latest()->paginate(12);
        return view('storefront.account.orders.index', compact('orders'));
    }

    public function order(Request $request, int $orderId): View
    {
        $order = Order::query()->with('items')->where('user_id', $request->user()->id)->findOrFail($orderId);
        $order->setAttribute('shipping_address', implode('، ', array_filter([$order->province, $order->city, $order->address, $order->unit, 'کدپستی '.$order->postal_code])));
        return view('storefront.account.orders.show', compact('order'));
    }

    public function editProfile(Request $request): View
    {
        return view('storefront.account.profile.edit', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $request->merge(['phone' => PhoneNumber::normalize((string) $request->input('phone'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^09\d{9}$/', 'unique:users,phone,'.$user->id],
            'email' => ['nullable', 'email', 'max:190', 'unique:users,email,'.$user->id],
        ]);
        $emailChanged = mb_strtolower((string) $user->email) !== mb_strtolower((string) ($data['email'] ?? ''));
        $user->forceFill([
            'name' => trim($data['name']),
            'phone' => $data['phone'],
            'email' => isset($data['email']) ? mb_strtolower($data['email']) : null,
            'email_verified_at' => $emailChanged ? null : $user->email_verified_at,
        ])->save();
        return back()->with('success', 'اطلاعات حساب به‌روزرسانی شد.');
    }
}
