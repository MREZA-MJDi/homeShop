@extends('layouts.storefront')
@section('title','تأیید ایمیل | رزهوم')
@section('content')
<section class="av-page-body"><div class="av-container"><div class="av-surface mx-auto max-w-xl p-6 text-center md:p-10">
<div class="mx-auto mb-5 grid h-14 w-14 place-items-center rounded-2xl bg-teal-50 text-teal-800"><x-storefront.icon name="mail" size="26"/></div>
<h1 class="text-2xl font-black">تأیید نشانی ایمیل</h1>
<p class="mt-3 text-sm leading-8 text-slate-600">برای تکمیل تأیید حساب، روی لینکی که به نشانی ایمیل <strong dir="ltr">{{ auth()->user()->email }}</strong> فرستاده شده کلیک کنید.</p>
@if(session('success'))<p class="mt-4 text-sm text-emerald-700">{{ session('success') }}</p>@endif
<form method="post" action="{{ route('verification.send') }}" class="mt-6">@csrf<button class="av-btn av-btn-primary">ارسال دوباره لینک تأیید</button></form>
</div></div></section>
@endsection
