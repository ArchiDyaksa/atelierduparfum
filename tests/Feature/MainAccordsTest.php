<?php

namespace Tests\Feature;

use App\Models\Perfume;
use App\Support\FragranceHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MainAccordsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that perfumes with explicit main_accords return exact parsed accords with correct styling.
     */
    public function test_explicit_main_accords_are_used_with_correct_styling(): void
    {
        $perfume = Perfume::create([
            'name' => 'Angels\' Share',
            'brand' => 'Kilian Paris',
            'concentration' => 'Eau de Parfum',
            'category' => 'Warm Gourmands',
            'size_ml' => 50,
            'remaining_ml' => 50,
            'season' => 'Autumn / Winter',
            'top_notes' => 'Cognac',
            'heart_notes' => 'Cinnamon, Tonka Bean, Oak',
            'base_notes' => 'Praline, Vanilla, Sandalwood',
            'longevity' => 'Beast Mode (12h+)',
            'sillage' => 'Strong',
            'rating' => 4.9,
            'main_accords' => 'boozy, warm spicy, cinnamon, vanilla, sweet, woody, amber',
        ]);

        $accords = FragranceHelper::getAccords($perfume);

        $this->assertNotEmpty($accords);
        $names = array_column($accords, 'name');
        $this->assertEquals(['boozy', 'warm spicy', 'cinnamon', 'vanilla', 'sweet', 'woody', 'amber'], $names);

        // First accord is top dominant (100% width)
        $this->assertEquals(100, $accords[0]['width']);
        $this->assertEquals('#6c5ce7', $accords[0]['color']); // Boozy purple
    }

    /**
     * Test dynamic olfactory calculation accurately extracts accords from notes without false fallbacks.
     */
    public function test_dynamic_accords_properly_identifies_florals_and_tea(): void
    {
        $floralPerfume = Perfume::create([
            'name' => 'White Jasmine & Tea',
            'brand' => 'Artisanal House',
            'concentration' => 'Eau de Parfum',
            'category' => 'Summer Freshies',
            'size_ml' => 50,
            'remaining_ml' => 50,
            'season' => 'Spring / Summer',
            'top_notes' => 'Italian Bergamot, White Tea',
            'heart_notes' => 'Orange Blossom, Jasmine Sambac, Lily of the Valley',
            'base_notes' => 'Clean White Musk',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.7,
            'main_accords' => null, // Left empty to test dynamic inference
        ]);

        $accords = FragranceHelper::getAccords($floralPerfume);
        $names = array_column($accords, 'name');

        // White floral must be among the top accords
        $this->assertContains('white floral', $names);
        // Green / tea must be recognized
        $this->assertContains('green', $names);
        // White musk must be recognized
        $this->assertContains('musky', $names);
    }

    /**
     * Test storing and updating a perfume with custom main_accords persists to database.
     */
    public function test_perfume_store_and_update_persists_main_accords(): void
    {
        $storeResponse = $this->post('/wardrobe', [
            'name' => 'Custom Scent',
            'brand' => 'Custom Brand',
            'concentration' => 'Eau de Parfum',
            'category' => ['Signature Scent'],
            'size_ml' => 100,
            'remaining_ml' => 90,
            'season' => 'All Season',
            'top_notes' => 'Grapefruit',
            'heart_notes' => 'Geranium',
            'base_notes' => 'Vetiver',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => 4.8,
            'main_accords' => 'citrus, earthy, fresh spicy, aromatic, woody',
        ]);

        $storeResponse->assertRedirect(route('wardrobe'));
        $perfume = Perfume::where('name', 'Custom Scent')->firstOrFail();
        $this->assertEquals('citrus, earthy, fresh spicy, aromatic, woody', $perfume->main_accords);

        // Test update
        $updateResponse = $this->from('/wardrobe')->put('/wardrobe/'.$perfume->id, [
            'name' => 'Custom Scent Updated',
            'brand' => 'Custom Brand',
            'concentration' => 'Eau de Parfum',
            'category' => ['Signature Scent'],
            'size_ml' => 100,
            'remaining_ml' => 85,
            'season' => 'All Season',
            'top_notes' => 'Grapefruit',
            'heart_notes' => 'Geranium',
            'base_notes' => 'Vetiver',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => 4.9,
            'main_accords' => 'earthy, citrus, aromatic, woody',
        ]);

        $updateResponse->assertRedirect('/wardrobe');
        $perfume->refresh();
        $this->assertEquals('earthy, citrus, aromatic, woody', $perfume->main_accords);
    }

    /**
     * Test show page renders main accords properly.
     */
    public function test_perfume_show_page_renders_main_accords(): void
    {
        $perfume = Perfume::create([
            'name' => 'Ocean Breeze EDP',
            'brand' => 'Coast House',
            'concentration' => 'Eau de Parfum',
            'category' => 'Summer Freshies',
            'size_ml' => 100,
            'remaining_ml' => 100,
            'season' => 'Summer',
            'top_notes' => 'Sea Salt, Bergamot',
            'heart_notes' => 'Marine Accord, Driftwood',
            'base_notes' => 'White Musk',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.6,
            'main_accords' => 'marine, aquatic, citrus, salty, woody',
        ]);

        $response = $this->get('/wardrobe/'.$perfume->id);
        $response->assertStatus(200);
        $response->assertSee('marine');
        $response->assertSee('aquatic');
        $response->assertSee('citrus');
    }

    /**
     * Test wardrobe search finds perfumes by main accords.
     */
    public function test_wardrobe_search_finds_perfume_by_main_accords(): void
    {
        $perfume = Perfume::create([
            'name' => 'Unique Accord Flacon',
            'brand' => 'Maison Accord',
            'concentration' => 'Eau de Parfum',
            'category' => 'Fresh Citrus',
            'size_ml' => 100,
            'remaining_ml' => 100,
            'season' => 'Spring / Summer',
            'top_notes' => 'Bergamot',
            'heart_notes' => 'Neroli',
            'base_notes' => 'White Amber',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.5,
            'main_accords' => 'ozonic, mineral, salty, metallic',
        ]);

        $response = $this->get('/wardrobe?search=ozonic');
        $response->assertStatus(200);
        $response->assertSee('Unique Accord Flacon');

        $responseNotFound = $this->get('/wardrobe?search=nonexistentaccordxyz');
        $responseNotFound->assertStatus(200);
        $responseNotFound->assertDontSee('Unique Accord Flacon');
    }
}
