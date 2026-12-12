@extends('admin.layout')
@section('title','ویرایش مقاله | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.blog.index') }}" class="text-sm text-teal-800">← بازگشت به مجله</a><h1 class="mt-2 text-2xl font-black">{{ $post->exists ? 'ویرایش مقاله' : 'مقاله جدید' }}</h1></div>
<form method="post" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog.update',$post) : route('admin.blog.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5">@csrf @if($post->exists) @method('PUT') @endif
<div class="grid gap-4 md:grid-cols-2"><label class="grid gap-1 text-sm font-semibold">عنوان<input required name="title" value="{{ old('title',$post->title) }}" class="rounded-xl border-slate-300 font-normal"></label><label class="grid gap-1 text-sm font-semibold">نامک (لاتین)<input name="slug" value="{{ old('slug',$post->slug) }}" dir="ltr" class="rounded-xl border-slate-300 font-normal"></label></div>
<label class="grid gap-1 text-sm font-semibold">خلاصه<textarea name="excerpt" rows="2" class="rounded-xl border-slate-300 font-normal">{{ old('excerpt',$post->excerpt) }}</textarea></label>
<label class="grid gap-1 text-sm font-semibold">متن مقاله (HTML)<textarea required name="body_html" rows="14" dir="auto" class="rounded-xl border-slate-300 font-mono text-sm font-normal">{{ old('body_html',$post->body_html) }}</textarea><span class="text-xs font-normal text-slate-500">HTML فقط برای مدیران مورد اعتماد؛ محتوای ارسالی در سایت نمایش داده می‌شود.</span></label>
<label class="grid gap-1 text-sm font-semibold">تصویر جلد<input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="rounded-xl border border-slate-300 p-2 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">زمان انتشار<input type="datetime-local" name="published_at" value="{{ old('published_at',$post->published_at?->format('Y-m-d\TH:i')) }}" class="max-w-sm rounded-xl border-slate-300 font-normal"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$post->is_published ?? false))> مقاله منتشر شود</label>
<div><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره مقاله</button></div></form>
@endsection