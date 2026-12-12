<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->index(['is_approved', 'created_at'], 'testimonials_approved_created_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index(['is_visible', 'order'], 'projects_visible_order_idx');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index(['is_published', 'created_at'], 'posts_published_created_idx');
        });

        Schema::table('guest_books', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable()->after('message');
            $table->index('created_at', 'guest_books_created_idx');
            $table->index(['read_at', 'created_at'], 'guest_books_read_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex('testimonials_approved_created_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_visible_order_idx');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('posts_published_created_idx');
        });

        Schema::table('guest_books', function (Blueprint $table) {
            $table->dropIndex('guest_books_read_created_idx');
            $table->dropIndex('guest_books_created_idx');
            $table->dropColumn('read_at');
        });
    }
};
