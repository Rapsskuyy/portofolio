<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'title_id',
        'issuer',
        'issuer_id',
        'category',
        'issued_date',
        'description',
        'description_id',
        'credential_url',
        'order',
        'is_visible',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function scopeVisible($query)
    {
        return $query->whereRaw('is_visible IS TRUE');
    }
}
