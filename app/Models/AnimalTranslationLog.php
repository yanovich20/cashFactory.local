<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalTranslationLog extends Model
{
    protected $fillable = [
        'species', 'sound_type', 'behavior', 'context',
        'probable_translation', 'confidence_score',
        'alternative_interpretations', 'scientific_source'
    ];

    protected $casts = [
        'alternative_interpretations' => 'array',
        'confidence_score' => 'float',
    ];
}
