@extends('admin.layout')
@section('title', 'داشبورد فروشگاه')
@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm text-slate-500">مدیریت ساده و سریع</p><h1 class="mt-1 text-2xl font-black">نمای کلی فروشگاه</h1></div>
    <form method="get" class="flex flex-wrap items-end gap-2 text-sm">
        <label class="grid gap-1">از تاریخ<input class="rounded-lg border-slate-300" type="date" name="from" value="{{ $from->toDateString() }}"></label>
        <label class="grid gap-1">تا تاریخ<input class="rounded-lg border-slate-300" type="date" name="to" value="{{ $to->toDateString() }}"></label>
        <button class="rounded-lg bg-slate-900 px-4 py-2 text-white">اعمال بازه</button>
    </form>
</div>
@php($money = fn ($value) => \App\Support\Storefront\Display::price($value))
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['فروش پرداخت‌شده', $money($sales)],
        ['سفارش‌های پرداخت‌شده', number_format($paidCount)],
        ['میانگین مبلغ سفارش', $money($averageOrderValue)],
        ['سفارش‌های در انتظار', number_format($pendingOrders)],
        ['درخواست تماس باز', number_format($openCallbacks)],
        ['محصولات با موجودی کم', number_format($lowStockProducts)],
    ] as [$label, $value])
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-3 break-words text-xl font-black">{{ $value }}</p>
        </section>
    @endforeach
</div>
<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5">
    <h2 class="font-bold">روند فروش روزانه</h2>
    <div class="mt-5 grid gap-3">
        @forelse($chart as $point)
            <div class="grid grid-cols-[3.5rem_1fr_auto] items-center gap-3 text-xs">
                <span class="text-slate-500">{{ \App\Support\Storefront\Display::digits($point['label']) }}</span>
                <div class="h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-teal-700" style="width: {{ $sales > 0 ? min(100, ($point['amount'] / $sales) * 100 * count($chart)) : 0 }}%"></div></div>
                <span class="font-medium">{{ $money($point['amount']) }}</span>
            </div>
        @empty <p class="text-sm text-slate-500">در این بازه فروش پرداخت‌شده‌ای ثبت نشده است.</p> @endforelse
    </div>
</section>
<div class="mt-7 grid gap-5 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">محصولات پرفروش</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($topProducts as $product)
                <div class="flex items-center justify-between gap-3 py-3 text-sm"><span>{{ $product->product_name }}</span><span class="text-slate-500">{{ \App\Support\Storefront\Display::digits($product->units) }} عدد</span></div>
            @empty <p class="py-4 text-sm text-slate-500">هنوز داده‌ای برای این بازه وجود ندارد.</p> @endforelse
        </div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-bold">آخرین سفارش‌ها</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($recentOrders as $order)
                <div class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                    <div><strong>{{ $order->number }}</strong><p class="mt-1 text-xs text-slate-500">{{ $order->recipient_name }} · {{ \App\Support\Storefront\Display::jalali($order->created_at, true) }}</p></div>
                    <span>{{ $money($order->total) }}</span>
                </div>
            @empty <p class="py-4 text-sm text-slate-500">سفارشی ثبت نشده است.</p> @endforelse
        </div>
    </section>
</div>
@endsection
