@extends('admin.layout')
@section('title', $product->exists ? 'ویرایش محصول | رزهوم' : 'محصول جدید | رزهوم')
@section('content')
<div class="admin-page-heading"><div><span class="admin-eyebrow">کاتالوگ / محصول</span><h1>{{ $product->exists ? 'ویرایش محصول' : 'افزودن محصول جدید' }}</h1><p>اطلاعات پایه، رسانه، تنوع و مشخصات را در یک فرم مدیریت کن.</p></div><a href="{{ route('admin.products.index') }}" class="text-sm font-bold text-teal-800">بازگشت به محصولات ←</a></div>
<form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" class="grid gap-5">@csrf @if($product->exists) @method('PUT') @endif
<section class="grid gap-4 border border-slate-200 bg-white p-5 md:grid-cols-2"><div class="md:col-span-2"><h2 class="font-black">اطلاعات محصول</h2><p class="mt-1 text-xs text-slate-500">نام و شناسه محصول در فروشگاه و سفارش‌ها نمایش داده می‌شوند.</p></div>
<label class="grid gap-2 text-sm font-bold">نام محصول<input name="name" required maxlength="220" value="{{ old('name',$product->name) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">نامک (Slug)<input name="slug" value="{{ old('slug',$product->slug) }}" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="grid gap-2 text-sm font-bold">کد محصول (SKU)<input name="sku" value="{{ old('sku',$product->sku) }}" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="grid gap-2 text-sm font-bold">دسته‌بندی<select name="category_id" class="border-slate-300 p-3 font-normal"><option value="">بدون دسته‌بندی</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
<label class="grid gap-2 text-sm font-bold">برند<select name="brand_id" class="border-slate-300 p-3 font-normal"><option value="">بدون برند</option>@foreach($brands as $brand)<option value="{{ $brand->id }}" @selected(old('brand_id',$product->brand_id)==$brand->id)>{{ $brand->name }}</option>@endforeach</select></label>
<label class="grid gap-2 text-sm font-bold">قیمت فروش (تومان)<input type="number" min="0" name="price" required value="{{ old('price',$product->price) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">قیمت قبل از تخفیف<input type="number" min="0" name="compare_at_price" value="{{ old('compare_at_price',$product->compare_at_price) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">موجودی انبار<input type="number" min="0" name="stock" required value="{{ old('stock',$product->stock ?? 0) }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold md:col-span-2">معرفی کوتاه<textarea name="short_description" rows="2" class="border-slate-300 p-3 font-normal">{{ old('short_description',$product->short_description) }}</textarea></label>
</section>
<section class="grid gap-4 border border-slate-200 bg-white p-5 md:grid-cols-2"><div class="md:col-span-2"><h2 class="font-black">تصاویر محصول</h2><p class="mt-1 text-xs text-slate-500">تصویر اصلی و حداکثر ۸ تصویر گالری با فرمت JPG، PNG یا WebP؛ هر تصویر حداکثر ۵ مگابایت.</p></div>
<div class="grid content-start gap-3"><label class="grid gap-2 text-sm font-bold">تصویر اصلی<input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview-input class="border border-slate-300 p-3 font-normal"></label><div class="flex min-h-44 items-center justify-center border border-dashed border-slate-300 bg-stone-50 p-3">@if($product->image_path)<img data-main-preview src="{{ asset('storage/'.$product->image_path) }}" alt="تصویر اصلی محصول" class="max-h-52 max-w-full object-contain">@else<img data-main-preview alt="پیش‌نمایش تصویر" class="hidden max-h-52 max-w-full object-contain"><span data-main-placeholder class="text-xs text-slate-400">پیش‌نمایش تصویر اصلی</span>@endif</div></div>
<div class="grid content-start gap-3"><label class="grid gap-2 text-sm font-bold">افزودن به گالری<input type="file" name="gallery_images[]" accept="image/jpeg,image/png,image/webp" multiple class="border border-slate-300 p-3 font-normal"><small class="font-normal text-slate-500">برای هر محصول حداکثر ۸ تصویر نگه‌داری می‌شود.</small></label>
@if(count((array) ($product->gallery ?? [])))<div class="grid grid-cols-2 gap-3">@foreach($product->gallery as $image)<label class="relative border border-slate-200 bg-stone-50 p-2 text-xs"><img src="{{ asset('storage/'.$image) }}" alt="تصویر گالری" class="mb-2 aspect-square w-full object-contain"><span class="flex items-center gap-2"><input type="checkbox" name="remove_gallery[]" value="{{ $image }}"> حذف تصویر</span></label>@endforeach</div>@else<div class="border border-dashed border-slate-300 p-5 text-xs text-slate-400">هنوز تصویری در گالری ثبت نشده است.</div>@endif</div>
</section>
<section class="grid gap-4 border border-slate-200 bg-white p-5"><div><h2 class="font-black">جزئیات قابل نمایش</h2><p class="mt-1 text-xs text-slate-500">هر ویژگی را در یک خط بنویس. برای تنوع و مشخصات از JSON استفاده کن؛ نمونه‌ها در راهنمای هر فیلد آمده‌اند.</p></div>
<label class="grid gap-2 text-sm font-bold">نکات برجسته<textarea name="highlights_text" rows="4" class="border-slate-300 p-3 font-normal" placeholder="ساختار مقاوم&#10;قابل شست‌وشو">{{ old('highlights_text',implode("\n",(array) ($product->highlights ?? []))) }}</textarea></label>
<div class="grid gap-3">
    <div class="flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-sm font-bold">تنوع‌های محصول</h3><p class="mt-1 text-xs font-normal text-slate-500">برای هر گزینه، شناسه و عنوان را وارد کن؛ موجودی و قیمت اختصاصی اختیاری است.</p></div><button type="button" data-add-variant class="border border-slate-300 px-4 py-2 text-xs font-bold">افزودن تنوع +</button></div>
    <div data-variant-list class="grid gap-3">
        @foreach((array) ($product->variants ?? []) as $variant)
            <div data-variant-row class="grid gap-3 border border-slate-200 bg-stone-50 p-3 md:grid-cols-5">
                <label class="grid gap-1 text-xs">شناسه<input data-variant-id value="{{ data_get($variant,'id') }}" class="border-slate-300 p-2 text-sm font-normal" dir="ltr"></label>
                <label class="grid gap-1 text-xs">عنوان<input data-variant-label value="{{ data_get($variant,'label') }}" class="border-slate-300 p-2 text-sm font-normal"></label>
                <label class="grid gap-1 text-xs">موجودی<input data-variant-stock type="number" min="0" value="{{ data_get($variant,'stock') }}" class="border-slate-300 p-2 text-sm font-normal"></label>
                <label class="grid gap-1 text-xs">قیمت اختصاصی<input data-variant-price type="number" min="0" value="{{ data_get($variant,'price') }}" class="border-slate-300 p-2 text-sm font-normal"></label>
                <div class="flex items-end"><button type="button" data-remove-variant class="w-full border border-rose-200 px-3 py-2 text-xs text-rose-700">حذف تنوع</button></div>
            </div>
        @endforeach
    </div>
    <input type="hidden" name="variants_json" data-variants-json value="{{ old('variants_json',json_encode($product->variants ?? [],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) }}">
    <small class="text-xs font-normal text-slate-500">اگر برای همه تنوع‌ها موجودی ثبت کنی، موجودی کل محصول از جمع آن‌ها محاسبه می‌شود.</small>
