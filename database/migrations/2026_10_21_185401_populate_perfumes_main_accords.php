<?php

use App\Models\Perfume;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $map = [
            'California Signature' => 'citrus, aromatic, marine, woody, fresh spicy',
            'California' => 'citrus, aromatic, marine, woody, fresh spicy',
            'Slow Living' => 'white floral, citrus, floral, green, musky, woody',
            'Luminos' => 'white floral, floral, sweet, tuberose, amber, fruity',
            'Bonfire Vanilla' => 'vanilla, sweet, warm spicy, woody, smoky, balsamic',
            'Aphrodite' => 'warm spicy, woody, vanilla, tobacco, powdery, amber',
            'Senja' => 'coffee, caramel, sweet, warm spicy, woody, nutty',
            'Down to Earth' => 'woody, earthy, patchouli, smoky, warm spicy, green',
            'Sorrento' => 'citrus, marine, aromatic, fresh spicy, woody',
            'Dark Secret' => 'rose, leather, warm spicy, amber, floral, woody',
            'Cotton Hug' => 'musky, powdery, clean, floral, soft spicy',
            'Warm Winter Intense' => 'warm spicy, caramel, vanilla, sweet, woody',
            'Warm Winter Le Parfum' => 'aromatic, sweet, warm spicy, vanilla, citrus',
            'After Bath' => 'soapy, clean, aldehydic, fresh, musky',
            'SAFF' => 'leather, citrus, warm spicy, woody, smoky',
            'Sore' => 'green, floral, woody, musky, fruity',
            'Sore Eterna' => 'green, floral, woody, musky, fruity',
            'Hidden Shrine' => 'woody, smoky, incense, green, aromatic',
            'Bonsai We Kept' => 'green, woody, aromatic, fresh spicy, citrus',
            'Echoes of Aqua' => 'aquatic, marine, citrus, fresh spicy, woody',
            'Narcisus' => 'white floral, floral, green, fresh, woody',
            'Narcissus' => 'white floral, floral, green, fresh, woody',
            'Vulcan Feu' => 'warm spicy, woody, amber, fresh spicy, smoky',
            'Spectre Ghost' => 'vanilla, warm spicy, woody, citrus, powdery',
            'Liquid Brun' => 'warm spicy, vanilla, cinnamon, woody, sweet, amber',
            'Royal Blend Nero' => 'boozy, sweet, warm spicy, vanilla, woody, cinnamon',
            'Aether Extrait' => 'fresh, fruity, woody, citrus, green',
            'After Effect' => 'boozy, warm spicy, vanilla, tobacco, sweet, woody',
            'Platine Blanc' => 'woody, citrus, aromatic, fresh spicy, musky',
            'Magnetiq' => 'warm spicy, sweet, amber, vanilla, woody',
            'X Xandal' => 'woody, sandalwood, creamy, warm spicy, powdery',
            'Frostbite' => 'aromatic, fresh spicy, mint, citrus, woody',
            'Shaghaf Oud Tonka' => 'almond, tonka, sweet, vanilla, warm spicy, woody',
            'Shaghaf Oud Azraq' => 'honey, sweet, oud, warm spicy, vanilla, amber',
            'Shaghaf Oud Ahmar' => 'fruity, sweet, vanilla, woody, amber, oud',
            '9 PM' => 'sweet, vanilla, fruity, amber, warm spicy, cinnamon, lavender',
            '9 PM Rebel' => 'fruity, sweet, woody, amber, tropical, vanilla',
            '9 PM Night Out' => 'sweet, warm spicy, woody, leather, vanilla, amber',
            'Supremacy Not Only Intense' => 'fruity, smoky, mossy, woody, citrus, amber',
            "Supremacy Collector's Edition" => 'fruity, smoky, citrus, leather, amber, mossy',
            'Homme Amaze' => 'coconut, sweet, aromatic, woody, lactonic, vanilla',
            'John Gustav Homme Amaze' => 'coconut, sweet, aromatic, woody, lactonic, vanilla',
            'Giovany Genuine Man Reserve' => 'woody, warm spicy, powdery, amber, boozy, iris',
            'Vanilla So Sweet' => 'sweet, vanilla, warm spicy, woody, amber, powdery',
            'Proud of You Absolutely' => 'vanilla, warm spicy, sweet, boozy, balsamic, nutty',
            'Proud of You Absolute' => 'vanilla, warm spicy, sweet, boozy, balsamic, nutty',
            'Suits' => 'patchouli, amber, warm spicy, balsamic, woody, vanilla',
            'Varakh Silver' => 'woody, aromatic, citrus, fresh spicy, amber',
            'Mocha Wood' => 'coffee, warm spicy, woody, sweet, smoky, balsamic',
            'Rifaqaat' => 'vanilla, warm spicy, woody, amber, powdery, balsamic',
            'Voux Elegante' => 'honey, tobacco, sweet, warm spicy, lavender, vanilla, citrus',
            'Dusk' => 'warm spicy, vanilla, woody, aromatic, fruity, fresh spicy',
            'Eros Flame' => 'citrus, aromatic, warm spicy, fresh spicy, vanilla, woody',
            'The Most Wanted Parfum' => 'warm spicy, woody, vanilla, sweet, amber',
            'Polo Blue EDP' => 'aquatic, aromatic, fresh spicy, citrus, woody, suede',
            'Launo Forever Blue' => 'citrus, aquatic, fresh spicy, aromatic, woody',
            'Shuhrah' => 'smoky, leather, floral, woody, green, aromatic',
            "It's Essential" => 'citrus, woody, aromatic, fresh spicy, musky',
            'Divine Nectar' => 'honey, sweet, floral, warm spicy, woody',
            'Tiramisu Coco' => 'sweet, cacao, coffee, lactonic, vanilla, coconut',
            'Modesh Noble' => 'woody, warm spicy, amber, aromatic, citrus',
            'Karus Gold Absolu' => 'sweet, fruity, warm spicy, woody, vanilla',
            'Hooked Pour Homme' => 'aromatic, citrus, fresh spicy, woody, green',
            'Hooked Azure' => 'aquatic, marine, citrus, aromatic, fresh',
            'Velvet Toraja' => 'coffee, warm spicy, woody, sweet, earthy',
            'The Great Batavia' => 'warm spicy, woody, aromatic, tobacco, amber',
        ];

        foreach ($map as $name => $accords) {
            Perfume::where('name', $name)->update(['main_accords' => $accords]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Perfume::query()->update(['main_accords' => null]);
    }
};
