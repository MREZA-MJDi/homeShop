@extends('admin.layout')
@section('title','جزئیات سفارش | رزهوم')
@section('content')
<div class="admin-page-heading">
    <div><span class="admin-eyebrow">سفارش / {{ $order->number }}</span><h1>جزئیات سفارش</h1><p>ثبت وضعیت پرداخت و کنترل آماده‌سازی، ارسال و تحویل.</p></div>
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-teal-800">بازگشت به سفارش‌ها ←</a>
</div>
<div class="grid gap-5 xl:grid-cols-3">
    <section class="border border-slate-200 bg-white p-5 xl:col-span-2">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div><span class="text-xs text-slate-500">مبلغ نهایی</span><h2 class="mt-1 text-2xl font-black text-teal-900">{{ \App\Support\Storefront\Display::price($order->total) }}</h2></div>
            <div class="text-left text-xs text-slate-500">{{ \App\Support\Storefront\Display::jalali($order->created_at,true) }}<div class="mt-1">{{ $order->status_label }}</div></div>
        </div>
        <div class="mt-5 divide-y divide-slate-100 border-y border-slate-100">
            @foreach($order->items as $item)
                <div class="flex flex-wrap justify-between gap-3 py-4 text-sm">
                    <div><strong>{{ $item->product_name }}</strong><p class="mt-1 text-xs text-slate-500">{{ $item->variant_label ?: 'بدون تنوع' }} · {{ \App\Support\Storefront\Display::digits($item->quantity) }} عدد · {{ $item->product_sku ?: 'بدون SKU' }}</p></div>
                    <div class="text-left"><strong>{{ \App\Support\Storefront\Display::price($item->line_total) }}</strong><p class="mt-1 text-xs text-slate-500">هر عدد {{ \App\Support\Storefront\Display::price($item->unit_price) }}</p></div>
                </div>
            @endforeach
        </div>
        <dl class="mt-4 grid gap-2 text-sm">
            <div class="flex justify-between"><dt class="text-slate-500">جمع محصولات</dt><dd>{{ \App\Support\Storefront\Display::price($order->subtotal) }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">تخفیف {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</dt><dd>{{ \App\Support\Storefront\Display::price($order->discount_total) }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">هزینه ارسال · {{ $order->shipping_method_name }}</dt><dd>{{ \App\Support\Storefront\Display::price($order->shipping_cost) }}</dd></div>
            <div class="flex justify-between border-t border-slate-200 pt-3 font-black"><dt>مبلغ نهایی</dt><dd>{{ \App\Support\Storefront\Display::price($order->total) }}</dd></div>
        </dl>
    </section>
    <section class="border border-slate-200 bg-white p-5">
        <h2 class="font-black">اطلاعات گیرنده</h2>
        <p class="mt-2 text-xs text-slate-500">روش پرداخت: {{ $order->payment_method === 'manual_transfer' ? 'واریز بانکی و تأیید دستی' : 'پرداخت هنگام تحویل' }} · {{ $order->payment_status_label }}</p>
        @if($order->payment_instructions)
            <div class="mt-3 border border-slate-200 bg-stone-50 p-3 text-xs leading-7">{{ $order->payment_instructions }}</div>
        @endif
        <div class="mt-4 space-y-3 text-sm">
            <p class="font-bold">{{ $order->recipient_name }}</p>
            <p dir="ltr" class="text-right">{{ $order->phone }}</p>
            <p>{{ $order->province }}، {{ $order->city }}</p>
            <p class="leading-8">{{ $order->address }}</p>
            <p>کدپستی: {{ $order->postal_code }}</p>
            @if($order->unit)
                <p>واحد: {{ $order->unit }}</p>
            @endif
            @if($order->customer_note)
                <div class="border-t border-slate-200 pt-3"><span class="text-xs text-slate-500">یادداشت مشتری</span><p class="mt-1">{{ $order->customer_note }}</p></div>
            @endif
        </div>
    </section>
</div>
<form method="post" action="{{ route('admin.orders.update',$order) }}" class="mt-5 grid gap-4 border border-slate-200 bg-white p-5 md:grid-cols-2">
    @csrf
    @method('PATCH')
    <div class="md:col-span-2"><h2 class="font-black">گردش کار سفارش</h2><p class="mt-1 text-xs text-slate-500">تغییر وضعیت پرداخت فقط ثبت مدیریتی است و به درگاه بانکی متصل نیست. وضعیت «مستردشده» را فقط پس از بازگرداندن واقعی وجه انتخاب کن.</p></div>
    <label class="grid gap-2 text-sm font-bold">وضعیت سفارش
        <select name="status" required class="border-slate-300 p-3 font-normal">
            @foreach(['pending'=>'در انتظار بررسی','processing'=>'در حال آماده‌سازی','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'] as $key=>$label)
                <option value="{{ $key }}" @selected($order->status===$key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-2 text-sm font-bold">وضعیت پرداخت
        <select name="payment_status" required class="border-slate-300 p-3 font-normal">
            <option value="unpaid" @selected($order->payment_status==='unpaid')>پرداخت‌نشده</option>
            <option value="paid" @selected($order->payment_status==='paid')>پرداخت‌شده</option>
            <option value="refunded" @selected($order->payment_status==='refunded')>مستردشده (بازپرداخت انجام شده)</option>
        </select>
    </label>
    <label class="grid gap-2 text-sm font-bold md:col-span-2">کد رهگیری مرسوله
        <input name="tracking_code" value="{{ old('tracking_code',$order->tracking_code) }}" maxlength="100" class="border-slate-300 p-3 font-normal" dir="ltr" placeholder="کد رهگیری شرکت حمل‌ونقل">
    </label>
    <div class="md:col-span-2"><button class="bg-teal-800 px-7 py-3 font-bold text-white">ثبت تغییرات سفارش</button></div>
</form>
@endsection
