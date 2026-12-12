@extends('admin.layout')
@section('title','برندها | رزهوم')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm text-slate-500">هویت محصولات</p><h1 class="mt-1 text-2xl font-black">برندها</h1></div><a href="{{ route('admin.brands.create') }}" class="rounded-xl bg-teal-800 px-4 py-2.5 text-sm font-bold text-white">افزودن برند</a></div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full min-w-[640px] text-right text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">برند</th><th class="p-4">محصولات</th><th class="p-4">وضعیت</th><th class="p-4">عملیات</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($brands as $brand)<tr><td class="p-4"><strong>{{ $brand->name }}</strong><div class="text-xs text-slate-500" dir="ltr">{{ $brand->slug }}</div></td><td class="p-4">{{ number_format($brand->products_count) }}</td><td class="p-4">{{ $brand->is_active ? 'فعال' : 'غیرفعال' }}</td><td class="p-4"><div class="flex gap-3"><a class="text-teal-800" href="{{ route('admin.brands.edit',$brand) }}">ویرایش</a><form method="post" action="{{ route('admin.brands.destroy',$brand) }}" onsubmit="return confirm('برند حذف شود؟')">@csrf @method('DELETE')<button class="text-rose-700">حذف</button></form></div></td></tr>
@empty<tr><td colspan="4" class="p-8 text-center text-slate-500">هنوز برندی ثبت نشده است.</td></tr>@endforelse
</tbody></table></div><div class="mt-5">{{ $brands->links() }}</div>
@endsection