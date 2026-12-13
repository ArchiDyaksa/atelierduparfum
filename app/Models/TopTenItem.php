<?php

namespace App\Models;

use Database\Factories\TopTenItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopTenItem extends Model
{
    /** @use HasFactory<TopTenItemFactory> */
    use HasFactory;

    protected $fillable = [
        'list_type',
        'rank',
        'perfume_id',
        'notes',
    ];

    protected $casts = [
        'rank' => 'integer',
        'perfume_id' => 'integer',
    ];

    /**
     * Valid list types.
     *
     * @var array<string, string>
     */
    public const LIST_TYPES = [
        'universal' => 'Top 10 Parfum',
        'lokal' => 'Top 10 Parfum Lokal',
        'siang' => 'Top 10 Parfum Siang',
        'versatile' => 'Top 10 Parfum Versatile',
        'malam' => 'Top 10 Parfum Malam',
    ];

    public function perfume(): BelongsTo
    {
        return $this->belongsTo(Perfume::class);
    }
}
