<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 120)->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        foreach ([
            'storefront_sections' => ['eyebrow', 'title', 'description', 'content'],
            'storefront_testimonials' => ['customer_label', 'body'],
            'faqs' => ['question', 'answer'],
            'store_pages' => ['title', 'excerpt', 'body_html'],
            'blog_posts' => ['title', 'excerpt', 'body_html'],
        ] as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (Schema::hasColumn($table, $column)) {
                    DB::table($table)->whereNotNull($column)->update([
                        $column => DB::raw("REPLACE($column, 'آوند', 'رزهوم')"),
                    ]);
                }
            }
        }

        if (Schema::hasTable('coupons') && DB::table('coupons')->where('code', 'AVAND10')->exists()) {
            if (!DB::table('coupons')->where('code', 'REZHOME10')->exists()) {
                DB::table('coupons')->where('code', 'AVAND10')->update(['code' => 'REZHOME10', 'is_active' => false]);
            } else {
                DB::table('coupons')->where('code', 'AVAND10')->update(['is_active' => false]);
            }
        }

        DB::table('store_settings')->insert([
            ['key' => 'seo_title', 'value' => 'رزهوم | انتخاب‌های سنجیده برای خانه', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'seo_description', 'value' => 'فروشگاه رزهوم؛ انتخاب‌های کاربردی و خوش‌ساخت برای خانه و آشپزخانه.', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'seo_index_enabled', 'value' => '0', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
