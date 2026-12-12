@extends('admin.layout')
@section('title', 'جزئیات سفارش | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.orders.index') }}" class="text-sm text-teal-800">← بازگشت به سفارش‌ها</a><h1 class="mt-2 text-2xl font-black">سفارش {{ $order->number }}</h1></div>
<div class="grid gap-5 xl:grid-cols-3">
<section class="rounded-2xl border border-slate-200 bg-white p-5 xl:col-span-2"><h2 class="font-bold">اقلام سفارش</h2><div class="mt-4 divide-y divide-slate-100">@foreach($order->items as $item)<div class="flex flex-wrap justify-between gap-3 py-3 text-sm"><div><strong>{{ $item->product_name }}</strong><p class="text-slate-500">{{ $item->variant_label }} · {{ number_format($item->quantity) }} عدد</p></div><span>{{ number_format($item->line_total) }} تومان</span></div>@endforeach</div><div class="mt-4 border-t pt-4 text-sm"><p>جمع کل: <strong>{{ number_format($order->total) }} تومان</strong></p><p class="mt-2 text-slate-500">پرداخت: {{ $order->payment_status }} · روش: {{ $order->payment_method }}</p></div></section>
<section class="rounded-2xl border border-slate-200 bg-white p-5"><h2 class="font-bold">اطلاعات گیرنده</h2><div class="mt-3 space-y-2 text-sm"><p>{{ $order->recipient_name }}</p><p dir="ltr" class="text-right">{{ $order->phone }}</p><p>{{ $order->province }}، {{ $order->city }}</p><p>{{ $order->address }}</p><p>کدپستی: {{ $order->postal_code }}</p></div></section>
</div>
<form method="post" action="{{ route('admin.orders.update',$order) }}" class="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-2">@csrf @method('PATCH')
<label class="grid gap-1 text-sm font-semibold">وضعیت سفارش<select name="status" class="rounded-xl border-slate-300 font-normal">@foreach(['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'] as $key=>$label)<option value="{{ $key }}" @selected($order->status===$key)>{{ $label }}</option>@endforeach</select></label>
<label class="grid gap-1 text-sm font-semibold">کد رهگیری<input name="tracking_code" value="{{ old('tracking_code',$order->tracking_code) }}" class="rounded-xl border-slate-300 font-normal" dir="ltr"></label>
<div class="md:col-span-2"><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره تغییرات</button></div></form>
@endsection
