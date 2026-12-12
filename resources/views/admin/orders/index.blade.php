@extends('admin.layout')
@section('title', 'سفارش‌ها | رزهوم')
@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">فروش و ارسال</p><h1 class="mt-1 text-2xl font-black">سفارش‌ها</h1></div>
<form method="get" class="mb-5 flex flex-wrap gap-2"><input name="q" value="{{ request('q') }}" placeholder="شماره سفارش، نام یا تلفن" class="min-w-0 flex-1 rounded-xl border-slate-300"><select name="status" class="rounded-xl border-slate-300"><option value="">همه وضعیت‌ها</option>@foreach(['pending'=>'در انتظار','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select><button class="rounded-xl border border-slate-300 px-4">فیلتر</button></form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full min-w-[760px] text-right text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">سفارش</th><th class="p-4">مشتری</th><th class="p-4">مبلغ</th><th class="p-4">پرداخت</th><th class="p-4">وضعیت</th><th class="p-4">جزئیات</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($orders as $order)<tr><td class="p-4 font-bold">{{ $order->number }}<div class="text-xs font-normal text-slate-500">{{ $order->created_at?->format('Y/m/d H:i') }}</div></td><td class="p-4">{{ $order->recipient_name }}<div class="text-xs text-slate-500">{{ $order->phone }}</div></td><td class="p-4">{{ number_format($order->total) }} تومان</td><td class="p-4">{{ $order->payment_status }}</td><td class="p-4">{{ $order->status_label }}</td><td class="p-4"><a class="font-semibold text-teal-800" href="{{ route('admin.orders.show',$order) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">سفارشی پیدا نشد.</td></tr>@endforelse
</tbody></table></div><div class="mt-5">{{ $orders->links() }}</div>
@endsection
