@extends('admin.layout')
@section('title', 'مدیریت محصولات | رزهوم')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm text-slate-500">کاتالوگ فروشگاه</p><h1 class="mt-1 text-2xl font-black">محصولات</h1></div>
    <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-teal-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-900">افزودن محصول</a>
</div>
<form method="get" class="mb-5 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="نام یا کد محصول" class="min-w-0 flex-1 rounded-xl border-slate-300">
    <select name="status" class="rounded-xl border-slate-300"><option value="">همه وضعیت‌ها</option><option value="active" @selected(request('status')==='active')>فعال</option><option value="inactive" @selected(request('status')==='inactive')>غیرفعال</option></select>
    <button class="rounded-xl border border-slate-300 px-4 py-2">جستجو</button>
</form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
<table class="w-full min-w-[720px] text-right text-sm">
<thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">محصول</th><th class="p-4">دسته‌بندی / برند</th><th class="p-4">قیمت</th><th class="p-4">موجودی</th><th class="p-4">وضعیت</th><th class="p-4">عملیات</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse($products as $product)
<tr>
<td class="p-4"><strong>{{ $product->name }}</strong><div class="mt-1 text-xs text-slate-500">{{ $product->sku ?: 'بدون SKU' }}</div></td>
<td class="p-4">{{ $product->category?->name ?? '—' }}<div class="mt-1 text-xs text-slate-500">{{ $product->brand?->name ?? 'بدون برند' }}</div></td>
<td class="p-4 tabular-nums">{{ number_format($product->price) }} تومان</td>
<td class="p-4 tabular-nums">{{ number_format($product->stock) }}</td>
<td class="p-4"><span class="rounded-full px-2.5 py-1 text-xs {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $product->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
<td class="p-4"><div class="flex items-center gap-3"><a class="font-semibold text-teal-800" href="{{ route('admin.products.edit',$product) }}">ویرایش</a><form method="post" action="{{ route('admin.products.destroy',$product) }}" onsubmit="return confirm('محصول حذف شود؟')">@csrf @method('DELETE')<button class="text-rose-700">حذف</button></form></div></td>
</tr>
@empty <tr><td colspan="6" class="p-8 text-center text-slate-500">محصولی ثبت نشده است.</td></tr> @endforelse
</tbody></table></div>
<div class="mt-5">{{ $products->links() }}</div>
@endsection
