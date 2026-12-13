<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'institution_id',
        'degree',
        'degree_id',
        'field_of_study',
        'field_of_study_id',
        'start_year',
        'end_year',
        'description',
        'description_id',
    ];
}
