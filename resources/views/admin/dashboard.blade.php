@extends('admin.layout')
@section('title', 'داشبورد فروشگاه')
@section('content')
@php
    $money = fn ($value) => \App\Support\Storefront\Display::price($value);
    $count = fn ($value) => \App\Support\Storefront\Display::digits(number_format((int) $value));
    $metrics = [
        ['label' => 'فروش پرداخت‌شده', 'value' => $money($sales), 'note' => 'مجموع سفارش‌های تسویه‌شده', 'icon' => '₮', 'tone' => 'teal'],
        ['label' => 'سفارش‌های پرداخت‌شده', 'value' => $count($paidCount), 'note' => 'در بازه انتخابی', 'icon' => '✓', 'tone' => 'blue'],
        ['label' => 'میانگین مبلغ سفارش', 'value' => $money($averageOrderValue), 'note' => 'میانگین سفارش‌های تسویه‌شده', 'icon' => '↗', 'tone' => 'violet'],
        ['label' => 'سفارش‌های در انتظار', 'value' => $count($pendingOrders), 'note' => 'نیازمند بررسی یا پردازش', 'icon' => '◷', 'tone' => 'amber'],
        ['label' => 'درخواست تماس باز', 'value' => $count($openCallbacks), 'note' => 'نیازمند پیگیری', 'icon' => '☎', 'tone' => 'rose'],
        ['label' => 'محصولات با موجودی کم', 'value' => $count($lowStockProducts), 'note' => 'موجودی ۵ عدد یا کمتر', 'icon' => '!', 'tone' => 'orange'],
    ];
@endphp

<div class="admin-page-heading">
    <div><span class="admin-eyebrow">نمای زنده کسب‌وکار</span><h1>داشبورد فروش</h1><p>خلاصه عملکرد فروشگاه، سفارش‌ها و موجودی انبار</p></div>
    <div class="admin-date-chip"><span>بازه گزارش شمسی</span><strong>{{ \App\Support\Storefront\Display::jalali($from) }} تا {{ \App\Support\Storefront\Display::jalali($to) }}</strong></div>
</div>

<form method="get" class="admin-filter-bar">
    <label><span>از تاریخ</span><input lang="fa-IR" type="date" name="from" value="{{ $from->toDateString() }}" dir="ltr"></label>
    <label><span>تا تاریخ</span><input lang="fa-IR" type="date" name="to" value="{{ $to->toDateString() }}" dir="ltr"></label>
    <button type="submit">اعمال بازه گزارش <span>←</span></button>
</form>

<div class="admin-metric-grid">
    @foreach($metrics as $index => $metric)
        <section class="admin-metric admin-metric--{{ $metric['tone'] }}" style="--metric-order: {{ $index }}">
            <div class="admin-metric-top"><span>{{ $metric['label'] }}</span><i aria-hidden="true">{{ $metric['icon'] }}</i></div>
            <strong class="admin-metric-value">{{ $metric['value'] }}</strong>
            <small>{{ $metric['note'] }}</small><span class="admin-metric-orb" aria-hidden="true"></span>
        </section>
    @endforeach
</div>

<nav class="admin-quick-actions" aria-label="دسترسی سریع مدیریت">
    <a class="admin-quick-action" href="{{ route('admin.products.create') }}"><span>＋</span><span><strong>افزودن محصول</strong><small>ثبت کالای جدید</small></span></a>
    <a class="admin-quick-action" href="{{ route('admin.orders.index') }}"><span>▤</span><span><strong>مدیریت سفارش‌ها</strong><small>بررسی و پردازش خریدها</small></span></a>
    <a class="admin-quick-action" href="{{ route('admin.marketing.sections.index') }}"><span>✦</span><span><strong>صفحه اصلی فروشگاه</strong><small>مدیریت سکشن‌ها و کمپین‌ها</small></span></a>
    <a class="admin-quick-action" href="{{ route('admin.settings.edit') }}"><span>⚙</span><span><strong>تنظیمات فروشگاه</strong><small>اطلاعات و سئوی سایت</small></span></a>
</nav>

<section class="admin-panel admin-chart-panel">
    <div class="admin-panel-heading"><div><span class="admin-eyebrow">گزارش فروش</span><h2>روند فروش روزانه</h2><p>مقایسه مبلغ فروش هر روز در بازه انتخابی</p></div><span class="admin-unit-chip">مبالغ به تومان</span></div>
    <div class="admin-chart-list">
        @forelse($chart as $point)
            <div class="admin-chart-row"><span class="admin-chart-date">{{ $point['label'] }}</span><div class="admin-chart-track"><div class="admin-chart-bar" style="width: {{ $maxDailySales > 0 ? min(100, ($point['amount'] / $maxDailySales) * 100) : 0 }}%"></div></div><strong>{{ $money($point['amount']) }}</strong></div>
        @empty
            <p class="admin-empty">در این بازه فروش پرداخت‌شده‌ای ثبت نشده است.</p>
        @endforelse
    </div>
</section>

<div class="admin-data-grid">
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><span class="admin-eyebrow">عملکرد کاتالوگ</span><h2>محصولات پرفروش</h2><p>بر اساس تعداد فروخته‌شده در بازه انتخابی</p></div></div>
        <div class="admin-data-list">
            @forelse($topProducts as $product)
                <div class="admin-data-row"><span class="admin-data-index">{{ $loop->iteration }}</span><strong>{{ $product->product_name }}</strong><span class="admin-data-meta">{{ $count($product->units) }} عدد</span><b>{{ $money($product->revenue) }}</b></div>
            @empty
                <p class="admin-empty">هنوز فروش پرداخت‌شده‌ای برای نمایش وجود ندارد.</p>
            @endforelse
        </div>
    </section>
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><span class="admin-eyebrow">پیگیری عملیات</span><h2>آخرین سفارش‌ها</h2><p>آخرین سفارش‌های ثبت‌شده، مستقل از بازه گزارش</p></div><a class="admin-panel-link" href="{{ route('admin.orders.index') }}">همه سفارش‌ها ←</a></div>
        <div class="admin-data-list">
            @forelse($recentOrders as $order)
                <div class="admin-order-row"><div><strong>{{ $order->number }}</strong><small>{{ $order->recipient_name }} · {{ \App\Support\Storefront\Display::jalali($order->created_at, true) }}</small><small>{{ $order->status_label }}</small></div><b>{{ $money($order->total) }}</b></div>
            @empty
                <p class="admin-empty">هنوز سفارشی ثبت نشده است.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
