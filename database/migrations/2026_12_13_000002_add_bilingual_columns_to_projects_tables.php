<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('coding_projects', 'title_id')) {
            Schema::table('coding_projects', function (Blueprint $table) {
                $table->string('title_id', 255)->nullable()->after('title');
            });
        }

        if (! Schema::hasColumn('projects', 'title_id')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('title_id', 255)->nullable()->after('title');
            });
        }

        if (! Schema::hasColumn('projects', 'description_id')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->text('description_id')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('coding_projects', 'title_id')) {
            Schema::table('coding_projects', function (Blueprint $table) {
                $table->dropColumn('title_id');
            });
        }

        if (Schema::hasColumn('projects', 'title_id')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn(['title_id', 'description_id']);
            });
        }
    }
};
