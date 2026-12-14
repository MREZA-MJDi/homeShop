@props(['value' => 0, 'compareAt' => null, 'unit' => 'تومان', 'size' => 'normal'])
@php
    $formatPrice = static function ($amount): string {
        $digits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $formatted = number_format((float) $amount, 0, '.', ',');

        return preg_replace_callback(
            '/[0-9]/',
            static fn (array $match): string => $digits[(int) $match[0]],
            $formatted
        );
    };
@endphp
<div {{ $attributes->class(['av-price', 'av-price--'.$size]) }}>
    @if($compareAt && $compareAt > $value)<del data-compare-value="{{ (int) $compareAt }}">{{ $formatPrice($compareAt) }} {{ $unit }}</del>@endif
    <strong data-price-value="{{ (int) $value }}">{{ $formatPrice($value) }} <small>{{ $unit }}</small></strong>
</div>
