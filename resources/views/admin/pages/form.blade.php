@extends('admin.layout')
@section('title','مدیریت صفحه | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.pages.index') }}" class="text-sm text-teal-800">← بازگشت به صفحات</a><h1 class="mt-2 text-2xl font-black">{{ $page->exists ? 'ویرایش صفحه' : 'صفحه جدید' }}</h1></div>
<form method="post" action="{{ $page->exists ? route('admin.pages.update',$page) : route('admin.pages.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5">@csrf @if($page->exists) @method('PUT') @endif
<div class="grid gap-4 md:grid-cols-2"><label class="grid gap-1 text-sm font-semibold">عنوان<input required name="title" value="{{ old('title',$page->title) }}" class="rounded-xl border-slate-300 font-normal"></label><label class="grid gap-1 text-sm font-semibold">نامک لاتین<input required name="slug" value="{{ old('slug',$page->slug) }}" dir="ltr" class="rounded-xl border-slate-300 font-normal"></label></div>
<label class="grid gap-1 text-sm font-semibold">خلاصه<textarea name="excerpt" rows="2" class="rounded-xl border-slate-300 font-normal">{{ old('excerpt',$page->excerpt) }}</textarea></label>
<label class="grid gap-1 text-sm font-semibold">متن صفحه (HTML)<textarea name="body_html" rows="14" dir="auto" class="rounded-xl border-slate-300 font-mono text-sm font-normal">{{ old('body_html',$page->body_html) }}</textarea></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$page->is_published ?? false))> صفحه منتشر شود</label>
<div><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره صفحه</button></div></form>
@endsection