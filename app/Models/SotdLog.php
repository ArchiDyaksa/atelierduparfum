<?php

namespace App\Models;

use Database\Factories\SotdLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SotdLog extends Model
{
    /** @use HasFactory<SotdLogFactory> */
    use HasFactory;

    protected $fillable = [
        'perfume_id',
        'perfume_name',
        'brand',
        'is_layering',
        'secondary_perfume_id',
        'secondary_perfume_name',
        'secondary_brand',
        'secondary_sprays',
        'date',
        'sprays',
        'spray_spots',
        'weather',
        'occasion',
        'mood',
        'compliments_count',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'sprays' => 'integer',
        'is_layering' => 'boolean',
        'secondary_sprays' => 'integer',
        'compliments_count' => 'integer',
    ];

    public function perfume()
    {
        return $this->belongsTo(Perfume::class);
    }

    public function secondaryPerfume()
    {
        return $this->belongsTo(Perfume::class, 'secondary_perfume_id');
    }
}
