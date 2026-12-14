@extends('admin.layout')
@section('title', $method->exists ? 'ویرایش روش ارسال' : 'روش ارسال جدید')
@section('content')
<div class="mb-6"><a href="{{ route('admin.shipping.index') }}" class="text-sm text-teal-800">← بازگشت به روش‌های ارسال</a><h1 class="mt-2 text-2xl font-black">{{ $method->exists ? 'ویرایش روش ارسال' : 'تعریف روش ارسال' }}</h1></div>
<form method="post" action="{{ $method->exists ? route('admin.shipping.update',$method) : route('admin.shipping.store') }}" class="grid gap-5 border border-slate-200 bg-white p-6 md:grid-cols-2">@csrf @if($method->exists) @method('PUT') @endif
<label class="grid gap-2 text-sm font-bold">عنوان روش ارسال<input name="name" required maxlength="140" value="{{ old('name',$method->name) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">هزینه ارسال (تومان)<input type="number" min="0" name="price" required value="{{ old('price',$method->price ?? 0) }}" class="border-slate-300 p-3 font-normal"><small class="font-normal text-slate-500">برای ارسال رایگان مقدار صفر وارد کن.</small></label>
<label class="grid gap-2 text-sm font-bold md:col-span-2">توضیحات و زمان تقریبی<textarea name="description" rows="3" maxlength="500" class="border-slate-300 p-3 font-normal">{{ old('description',$method->description) }}</textarea></label>
<label class="grid gap-2 text-sm font-bold">ترتیب نمایش<input type="number" min="0" max="65535" name="sort_order" required value="{{ old('sort_order',$method->sort_order ?? 0) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$method->is_active ?? true))> این روش در Checkout قابل انتخاب باشد</label>
<div class="md:col-span-2"><button class="bg-teal-800 px-7 py-3 font-bold text-white">ذخیره روش ارسال</button></div>
</form>
@endsection
