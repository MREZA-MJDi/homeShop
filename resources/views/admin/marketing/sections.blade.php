@extends('admin.layout')
@section('title', 'مدیریت محتوای صفحه اصلی')
@section('content')
<div class="mb-7"><p class="text-sm text-slate-500">بدون نیاز به ویرایش کد</p><h1 class="mt-1 text-2xl font-black">بخش‌های صفحه اصلی</h1><p class="mt-2 text-sm text-slate-600">عنوان، توضیح، ترتیب و وضعیت نمایش هر بخش را کنترل کنید. ساختار JSON برای تنظیمات اختصاصی همان بخش است.</p></div>
<div class="grid gap-5">
@forelse($sections as $section)
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.marketing.sections.update', $section) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf @method('PATCH')
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div><p class="text-xs text-slate-500">{{ $section->section_key }}</p><h2 class="font-bold">{{ $section->title ?: 'بخش بدون عنوان' }}</h2></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($section->is_active)> نمایش این بخش</label>
        </div>
        <div class="grid gap-3 md:grid-cols-2">
            <label class="grid gap-1 text-sm">متن بالای عنوان<input name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">عنوان<input name="title" value="{{ old('title', $section->title) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm md:col-span-2">توضیحات<textarea name="description" rows="2" class="rounded-lg border-slate-300">{{ old('description', $section->description) }}</textarea></label>
            <label class="grid gap-1 text-sm">عبارت تأکیدی<input name="headline_emphasis" value="{{ old('headline_emphasis', data_get($section->content,'headline_emphasis')) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">متن دکمه اصلی<input name="primary_label" value="{{ old('primary_label', data_get($section->content,'primary_label')) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">متن دکمه دوم<input name="secondary_label" value="{{ old('secondary_label', data_get($section->content,'secondary_label')) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">متن دکمه / لینک<input name="button" value="{{ old('button', data_get($section->content,'button')) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm md:col-span-2">یادداشت کوتاه<input name="note" value="{{ old('note', data_get($section->content,'note')) }}" class="rounded-lg border-slate-300"></label>
            <label class="grid gap-1 text-sm">ترتیب نمایش<input type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" class="rounded-lg border-slate-300"></label>
            @if($section->section_key === 'hero')
            <label class="grid gap-2 text-sm font-bold md:col-span-2">تصویر اصلی Hero<input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="border border-slate-300 p-3 font-normal">@if(data_get($section->content,'image'))<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(data_get($section->content,'image')) }}" alt="تصویر اصلی صفحه" class="mt-2 h-48 w-full object-cover object-center">@endif<small class="font-normal text-slate-500">تصویر افقی با کیفیت مناسب انتخاب کن؛ حداکثر ۵ مگابایت.</small></label>
            @endif
            <div class="md:col-span-2">
                <details class="border border-slate-200 bg-stone-50 p-3">
                    <summary class="cursor-pointer text-sm font-bold text-slate-700">تنظیمات پیشرفته این بخش (JSON)</summary>
                    <p class="my-2 text-xs text-slate-500">برای بخش‌هایی مانند کارت‌های کمپین، مراحل داستان و آیتم‌های اعتماد. اگر با JSON آشنا نیستی، فیلدهای ساده بالا را تغییر بده.</p>
                    <textarea dir="ltr" name="content_json" rows="7" class="w-full border-slate-300 font-mono text-xs">{{ old('content_json', json_encode($section->content, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) }}</textarea>
                </details>
            </div>
        </div>
        <div class="mt-4 flex justify-end"><button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-bold text-white">ذخیره بخش</button></div>
    </form>
@empty
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">هنوز بخشی برای صفحه اصلی تعریف نشده است.</div>
@endforelse
</div>
@endsection
