<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('storefront_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key', 80)->unique();
            $table->string('eyebrow', 180)->nullable();
            $table->string('title', 240)->nullable();
            $table->string('description', 600)->nullable();
            $table->json('content')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('storefront_testimonials', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_name', 120);
            $table->string('customer_label', 180)->nullable();
            $table->text('body');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_demo')->default(true)->index();
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storefront_testimonials');
        Schema::dropIfExists('storefront_sections');
    }
};
