@extends('admin.layout')
@section('title', 'مدیریت محتوای صفحه اصلی')
@section('content')
<div class="mb-7"><p class="text-sm text-slate-500">بدون نیاز به ویرایش کد</p><h1 class="mt-1 text-2xl font-black">بخش‌های صفحه اصلی</h1><p class="mt-2 text-sm text-slate-600">عنوان، توضیح، ترتیب و وضعیت نمایش هر بخش را کنترل کنید. ساختار JSON برای تنظیمات اختصاصی همان بخش است.</p></div>
<div class="grid gap-5">
@forelse($sections as $section)
    <form method="post" action="{{ route('admin.marketing.sections.update', $section) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf @method('PATCH')
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div><p class="text-xs text-slate-500">{{ $section->section_key }}</p><h2 class="font-bold">{{ $section->title ?: 'بخش بدون عنوان' }}</h2></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($section->is_active)> نمایش این بخش</label>
        </div>
        <div class="grid gap-3 md:grid-cols-2">
            <label class="grid gap-1 text-sm">متن بالای عنوان<input name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">عنوان<input name="title" value="{{ old('title', $section->title) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm md:col-span-2">توضیحات<textarea name="description" rows="2" class="rounded-lg border-slate-300">{{ old('description', $section->description) }}</textarea></label>
            <label class="grid gap-1 text-sm">ترتیب نمایش<input type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm md:col-span-2">تنظیمات تکمیلی (JSON)<textarea dir="ltr" name="content_json" rows="5" class="rounded-lg border-slate-300 font-mono text-xs">{{ old('content_json', json_encode($section->content, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) }}</textarea></label>
        </div>
        <div class="mt-4 flex justify-end"><button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-bold text-white">ذخیره بخش</button></div>
    </form>
@empty
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">هنوز بخشی برای صفحه اصلی تعریف نشده است.</div>
@endforelse
</div>
@endsection
