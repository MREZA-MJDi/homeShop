<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['products', 'blog_posts', 'store_pages', 'categories'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('seo_title', 180)->nullable();
                $table->string('seo_description', 320)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['products', 'blog_posts', 'store_pages'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn(['seo_title', 'seo_description']);
            });
        }
    }
};
