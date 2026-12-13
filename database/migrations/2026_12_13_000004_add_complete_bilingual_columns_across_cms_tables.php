<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('educations', function (Blueprint $table) {
            if (! Schema::hasColumn('educations', 'institution_id')) {
                $table->string('institution_id', 150)->nullable()->after('institution');
            }
            if (! Schema::hasColumn('educations', 'degree_id')) {
                $table->string('degree_id', 150)->nullable()->after('degree');
            }
            if (! Schema::hasColumn('educations', 'field_of_study_id')) {
                $table->string('field_of_study_id', 150)->nullable()->after('field_of_study');
            }
            if (! Schema::hasColumn('educations', 'description_id')) {
                $table->text('description_id')->nullable()->after('description');
            }
        });

        Schema::table('skills', function (Blueprint $table) {
            if (! Schema::hasColumn('skills', 'name_id')) {
                $table->string('name_id', 100)->nullable()->after('name');
            }
        });

        Schema::table('coding_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('coding_projects', 'category_id')) {
                $table->string('category_id', 50)->nullable()->after('category');
            }
            if (! Schema::hasColumn('coding_projects', 'architecture_diagram_id')) {
                $table->text('architecture_diagram_id')->nullable()->after('architecture_diagram');
            }
        });

        Schema::table('project_details', function (Blueprint $table) {
            if (! Schema::hasColumn('project_details', 'system_architecture_id')) {
                $table->text('system_architecture_id')->nullable()->after('system_architecture');
            }
            if (! Schema::hasColumn('project_details', 'technical_specs_id')) {
                $table->text('technical_specs_id')->nullable()->after('technical_specs');
            }
        });

        if (Schema::hasTable('achievements')) {
            Schema::table('achievements', function (Blueprint $table) {
                if (! Schema::hasColumn('achievements', 'issuer_id')) {
                    $table->string('issuer_id', 150)->nullable()->after('issuer');
                }
            });
        }

        Schema::table('posts', function (Blueprint $table) {
            if (! Schema::hasColumn('posts', 'title_id')) {
                $table->string('title_id', 200)->nullable()->after('title');
            }
            if (! Schema::hasColumn('posts', 'category_id')) {
                $table->string('category_id', 100)->nullable()->after('category');
            }
            if (! Schema::hasColumn('posts', 'content_id')) {
                $table->text('content_id')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        foreach ([
            'educations' => ['institution_id', 'degree_id', 'field_of_study_id', 'description_id'],
            'skills' => ['name_id'],
            'coding_projects' => ['category_id', 'architecture_diagram_id'],
            'project_details' => ['system_architecture_id', 'technical_specs_id'],
            'achievements' => ['issuer_id'],
            'posts' => ['title_id', 'category_id', 'content_id'],
        ] as $tableName => $columns) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }
            $existing = array_values(array_filter($columns, fn (string $col) => Schema::hasColumn($tableName, $col)));
            if ($existing !== []) {
                Schema::table($tableName, function (Blueprint $table) use ($existing) {
                    $table->dropColumn($existing);
                });
            }
        }
    }
};
