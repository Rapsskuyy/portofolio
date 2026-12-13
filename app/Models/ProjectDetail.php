<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDetail extends Model
{
    protected $fillable = [
        'coding_project_id',
        'system_architecture',
        'system_architecture_id',
        'database_schema',
        'code_snippets',
        'technical_specs',
        'technical_specs_id',
    ];

    protected $casts = [
        'database_schema' => 'array',
        'code_snippets' => 'array',
    ];

    public function codingProject()
    {
        return $this->belongsTo(CodingProject::class);
    }
}
