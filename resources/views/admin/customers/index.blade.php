@extends('admin.layout')
@section('title','مشتریان | رزهوم')
@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">مدیریت ارتباط با خریداران</p><h1 class="mt-1 text-2xl font-black">مشتریان</h1></div>
<form method="get" class="mb-5 flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="نام، ایمیل یا شماره موبایل" class="min-w-0 flex-1 rounded-xl border-slate-300"><button class="rounded-xl border border-slate-300 px-4">جستجو</button></form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full min-w-[760px] text-right text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">مشتری</th><th class="p-4">تماس</th><th class="p-4">تعداد سفارش</th><th class="p-4">مجموع سفارش‌ها</th><th class="p-4">عضویت</th><th class="p-4">جزئیات</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($customers as $customer)<tr><td class="p-4 font-bold">{{ $customer->name }}</td><td class="p-4"><div>{{ $customer->email ?: '—' }}</div><div class="mt-1 text-xs text-slate-500" dir="ltr">{{ $customer->phone ?: '—' }}</div></td><td class="p-4">{{ number_format($customer->orders_count) }}</td><td class="p-4">{{ number_format($customer->orders_sum_total ?? 0) }} تومان</td><td class="p-4">{{ \App\Support\Storefront\Display::jalali($customer->created_at) }}</td><td class="p-4"><a class="font-semibold text-teal-800" href="{{ route('admin.customers.show',$customer) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">مشتری‌ای پیدا نشد.</td></tr>@endforelse
</tbody></table></div><div class="mt-5">{{ $customers->links() }}</div>
@endsection