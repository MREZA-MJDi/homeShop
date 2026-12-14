@extends('admin.layout')
@section('title','روش‌های ارسال | رزهوم')
@section('content')
<div class="admin-page-heading"><div><span class="admin-eyebrow">تحویل و لجستیک</span><h1>روش‌های ارسال</h1><p>هزینه ارسال در لحظه Checkout از این فهرست محاسبه می‌شود.</p></div><a href="{{ route('admin.shipping.create') }}" class="rounded-lg bg-teal-800 px-5 py-3 text-sm font-bold text-white">افزودن روش ارسال</a></div>
<div class="overflow-x-auto border border-slate-200 bg-white"><table class="w-full min-w-[680px] text-right text-sm"><thead><tr><th class="p-4">روش ارسال</th><th class="p-4">توضیحات</th><th class="p-4">تعرفه</th><th class="p-4">ترتیب</th><th class="p-4">وضعیت</th><th class="p-4">عملیات</th></tr></thead><tbody class="divide-y divide-slate-100">
@forelse($methods as $method)<tr><td class="p-4 font-bold">{{ $method->name }}</td><td class="p-4 text-xs text-slate-500">{{ $method->description ?: '—' }}</td><td class="p-4">{{ \App\Support\Storefront\Display::price($method->price) }}</td><td class="p-4">{{ \App\Support\Storefront\Display::digits($method->sort_order) }}</td><td class="p-4">{{ $method->is_active ? 'فعال' : 'غیرفعال' }}</td><td class="p-4"><div class="flex gap-3"><a class="font-bold text-teal-800" href="{{ route('admin.shipping.edit',$method) }}">ویرایش</a><form method="post" action="{{ route('admin.shipping.destroy',$method) }}" onsubmit="return confirm('روش ارسال حذف یا غیرفعال شود؟')">@csrf @method('DELETE')<button class="text-rose-700">حذف</button></form></div></td></tr>
@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">روش ارسالی ثبت نشده است.</td></tr>@endforelse
</tbody></table></div><div class="mt-5">{{ $methods->links() }}</div>
@endsection
