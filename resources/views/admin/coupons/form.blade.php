@extends('admin.layout')
@section('title', $coupon->exists ? 'ویرایش کد تخفیف' : 'ساخت کد تخفیف')
@section('content')
<div class="mb-6"><a href="{{ route('admin.coupons.index') }}" class="text-sm text-teal-800">← بازگشت به کدهای تخفیف</a><h1 class="mt-2 text-2xl font-black">{{ $coupon->exists ? 'ویرایش کد تخفیف' : 'تعریف کمپین جدید' }}</h1><p class="mt-2 text-sm text-slate-500">محدودیت‌ها را دقیق تنظیم کن؛ سفارش‌های قبلی با تغییر این کد بازنویسی نمی‌شوند.</p></div>
<form method="post" action="{{ $coupon->exists ? route('admin.coupons.update',$coupon) : route('admin.coupons.store') }}" class="grid gap-5 border border-slate-200 bg-white p-6 md:grid-cols-2">@csrf @if($coupon->exists) @method('PUT') @endif
<label class="grid gap-2 text-sm font-bold">کد تخفیف<input name="code" required maxlength="60" dir="ltr" value="{{ old('code',$coupon->code) }}" class="border-slate-300 p-3 font-normal uppercase"></label>
<label class="grid gap-2 text-sm font-bold">نوع تخفیف<select name="type" class="border-slate-300 p-3 font-normal"><option value="percent" @selected(old('type',$coupon->type)==='percent')>درصدی</option><option value="fixed" @selected(old('type',$coupon->type)==='fixed')>مبلغ ثابت</option></select></label>
<label class="grid gap-2 text-sm font-bold">مقدار تخفیف<input type="number" min="1" name="value" required value="{{ old('value',$coupon->value) }}" class="border-slate-300 p-3 font-normal"><small class="font-normal text-slate-500">در تخفیف درصدی عددی بین ۱ تا ۱۰۰ وارد کن.</small></label>
<label class="grid gap-2 text-sm font-bold">حداقل مبلغ سفارش (تومان)<input type="number" min="0" name="minimum_order" required value="{{ old('minimum_order',$coupon->minimum_order ?? 0) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">سقف مبلغ تخفیف (تومان)<input type="number" min="1" name="maximum_discount" value="{{ old('maximum_discount',$coupon->maximum_discount) }}" class="border-slate-300 p-3 font-normal"><small class="font-normal text-slate-500">برای مبلغ ثابت می‌توانی خالی بگذاری.</small></label>
<label class="grid gap-2 text-sm font-bold">سقف تعداد استفاده<input type="number" min="1" name="usage_limit" value="{{ old('usage_limit',$coupon->usage_limit) }}" class="border-slate-300 p-3 font-normal"><small class="font-normal text-slate-500">خالی = بدون محدودیت تعداد.</small></label>
<label class="grid gap-2 text-sm font-bold">شروع اعتبار<input type="datetime-local" name="starts_at" value="{{ old('starts_at',$coupon->starts_at?->format('Y-m-d\TH:i')) }}" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="grid gap-2 text-sm font-bold">پایان اعتبار<input type="datetime-local" name="expires_at" value="{{ old('expires_at',$coupon->expires_at?->format('Y-m-d\TH:i')) }}" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="flex items-center gap-2 text-sm md:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$coupon->is_active ?? true))> کد تخفیف فعال باشد</label>
<div class="md:col-span-2"><button class="bg-teal-800 px-7 py-3 font-bold text-white">{{ $coupon->exists ? 'ذخیره تغییرات' : 'ساخت کد تخفیف' }}</button></div>
</form>
@endsection
