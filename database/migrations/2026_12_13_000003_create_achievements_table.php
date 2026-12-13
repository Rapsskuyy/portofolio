<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('achievements')) {
            Schema::create('achievements', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('title_id', 200)->nullable();
                $table->string('issuer', 150);
                $table->string('category', 40)->default('certification');
                $table->string('issued_date', 40)->nullable();
                $table->text('description')->nullable();
                $table->text('description_id')->nullable();
                $table->string('credential_url', 500)->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();

                $table->index(['is_visible', 'order']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
