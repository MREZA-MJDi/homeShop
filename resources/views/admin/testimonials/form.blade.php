@extends('admin.layout')
@section('title',$testimonial->exists ? 'ویرایش دیدگاه' : 'ثبت دیدگاه')
@section('content')
<div class="mb-6"><a href="{{ route('admin.testimonials.index') }}" class="text-sm text-teal-800">← بازگشت به دیدگاه‌ها</a><h1 class="mt-2 text-2xl font-black">{{ $testimonial->exists ? 'ویرایش دیدگاه' : 'ثبت تجربه مشتری' }}</h1><p class="mt-2 text-xs text-slate-500">فقط نظر واقعی مشتری را با رضایت او منتشر کن؛ دیدگاه نمونه را به‌عنوان تجربه واقعی معرفی نکن.</p></div>
<form method="post" action="{{ $testimonial->exists ? route('admin.testimonials.update',$testimonial) : route('admin.testimonials.store') }}" class="grid gap-4 border border-slate-200 bg-white p-6 md:grid-cols-2">@csrf @if($testimonial->exists) @method('PUT') @endif
<label class="grid gap-2 text-sm font-bold">نام مشتری<input name="customer_name" required maxlength="140" value="{{ old('customer_name',$testimonial->customer_name) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">عنوان سفارش یا زمینه دیدگاه<input name="customer_label" maxlength="180" value="{{ old('customer_label',$testimonial->customer_label) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold md:col-span-2">متن دیدگاه<textarea name="body" required maxlength="1500" rows="4" class="border-slate-300 p-3 font-normal">{{ old('body',$testimonial->body) }}</textarea></label>
<label class="grid gap-2 text-sm font-bold">امتیاز<select name="rating" class="border-slate-300 p-3 font-normal">@for($rating=5;$rating>=1;$rating--)<option value="{{ $rating }}" @selected(old('rating',$testimonial->rating ?? 5)==$rating)>{{ $rating }} از ۵</option>@endfor</select></label>
<label class="grid gap-2 text-sm font-bold">ترتیب نمایش<input type="number" min="0" name="sort_order" required value="{{ old('sort_order',$testimonial->sort_order ?? 0) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="flex items-center gap-2 text-sm md:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$testimonial->is_active ?? true))> این دیدگاه در صفحه اصلی نمایش داده شود</label>
<div class="md:col-span-2"><button class="bg-teal-800 px-7 py-3 font-bold text-white">ذخیره دیدگاه</button></div>
</form>
@endsection