</div>
<div class="grid gap-3 border-t border-slate-200 pt-4">
    <div class="flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-sm font-bold">مشخصات فنی</h3><p class="mt-1 text-xs font-normal text-slate-500">ویژگی‌ها را به شکل عنوان و مقدار اضافه کن.</p></div><button type="button" data-add-spec class="border border-slate-300 px-4 py-2 text-xs font-bold">افزودن مشخصه +</button></div>
    <div data-spec-list class="grid gap-3">
        @foreach((array) ($product->specifications ?? []) as $specification)
            <div data-spec-row class="grid gap-3 border border-slate-200 bg-stone-50 p-3 md:grid-cols-3">
                <label class="grid gap-1 text-xs">عنوان مشخصه<input data-spec-label value="{{ data_get($specification,'label') }}" class="border-slate-300 p-2 text-sm font-normal"></label>
                <label class="grid gap-1 text-xs">مقدار<input data-spec-value value="{{ data_get($specification,'value') }}" class="border-slate-300 p-2 text-sm font-normal"></label>
                <div class="flex items-end"><button type="button" data-remove-spec class="w-full border border-rose-200 px-3 py-2 text-xs text-rose-700">حذف مشخصه</button></div>
            </div>
        @endforeach
    </div>
    <input type="hidden" name="specifications_json" data-specifications-json value="{{ old('specifications_json',json_encode($product->specifications ?? [],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) }}">
