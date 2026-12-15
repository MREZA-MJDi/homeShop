@extends('admin.layout')
@section('title', 'دسته‌بندی | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.categories.index') }}" class="text-sm text-teal-800">← بازگشت</a><h1 class="mt-2 text-2xl font-black">{{ $category->exists ? 'ویرایش دسته‌بندی' : 'دسته‌بندی جدید' }}</h1></div>
<form method="post" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-2">@csrf @if($category->exists) @method('PUT') @endif
<label class="grid gap-1 text-sm font-semibold">نام دسته‌بندی<input name="name" required value="{{ old('name',$category->name) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">نامک<input name="slug" value="{{ old('slug',$category->slug) }}" class="rounded-xl border-slate-300 font-normal" dir="ltr"></label>
<label class="grid gap-1 text-sm font-semibold">دسته‌بندی والد<select name="parent_id" class="rounded-xl border-slate-300 font-normal"><option value="">بدون والد</option>@foreach($parents as $parent)<option value="{{ $parent->id }}" @selected(old('parent_id',$category->parent_id)==$parent->id)>{{ $parent->name }}</option>@endforeach</select></label>
<label class="grid gap-1 text-sm font-semibold">آیکون (شناسه)<input name="icon" value="{{ old('icon',$category->icon) }}" class="rounded-xl border-slate-300 font-normal" dir="ltr"></label>
<label class="grid gap-1 text-sm font-semibold">ترتیب نمایش<input type="number" min="0" name="sort_order" value="{{ old('sort_order',$category->sort_order ?? 0) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$category->is_active ?? true))> فعال باشد</label>
<label class="grid gap-1 text-sm font-semibold md:col-span-2">توضیحات<textarea name="description" rows="4" class="rounded-xl border-slate-300 font-normal">{{ old('description',$category->description) }}</textarea></label>
<div class="grid gap-4 border-t border-slate-200 pt-4 md:col-span-2 md:grid-cols-2"><label class="grid gap-1 text-sm font-semibold">عنوان SEO<input name="seo_title" maxlength="180" value="{{ old('seo_title',$category->seo_title) }}" class="rounded-xl border-slate-300 p-3 font-normal"></label><label class="grid gap-1 text-sm font-semibold">توضیحات SEO<textarea name="seo_description" maxlength="320" rows="2" class="rounded-xl border-slate-300 p-3 font-normal">{{ old('seo_description',$category->seo_description) }}</textarea></label></div>
<label class="grid gap-1 text-sm font-semibold md:col-span-2">تصویر دسته‌بندی<input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="border border-slate-300 p-2 font-normal">@if($category->image_path)<img src="{{ asset('storage/'.$category->image_path) }}" alt="تصویر دسته‌بندی" class="mt-2 h-28 w-28 object-cover">@endif</label>
<div class="md:col-span-2"><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره دسته‌بندی</button></div></form>
@endsection
