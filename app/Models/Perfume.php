<?php

namespace App\Models;

use Database\Factories\PerfumeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    /** @use HasFactory<PerfumeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'concentration',
        'category',
        'size_ml',
        'remaining_ml',
        'season',
        'top_notes',
        'heart_notes',
        'base_notes',
        'longevity',
        'sillage',
        'rating',
        'image_url',
        'price_paid',
        'batch_code',
        'perfumer',
        'year_released',
        'description',
        'main_accords',
        'is_favorite',
    ];

    protected $casts = [
        'rating' => 'float',
        'is_favorite' => 'boolean',
        'size_ml' => 'integer',
        'remaining_ml' => 'integer',
        'price_paid' => 'float',
    ];

    protected $appends = [
        'categories_list',
    ];

    /**
     * Get clean, human-readable category string (e.g. "Signature Scent • Evening & Date Night").
     */
    public function getCategoryAttribute($value): string
    {
        if (empty($value)) {
            return '';
        }

        if (is_string($value) && (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{'))) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return implode(' • ', array_filter(array_map('trim', $decoded)));
            }
        }

        $cleaned = str_replace(['[', ']', '"', "'"], '', (string) $value);
        $items = preg_split('/[•,]/', $cleaned);

        return implode(' • ', array_filter(array_map('trim', $items)));
    }

    /**
     * Get clean array of individual categories.
     */
    public function getCategoriesListAttribute(): array
    {
        $raw = $this->attributes['category'] ?? '';

        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }

            $cleaned = str_replace(['[', ']', '"', "'"], '', $raw);
            $items = preg_split('/[•,]/', $cleaned);

            return array_values(array_filter(array_map('trim', $items)));
        }

        return [];
    }

    public function sotdLogs()
    {
        return $this->hasMany(SotdLog::class);
    }

    public function topTenItem()
    {
        return $this->hasOne(TopTenItem::class);
    }
}
