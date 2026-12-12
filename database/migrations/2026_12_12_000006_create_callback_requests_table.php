<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('callback_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('phone', 32)->index();
            $table->string('note', 1000)->nullable();
            $table->string('status', 24)->default('new')->index();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('callback_requests');
    }
};
