@extends('admin.layout')
@section('title','مدیریت برند | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.brands.index') }}" class="text-sm text-teal-800">← بازگشت به برندها</a><h1 class="mt-2 text-2xl font-black">{{ $brand->exists ? 'ویرایش برند' : 'برند جدید' }}</h1></div>
<form method="post" enctype="multipart/form-data" action="{{ $brand->exists ? route('admin.brands.update',$brand) : route('admin.brands.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-2">@csrf @if($brand->exists) @method('PUT') @endif
<label class="grid gap-1 text-sm font-semibold">نام برند<input required name="name" value="{{ old('name',$brand->name) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">نامک (لاتین)<input required name="slug" value="{{ old('slug',$brand->slug) }}" dir="ltr" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold md:col-span-2">توضیحات<textarea name="description" rows="3" class="rounded-xl border-slate-300 font-normal">{{ old('description',$brand->description) }}</textarea></label>
<label class="grid gap-1 text-sm font-semibold">لوگو<input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="rounded-xl border border-slate-300 p-2 font-normal">@if($brand->logo_path)<img src="{{ asset('storage/'.$brand->logo_path) }}" alt="لوگوی برند" class="mt-2 h-20 w-20 object-contain">@endif</label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$brand->is_active ?? true))> برند فعال باشد</label>
<div class="md:col-span-2"><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره برند</button></div></form>
@endsection