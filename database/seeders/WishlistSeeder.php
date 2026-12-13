<?php

namespace Database\Seeders;

use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wishlists = [
            [
                'name' => 'Angels\' Share',
                'brand' => 'Kilian Paris',
                'concentration' => 'Eau de Parfum',
                'type' => 'Full Bottle (50ml)',
                'priority' => 'Must Have (High)',
                'status' => 'Wishlist',
                'estimated_price' => 4200000,
                'target_notes' => 'Cognac, Oak, Cinnamon, Tonka Bean, Praline, Vanilla',
                'blind_buy_risk' => 'Low Risk',
                'reason' => 'Profil aroma boozy vanilla cinnamon paling legendaris, wajib ada untuk melengkapi rak parfum musim dingin.',
                'image_url' => '/images/ambre-etoilee.jpg',
            ],
            [
                'name' => 'Layton',
                'brand' => 'Parfums de Marly',
                'concentration' => 'Eau de Parfum',
                'type' => 'Full Bottle (125ml)',
                'priority' => 'Must Have (High)',
                'status' => 'Wishlist',
                'estimated_price' => 3950000,
                'target_notes' => 'Apple, Lavender, Bergamot, Vanilla, Pepper, Cardamom',
                'blind_buy_risk' => 'Low Risk',
                'reason' => 'Raja compliment serbaguna, aroma apple pie berpadu vanilla cardamom maskulin.',
                'image_url' => '/images/oud-noir.jpg',
            ],
            [
                'name' => 'Silver Mountain Water',
                'brand' => 'Creed',
                'concentration' => 'Eau de Parfum',
                'type' => 'Decant (10ml)',
                'priority' => 'Medium',
                'status' => 'Ordered Sample',
                'estimated_price' => 450000,
                'target_notes' => 'Green Tea, Blackcurrant, Bergamot, Musk, Petitgrain',
                'blind_buy_risk' => 'Moderate',
                'reason' => 'Ingin mengetes ketahanan batch baru sebelum memutuskan membeli botol penuh 100ml.',
                'image_url' => '/images/aqua-amara.jpg',
            ],
            [
                'name' => 'Grand Soir',
                'brand' => 'Maison Francis Kurkdjian',
                'concentration' => 'Eau de Parfum',
                'type' => 'Full Bottle (70ml)',
                'priority' => 'Must Have (High)',
                'status' => 'Testing',
                'estimated_price' => 3800000,
                'target_notes' => 'Amber, Siam Benzoin, Tonka Bean, Vanilla, Spanish Labdanum',
                'blind_buy_risk' => 'Low Risk',
                'reason' => 'Koleksi amber termurni dan terhangat yang diciptakan Francis Kurkdjian.',
                'image_url' => '/images/hero-perfume.jpg',
            ],
        ];

        foreach ($wishlists as $item) {
            Wishlist::create($item);
        }
    }
}
