<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop unused legacy tables left behind from earlier iterations.
     */
    public function up(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('github_settings');
    }

    public function down(): void
    {
        // Historical create migrations define the original schema.
    }
};
