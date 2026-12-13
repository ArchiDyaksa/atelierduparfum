<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedLayeringCombo extends Model
{
    use HasFactory;

    protected $table = 'saved_layering_combos';

    protected $fillable = [
        'title',
        'perfume_a_id',
        'perfume_b_id',
        'compatibility_score',
        'spray_ratio',
        'application_technique',
        'notes_bridge',
        'season',
        'vibe_category',
    ];

    // --- TAMBAHKAN RELASI INI ---

    public function basePerfume()
    {
        return $this->belongsTo(Perfume::class, 'perfume_a_id');
    }

    public function accentPerfume()
    {
        return $this->belongsTo(Perfume::class, 'perfume_b_id');
    }
}
