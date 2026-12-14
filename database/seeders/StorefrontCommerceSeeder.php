<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\ShippingMethod;
use Carbon\Carbon;
use Database\Seeders\Concerns\SeedsMissingRecords;
use Illuminate\Database\Seeder;

class StorefrontCommerceSeeder extends Seeder
{
    use SeedsMissingRecords;

    public function run(): void
    {
        // The shipping price remains null unless the store owner configures a real tariff.
        $shipping = ShippingMethod::query()->firstOrNew(['name' => 'ارسال سراسری']);
        $this->createWhenMissing($shipping, [
            'description' => 'هزینه و بازه‌ی تحویل را مطابق قرارداد شرکت حمل‌ونقل در تنظیمات فروشگاه ثبت کنید.',
            'price' => config('storefront.standard_shipping_price') === null || config('storefront.standard_shipping_price') === ''
                ? null
                : (int) config('storefront.standard_shipping_price'),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // A clearly marked demo coupon for local checkout testing. Disable/change before production.
        $coupon = Coupon::query()->firstOrNew(['code' => 'REZHOME10']);
        $this->createWhenMissing($coupon, [
            'type' => 'percent',
            'value' => 10,
            'minimum_order' => 500000,
            'maximum_discount' => 250000,
            'usage_limit' => 500,
            'used_count' => 0,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addMonths(3),
            'is_active' => false,
        ]);
    }
}
