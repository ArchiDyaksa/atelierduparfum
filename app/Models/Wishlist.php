<?php

namespace App\Models;

use Database\Factories\WishlistFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    /** @use HasFactory<WishlistFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'concentration',
        'type',
        'priority',
        'status',
        'estimated_price',
        'target_notes',
        'blind_buy_risk',
        'reason',
        'image_url',
    ];

    protected $casts = [
        'estimated_price' => 'float',
    ];

    /**
     * Valid tab types for the wishlist page.
     *
     * @var array<string, string>
     */
    public const TAB_TYPES = [
        'wishlist' => 'Wishlist',
        'backup' => 'Backup Bottle',
    ];
}
