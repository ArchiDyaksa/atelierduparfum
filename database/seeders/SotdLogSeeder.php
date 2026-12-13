<?php

namespace Database\Seeders;

use App\Models\Perfume;
use App\Models\SotdLog;
use Illuminate\Database\Seeder;

class SotdLogSeeder extends Seeder
{
    /**
     * Run the database seeds with authentic SOTD logs for user collection.
     */
    public function run(): void
    {
        $liquidBrun = Perfume::where('name', 'Liquid Brun')->first();
        $bonfireVanilla = Perfume::where('name', 'Bonfire Vanilla')->first();
        $snoi = Perfume::where('name', 'Supremacy Not Only Intense')->first();
        $erosFlame = Perfume::where('name', 'Eros Flame')->first();
        $rifaqaat = Perfume::where('name', 'Rifaqaat')->first();

        $logs = [
            [
                'perfume_id' => $liquidBrun?->id,
                'perfume_name' => 'Liquid Brun',
                'brand' => 'French Avenue',
                'date' => now()->toDateString(),
                'sprays' => 4,
                'spray_spots' => 'Leher (2x), Pergelangan Tangan (2x)',
                'weather' => 'Hujan Sejuk (23°C)',
                'occasion' => 'Rapat Eksekutif & Kantor',
                'mood' => 'Percaya Diri & Karismatik',
                'compliments_count' => 3,
                'notes' => 'Aroma bourbon vanilla dan kayu manis Althair DNA terasa sangat mewah di ruangan ber-AC.',
            ],
            [
                'perfume_id' => $bonfireVanilla?->id,
                'perfume_name' => 'Bonfire Vanilla',
                'brand' => 'Mykonos',
                'date' => now()->subDay()->toDateString(),
                'sprays' => 5,
                'spray_spots' => 'Leher (2x), Dada (1x), Kerah Kemeja (2x)',
                'weather' => 'Malam Dingin Gerimis (22°C)',
                'occasion' => 'Santai & Coffee Shop Hangout',
                'mood' => 'Hangat & Cozy',
                'compliments_count' => 2,
                'notes' => 'Smoky marshmallow dan vanilanya sangat adiktif. Teman satu meja langsung menanyakan aroma parfumnya.',
            ],
            [
                'perfume_id' => $snoi?->id,
                'perfume_name' => 'Supremacy Not Only Intense',
                'brand' => 'Afnan',
                'date' => now()->subDays(2)->toDateString(),
                'sprays' => 4,
                'spray_spots' => 'Tengkuk (1x), Leher (2x), Pakaian (1x)',
                'weather' => 'Cerah Hangat (28°C)',
                'occasion' => 'Kantor & Pekerjaan',
                'mood' => 'Tegas & Profesional',
                'compliments_count' => 4,
                'notes' => 'Ledakan blackcurrant dan oakmoss yang luar biasa awet hingga malam hari.',
            ],
            [
                'perfume_id' => $erosFlame?->id,
                'perfume_name' => 'Eros Flame',
                'brand' => 'Versace',
                'date' => now()->subDays(3)->toDateString(),
                'sprays' => 5,
                'spray_spots' => 'Leher (3x), Lengan (2x)',
                'weather' => 'Panas Terik Siang Hari (32°C)',
                'occasion' => 'Kencan Malam & Dinner',
                'mood' => 'Bergairah & Menawan',
                'compliments_count' => 3,
                'notes' => 'Jeruk chinotto dan lada hitamnya membuka dengan tajam dan segar, drydown vanillanya sangat halus.',
            ],
            [
                'perfume_id' => $rifaqaat?->id,
                'perfume_name' => 'Rifaqaat',
                'brand' => 'Paris Corner',
                'date' => now()->subDays(4)->toDateString(),
                'sprays' => 3,
                'spray_spots' => 'Leher (2x), Dada (1x)',
                'weather' => 'Hujan Malam (21°C)',
                'occasion' => 'Acara Formal & Resepsi',
                'mood' => 'Misterius & Elegan',
                'compliments_count' => 5,
                'notes' => 'Aroma suede leather dan vanilla berasap dupa (Babycat DNA). Sangat banyak menuai pujian.',
            ],
        ];

        foreach ($logs as $log) {
            SotdLog::create($log);
        }
    }
}
