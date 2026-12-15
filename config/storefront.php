<?php

return [
    'name' => env('STOREFRONT_NAME', 'رزهوم شاپ'),
    'popular_searches' => ['قابلمه استیل', 'سرویس چای‌خوری', 'لوازم برقی آشپزخانه'],
    'contact' => [
        'phone' => env('STOREFRONT_CONTACT_PHONE'),
        'email' => env('STOREFRONT_CONTACT_EMAIL'),
        'address' => env('STOREFRONT_CONTACT_ADDRESS'),
        'hours' => env('STOREFRONT_CONTACT_HOURS', 'شنبه تا پنجشنبه، ساعت کاری فروشگاه'),
    ],
    'social' => [
        'instagram' => env('STOREFRONT_INSTAGRAM'),
        'telegram' => env('STOREFRONT_TELEGRAM'),
    ],
    'standard_shipping_price' => env('STOREFRONT_STANDARD_SHIPPING_PRICE'),
    'pagination' => [
        'products' => (int) env('STOREFRONT_PRODUCTS_PER_PAGE', 12),
        'articles' => (int) env('STOREFRONT_ARTICLES_PER_PAGE', 9),
    ],
    'payment_methods' => [
        [
            'key' => 'cod',
            'name' => 'پرداخت هنگام تحویل',
            'description' => 'پرداخت وجه به مأمور تحویل، در صورت پشتیبانی شهر مقصد.',
            'enabled' => (bool) env('STOREFRONT_COD_ENABLED', true),
        ],
        [
            'key' => 'manual_transfer',
            'name' => 'واریز بانکی و تأیید دستی',
            'description' => 'پس از ثبت سفارش، اطلاعات پرداخت باید از پشتیبانی دریافت شود.',
            'enabled' => (bool) env('STOREFRONT_MANUAL_TRANSFER_ENABLED', false),
        ],
    ],
    'provinces' => [
        'آذربایجان شرقی', 'آذربایجان غربی', 'اردبیل', 'اصفهان', 'البرز', 'ایلام', 'بوشهر', 'تهران',
        'چهارمحال و بختیاری', 'خراسان جنوبی', 'خراسان رضوی', 'خراسان شمالی', 'خوزستان', 'زنجان',
        'سمنان', 'سیستان و بلوچستان', 'فارس', 'قزوین', 'قم', 'کردستان', 'کرمان', 'کرمانشاه',
        'کهگیلویه و بویراحمد', 'گلستان', 'گیلان', 'لرستان', 'مازندران', 'مرکزی', 'هرمزگان', 'همدان', 'یزد',
    ],
];
