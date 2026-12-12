@extends('admin.layout')
@section('title', 'درخواست‌های تماس')
@section('content')
<div class="mb-7"><p class="text-sm text-slate-500">پیگیری سرنخ‌های فروش</p><h1 class="mt-1 text-2xl font-black">درخواست‌های تماس</h1></div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-right text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">نام</th><th class="p-4">شماره تماس</th><th class="p-4">توضیحات</th><th class="p-4">تاریخ</th><th class="p-4">وضعیت / اقدام</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($requests as $item)
                <tr>
                    <td class="p-4 font-bold">{{ $item->name }}</td><td class="p-4" dir="ltr">{{ $item->phone }}</td><td class="max-w-xs p-4">{{ $item->note ?: '—' }}</td>
                    <td class="p-4">{{ \App\Support\Storefront\Display::jalali($item->created_at, true) }}</td>
                    <td class="p-4"><form method="post" action="{{ route('admin.callbacks.update', $item) }}" class="flex items-center gap-2">@csrf @method('PATCH')
                        <select name="status" class="rounded-lg border-slate-300 text-xs">
                            @foreach(['new'=>'جدید','in_progress'=>'در حال پیگیری','contacted'=>'تماس گرفته شد','closed'=>'بسته‌شده'] as $value=>$label)
                                <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select><button class="rounded-lg bg-slate-900 px-3 py-2 text-xs text-white">ثبت</button>
                    </form></td>
                </tr>
            @empty <tr><td colspan="5" class="p-8 text-center text-slate-500">درخواستی ثبت نشده است.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 p-4">{{ $requests->links() }}</div>
</div>
@endsection
