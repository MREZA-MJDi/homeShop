<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Admin\\Concerns\\AuthorizesStoreAdmin;
use App\\Http\\Controllers\\Controller;
use App\\Models\\Order;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;
use Illuminate\\View\\View;

class OrderController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(Request $request): View
    {
        $this->authorizeStoreAdmin();

        $orders = Order::query()
            ->withCount('items')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($q) use ($request) {
                $term = trim((string) $request->input('q'));
                $q->where('number', 'like', "%{$term}%")
                    ->orWhere('recipient_name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorizeStoreAdmin();
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])],
            'tracking_code' => ['nullable', 'string', 'max:100'],
        ]);

        $order->update($data);

        return back()->with('success', 'وضعیت و اطلاعات ارسال سفارش به‌روزرسانی شد.');
    }
}
