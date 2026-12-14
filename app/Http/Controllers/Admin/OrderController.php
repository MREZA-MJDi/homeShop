<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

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
            ->when($request->filled('payment_status'), fn ($query) => $query->where('payment_status', $request->input('payment_status')))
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
            'payment_status' => ['required', Rule::in([
                Order::PAYMENT_UNPAID,
                Order::PAYMENT_PAID,
                Order::PAYMENT_REFUNDED,
            ])],
            'tracking_code' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;
            $newStatus = $data['status'];
            $newPayment = $data['payment_status'];

            $allowedNextStatuses = match ($oldStatus) {
                Order::STATUS_PENDING => [Order::STATUS_PENDING, Order::STATUS_PROCESSING, Order::STATUS_CANCELLED],
                Order::STATUS_PROCESSING => [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_CANCELLED],
                Order::STATUS_SHIPPED => [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED],
                Order::STATUS_DELIVERED => [Order::STATUS_DELIVERED],
                Order::STATUS_CANCELLED => [Order::STATUS_CANCELLED],
                default => [],
            };
            if (!in_array($newStatus, $allowedNextStatuses, true)) {
                throw ValidationException::withMessages(['status' => 'این تغییر وضعیت با گردش کار سفارش سازگار نیست.']);
            }

            if ($oldStatus === Order::STATUS_CANCELLED && $newStatus !== Order::STATUS_CANCELLED) {
                throw ValidationException::withMessages(['status' => 'سفارش لغوشده قابل فعال‌سازی مجدد نیست؛ برای خرید دوباره باید سفارش جدید ثبت شود.']);
            }

            if ($oldStatus === Order::STATUS_SHIPPED && $newStatus === Order::STATUS_CANCELLED) {
                throw ValidationException::withMessages(['status' => 'سفارش ارسال‌شده را نمی‌توان مستقیماً لغو کرد؛ ابتدا فرایند مرجوعی را پیگیری کنید.']);
            }

            if ($oldStatus === Order::STATUS_DELIVERED && $newStatus !== Order::STATUS_DELIVERED) {
                throw ValidationException::withMessages(['status' => 'وضعیت سفارش تحویل‌شده از این بخش قابل بازگشت نیست.']);
            }

            if ($locked->payment_status === Order::PAYMENT_PAID && $newPayment === Order::PAYMENT_UNPAID) {
                throw ValidationException::withMessages(['payment_status' => 'وضعیت پرداخت‌شده قابل بازگشت به پرداخت‌نشده نیست.']);
            }
            if ($locked->payment_status === Order::PAYMENT_REFUNDED && $newPayment !== Order::PAYMENT_REFUNDED) {
                throw ValidationException::withMessages(['payment_status' => 'وضعیت بازپرداخت‌شده قابل بازگشت نیست.']);
            }
            if ($newPayment === Order::PAYMENT_REFUNDED && $locked->payment_status !== Order::PAYMENT_PAID) {
                throw ValidationException::withMessages(['payment_status' => 'فقط پرداختی که قبلاً ثبت شده باشد می‌تواند به‌عنوان مستردشده ثبت شود.']);
            }

            if ($newStatus === Order::STATUS_CANCELLED && $locked->payment_status === Order::PAYMENT_PAID && $newPayment !== Order::PAYMENT_REFUNDED) {
                throw ValidationException::withMessages(['payment_status' => 'پیش از لغو سفارش پرداخت‌شده، بازپرداخت واقعی وجه را انجام و وضعیت مستردشده را ثبت کن.']);
            }
            if ($newStatus === Order::STATUS_CANCELLED && $newPayment === Order::PAYMENT_PAID) {
                throw ValidationException::withMessages(['payment_status' => 'برای لغو سفارش، وضعیت پرداخت نباید پرداخت‌شده باقی بماند. اگر وجه واقعاً بازگردانده شده، وضعیت مستردشده را انتخاب کنید.']);
            }

            if ($oldStatus !== Order::STATUS_CANCELLED && $newStatus === Order::STATUS_CANCELLED) {
                $locked->load('items');
                foreach ($locked->items as $item) {
                    if (!$item->product_id) {
                        continue;
                    }
                    $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();
                    if ($product) {
                        $variants = $product->variants ?? [];
                        if ($item->variant_id) {
                            foreach ($variants as &$storedVariant) {
                                if ((string) data_get($storedVariant, 'id') === (string) $item->variant_id && array_key_exists('stock', $storedVariant)) {
                                    $storedVariant['stock'] = (int) $storedVariant['stock'] + $item->quantity;
                                    break;
                                }
                            }
                            unset($storedVariant);
                        }
                        $product->stock = (int) $product->stock + $item->quantity;
                        $product->variants = $variants;
                        $product->save();
                    }
                }

                if ($locked->coupon_code) {
                    $coupon = Coupon::query()->where('code', $locked->coupon_code)->lockForUpdate()->first();
                    if ($coupon && $coupon->used_count > 0) {
                        $coupon->decrement('used_count');
                    }
                }
            }

            $locked->fill([
                'status' => $newStatus,
                'payment_status' => $newPayment,
                'tracking_code' => $data['tracking_code'] ?? null,
            ])->save();
        }, attempts: 3);

        return back()->with('success', 'وضعیت سفارش، پرداخت و اطلاعات ارسال ذخیره شد.');
    }
}