</div>
<div class="grid gap-4 border-t border-slate-200 pt-4 md:grid-cols-2"><label class="grid gap-2 text-sm font-bold">عنوان SEO<input name="seo_title" maxlength="180" value="{{ old('seo_title',$product->seo_title) }}" class="border-slate-300 p-3 font-normal"></label><label class="grid gap-2 text-sm font-bold">توضیحات SEO<textarea name="seo_description" maxlength="320" rows="2" class="border-slate-300 p-3 font-normal">{{ old('seo_description',$product->seo_description) }}</textarea></label></div>
<label class="grid gap-2 text-sm font-bold">توضیحات کامل<textarea name="description_html" rows="8" class="border-slate-300 p-3 font-normal" dir="auto">{{ old('description_html',$product->description_html) }}</textarea><small class="font-normal text-slate-500">HTML مجاز به‌صورت خودکار پاک‌سازی می‌شود؛ اسکریپت و ویژگی‌های اجرایی حذف خواهند شد.</small></label>
<div class="flex flex-wrap gap-6 border-t border-slate-200 pt-4"><label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active ?? true))> انتشار محصول</label><label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured ?? false))> محصول ویژه</label></div>
</section>
<div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.products.index') }}" class="border border-slate-300 px-6 py-3 text-sm">انصراف</a><button class="bg-teal-800 px-8 py-3 text-sm font-bold text-white">{{ $product->exists ? 'ذخیره تغییرات' : 'ثبت محصول' }}</button></div>
</form>
@endsection
@push('scripts')
<script>
document.addEventListener('change', function (event) {
    if (!event.target.matches('[data-image-preview-input]')) return;
    const file = event.target.files?.[0];
    const preview = document.querySelector('[data-main-preview]');
    const placeholder = document.querySelector('[data-main-placeholder]');
    if (!file || !preview) return;
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
    placeholder?.classList.add('hidden');
});
</script>

<script>
(function () {
    const form = document.querySelector('form[enctype="multipart/form-data"]');
    if (!form) return;
    const variantList = form.querySelector('[data-variant-list]');
    const specList = form.querySelector('[data-spec-list]');
    const variantJson = form.querySelector('[data-variants-json]');
    const specJson = form.querySelector('[data-specifications-json]');

    const field = (labelText, dataKey, type, placeholder) => {
        const label = document.createElement('label');
        label.className = 'grid gap-1 text-xs';
        const title = document.createElement('span');
        title.textContent = labelText;
        const input = document.createElement('input');
        input.type = type;
        input.min = type === 'number' ? '0' : '';
        input.placeholder = placeholder || '';
        input.dataset[dataKey] = '';
        input.className = 'border-slate-300 p-2 text-sm font-normal';
        label.append(title, input);
        return label;
    };

    const removeButton = (selector, label) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'flex items-end';
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset[selector] = '';
        button.className = 'w-full border border-rose-200 px-3 py-2 text-xs text-rose-700';
        button.textContent = label;
        wrapper.append(button);
        return wrapper;
    };

    const addVariant = () => {
        const row = document.createElement('div');
        row.dataset.variantRow = '';
        row.className = 'grid gap-3 border border-slate-200 bg-stone-50 p-3 md:grid-cols-5';
        row.append(
            field('شناسه', 'variantId', 'text', 'مثلاً black'),
            field('عنوان', 'variantLabel', 'text', 'مثلاً مشکی'),
            field('موجودی', 'variantStock', 'number', 'اختیاری'),
            field('قیمت اختصاصی', 'variantPrice', 'number', 'اختیاری'),
            removeButton('removeVariant', 'حذف تنوع')
        );
        variantList.append(row);
    };

    const addSpec = () => {
        const row = document.createElement('div');
        row.dataset.specRow = '';
        row.className = 'grid gap-3 border border-slate-200 bg-stone-50 p-3 md:grid-cols-3';
        row.append(
            field('عنوان مشخصه', 'specLabel', 'text', 'مثلاً جنس'),
            field('مقدار', 'specValue', 'text', 'مثلاً استیل'),
            removeButton('removeSpec', 'حذف مشخصه')
        );
        specList.append(row);
    };

    form.querySelector('[data-add-variant]')?.addEventListener('click', addVariant);
    form.querySelector('[data-add-spec]')?.addEventListener('click', addSpec);
    form.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-variant]')) event.target.closest('[data-variant-row]')?.remove();
        if (event.target.closest('[data-remove-spec]')) event.target.closest('[data-spec-row]')?.remove();
    });
    form.addEventListener('submit', () => {
        const variants = [...variantList.querySelectorAll('[data-variant-row]')].map((row) => {
            const item = {
                id: row.querySelector('[data-variant-id]')?.value.trim() || '',
                label: row.querySelector('[data-variant-label]')?.value.trim() || '',
            };
            const stock = row.querySelector('[data-variant-stock]')?.value;
            const price = row.querySelector('[data-variant-price]')?.value;
            if (stock !== '') item.stock = Number(stock);
            if (price !== '') item.price = Number(price);
            return item;
        }).filter((item) => item.id && item.label);
        const specifications = [...specList.querySelectorAll('[data-spec-row]')].map((row) => ({
            label: row.querySelector('[data-spec-label]')?.value.trim() || '',
            value: row.querySelector('[data-spec-value]')?.value.trim() || '',
        })).filter((item) => item.label && item.value);
        variantJson.value = JSON.stringify(variants);
        specJson.value = JSON.stringify(specifications);
    });
})();
</script>
@endpush
