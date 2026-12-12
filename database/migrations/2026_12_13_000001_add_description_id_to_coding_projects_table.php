<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('coding_projects', 'description_id')) {
            Schema::table('coding_projects', function (Blueprint $table) {
                $table->text('description_id')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('coding_projects', 'description_id')) {
            Schema::table('coding_projects', function (Blueprint $table) {
                $table->dropColumn('description_id');
            });
        }
    }
};
