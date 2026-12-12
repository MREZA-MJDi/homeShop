@extends('admin.layout')
@section('title', $product->exists ? 'ویرایش محصول | رزهوم' : 'محصول جدید | رزهوم')
@section('content')
<div class="mb-6"><a href="{{ route('admin.products.index') }}" class="text-sm text-teal-800">← بازگشت به محصولات</a><h1 class="mt-2 text-2xl font-black">{{ $product->exists ? 'ویرایش محصول' : 'افزودن محصول' }}</h1></div>
<form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 md:grid-cols-2">
@csrf @if($product->exists) @method('PUT') @endif
<label class="grid gap-1 text-sm font-semibold">نام محصول<input name="name" required value="{{ old('name',$product->name) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">نامک (Slug)<input name="slug" value="{{ old('slug',$product->slug) }}" class="rounded-xl border-slate-300 font-normal" dir="ltr"></label>
<label class="grid gap-1 text-sm font-semibold">کد محصول (SKU)<input name="sku" value="{{ old('sku',$product->sku) }}" class="rounded-xl border-slate-300 font-normal" dir="ltr"></label>
<label class="grid gap-1 text-sm font-semibold">دسته‌بندی<select name="category_id" class="rounded-xl border-slate-300 font-normal"><option value="">بدون دسته‌بندی</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
<label class="grid gap-1 text-sm font-semibold">برند<select name="brand_id" class="rounded-xl border-slate-300 font-normal"><option value="">بدون برند</option>@foreach($brands as $brand)<option value="{{ $brand->id }}" @selected(old('brand_id',$product->brand_id)==$brand->id)>{{ $brand->name }}</option>@endforeach</select></label>
<label class="grid gap-1 text-sm font-semibold">قیمت (تومان)<input type="number" min="0" name="price" required value="{{ old('price',$product->price) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">قیمت قبل از تخفیف<input type="number" min="0" name="compare_at_price" value="{{ old('compare_at_price',$product->compare_at_price) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">موجودی انبار<input type="number" min="0" name="stock" required value="{{ old('stock',$product->stock ?? 0) }}" class="rounded-xl border-slate-300 font-normal"></label>
<label class="grid gap-1 text-sm font-semibold">تصویر اصلی<input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="rounded-xl border border-slate-300 p-2 font-normal">@if($product->image_path)<span class="text-xs text-slate-500">تصویر فعلی: {{ $product->image_path }}</span>@endif</label>
<label class="grid gap-1 text-sm font-semibold md:col-span-2">توضیح کوتاه<textarea name="short_description" rows="2" class="rounded-xl border-slate-300 font-normal">{{ old('short_description',$product->short_description) }}</textarea></label>
<label class="grid gap-1 text-sm font-semibold md:col-span-2">توضیحات کامل (HTML)<textarea name="description_html" rows="6" class="rounded-xl border-slate-300 font-normal" dir="auto">{{ old('description_html',$product->description_html) }}</textarea><span class="text-xs font-normal text-slate-500">محتوای HTML فقط توسط مدیر مورد اعتماد وارد شود.</span></label>
<div class="flex flex-wrap gap-6 md:col-span-2"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active ?? true))> انتشار محصول</label><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured ?? false))> محصول ویژه</label></div>
<div class="md:col-span-2"><button class="rounded-xl bg-teal-800 px-6 py-3 font-bold text-white">ذخیره محصول</button></div>
</form>
@endsection
