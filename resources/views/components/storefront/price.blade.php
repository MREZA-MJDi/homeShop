@props(['value' => 0, 'compareAt' => null, 'unit' => 'تومان', 'size' => 'normal'])
@php
    $formatPrice = static fn ($amount) => strtr(number_format((float) $amount, 0, '.', ','), '0123456789', '۰۱۲۳۴۵۶۷۸۹');
@endphp
<div {{ $attributes->class(['av-price', 'av-price--'.$size]) }}>
    @if($compareAt && $compareAt > $value)<del>{{ $formatPrice($compareAt) }} {{ $unit }}</del>@endif
    <strong>{{ $formatPrice($value) }} <small>{{ $unit }}</small></strong>
</div>
