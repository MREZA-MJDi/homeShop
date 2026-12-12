@extends('admin.layout')
@section('title', 'داشبورد فروشگاه')
@section('content')
@php
    $money = fn ($value) => \App\Support\Storefront\Display::price($value);
    $count = fn ($value) => \App\Support\Storefront\Display::digits(number_format((int) $value));
@endphp

<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm text-slate-500">گزارش عملکرد فروشگاه</p>
        <h1 class="mt-1 text-2xl font-black text-slate-900">داشبورد فروش</h1>
        <p class="mt-1 text-sm text-slate-500">آمار بر اساس سفارش‌های پرداخت‌شده و بازه‌ی انتخابی</p>
    </div>
    <form method="get" class="flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-3">
        <label class="grid gap-1 text-sm text-slate-600">
            <span>از تاریخ</span>
            <input class="min-w-36 rounded-lg border-slate-300 text-sm" type="date" name="from" value="{{ $from->toDateString() }}" dir="ltr">
        </label>
        <label class="grid gap-1 text-sm text-slate-600">
            <span>تا تاریخ</span>
            <input class="min-w-36 rounded-lg border-slate-300 text-sm" type="date" name="to" value="{{ $to->toDateString() }}" dir="ltr">
        </label>
        <button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">اعمال بازه</button>
    </form>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach([
        ['label' => 'فروش پرداخت‌شده', 'value' => $money($sales), 'note' => 'مجموع سفارش‌های تسویه‌شده'],
        ['label' => 'تعداد سفارش پرداخت‌شده', 'value' => $count($paidCount), 'note' => 'در بازه‌ی انتخابی'],
        ['label' => 'میانگین مبلغ سفارش', 'value' => $money($averageOrderValue), 'note' => 'میانگین سفارش‌های پرداخت‌شده'],
        ['label' => 'سفارش‌های در انتظار', 'value' => $count($pendingOrders), 'note' => 'در انتظار بررسی یا پردازش'],
        ['label' => 'درخواست تماس باز', 'value' => $count($openCallbacks), 'note' => 'نیازمند پیگیری'],
        ['label' => 'محصولات با موجودی کم', 'value' => $count($lowStockProducts), 'note' => 'موجودی ۵ عدد یا کمتر'],
    ] as $metric)
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">{{ $metric['label'] }}</p>
            <p class="mt-3 break-words text-2xl font-black leading-tight text-slate-900">{{ $metric['value'] }}</p>
            <p class="mt-2 text-xs text-slate-400">{{ $metric['note'] }}</p>
        </section>
    @endforeach
</div>

<section class="mt-7 rounded-xl border border-slate-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="font-bold text-slate-900">روند فروش روزانه</h2>
            <p class="mt-1 text-xs text-slate-500">مقایسه‌ی مبلغ فروش هر روز در بازه‌ی انتخابی</p>
        </div>
        <span class="text-xs text-slate-500">مبالغ به تومان</span>
    </div>
    <div class="mt-5 grid gap-3">
        @forelse($chart as $point)
            <div class="grid grid-cols-[5.5rem_minmax(0,1fr)] items-center gap-3 text-xs sm:grid-cols-[6.5rem_minmax(0,1fr)_auto]">
                <span class="whitespace-nowrap text-slate-500">{{ $point['label'] }}</span>
                <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-teal-700 transition-all" style="width: {{ $maxDailySales > 0 ? min(100, ($point['amount'] / $maxDailySales) * 100) : 0 }}%"></div>
                </div>
                <span class="col-span-2 font-semibold tabular-nums text-slate-700 sm:col-span-1">{{ $money($point['amount']) }}</span>
            </div>
        @empty
            <p class="py-4 text-sm text-slate-500">در این بازه فروش پرداخت‌شده‌ای ثبت نشده است.</p>
        @endforelse
    </div>
</section>

<div class="mt-7 grid gap-5 xl:grid-cols-2">
    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold text-slate-900">محصولات پرفروش</h2>
        <p class="mt-1 text-xs text-slate-500">بر اساس تعداد فروخته‌شده در بازه‌ی انتخابی</p>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($topProducts as $product)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
                    <span class="font-medium text-slate-800">{{ $product->product_name }}</span>
                    <div class="text-left">
                        <span class="block font-semibold text-slate-800">{{ $count($product->units) }} عدد</span>
                        <span class="mt-1 block text-xs text-slate-500">{{ $money($product->revenue) }}</span>
                    </div>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">هنوز فروش پرداخت‌شده‌ای برای نمایش وجود ندارد.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold text-slate-900">آخرین سفارش‌ها</h2>
        <p class="mt-1 text-xs text-slate-500">آخرین سفارش‌های ثبت‌شده، مستقل از بازه‌ی گزارش</p>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($recentOrders as $order)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
                    <div class="min-w-0">
                        <strong class="text-slate-800">{{ $order->number }}</strong>
                        <p class="mt-1 text-xs text-slate-500">{{ $order->recipient_name }} · {{ \App\Support\Storefront\Display::jalali($order->created_at, true) }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $order->status_label }}</p>
                    </div>
                    <span class="shrink-0 font-semibold tabular-nums text-slate-800">{{ $money($order->total) }}</span>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">هنوز سفارشی ثبت نشده است.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
