@props(['name' => 'quantity', 'value' => 1, 'min' => 1, 'max' => null, 'id' => null])
<div {{ $attributes->class(['av-quantity']) }} data-quantity-control>
    <button type="button" data-quantity-decrease aria-label="کاهش تعداد"><x-storefront.icon name="minus" size="13" /></button>
    <input type="number" name="{{ $name }}" value="{{ $value }}" min="{{ $min }}" @if($max)max="{{ $max }}"@endif inputmode="numeric" @if($id)id="{{ $id }}"@endif data-quantity-input>
    <button type="button" data-quantity-increase aria-label="افزایش تعداد"><x-storefront.icon name="plus" size="13" /></button>
</div>
