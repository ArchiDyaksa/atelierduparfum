<?php

namespace Tests\Feature;

use App\Models\Perfume;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test homepage showcase renders successfully.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Perfume::create([
            'name' => 'Royal Oud Absolu',
            'brand' => 'Atelier d\'Orient',
            'concentration' => 'Extrait de Parfum',
            'category' => 'Signature Scent',
            'size_ml' => 100,
            'remaining_ml' => 90,
            'season' => 'All Season',
            'longevity' => 'Beast Mode (12h+)',
            'sillage' => 'Heavy',
            'rating' => 5.0,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('My Fragrance');
        $response->assertSee('Wardrobe');
    }

    /**
     * Test wardrobe route works.
     */
    public function test_wardrobe_page_is_accessible(): void
    {
        $response = $this->get('/wardrobe');
        $response->assertStatus(200);
        $response->assertSee('Koleksi Wardrobe');
    }

    /**
     * Test wardrobe sorting and category filtering work.
     */
    public function test_wardrobe_sorting_and_filtering_work(): void
    {
        Perfume::create([
            'name' => 'Alpha Perfume',
            'brand' => 'Brand A',
            'concentration' => 'Eau de Parfum',
            'category' => 'Gourmand, Summer Freshies',
            'size_ml' => 100,
            'remaining_ml' => 20,
            'season' => 'Panas terik / Cerah',
            'top_notes' => 'Bergamot',
            'heart_notes' => 'Rose',
            'base_notes' => 'Amber',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => 3.5,
        ]);

        Perfume::create([
            'name' => 'Omega Perfume',
            'brand' => 'Brand Z',
            'concentration' => 'Extrait de Parfum',
            'category' => 'Date Night, Woody',
            'size_ml' => 50,
            'remaining_ml' => 45,
            'season' => 'Dingin / Hujan',
            'top_notes' => 'Cardamom',
            'heart_notes' => 'Iris',
            'base_notes' => 'Oud',
            'longevity' => 'Eternal (12h+)',
            'sillage' => 'Enormous',
            'rating' => 4.9,
        ]);

        // Test sorting by rating descending
        $responseRating = $this->get('/wardrobe?sort=rating_desc');
        $responseRating->assertStatus(200);
        $responseRating->assertSeeInOrder(['Omega Perfume', 'Alpha Perfume']);

        // Test sorting by remaining volume ascending (sisa terendah)
        $responseRemaining = $this->get('/wardrobe?sort=remaining_asc');
        $responseRemaining->assertStatus(200);
        $responseRemaining->assertSeeInOrder(['Alpha Perfume', 'Omega Perfume']);

        // Test filtering by category chip
        $responseCategory = $this->get('/wardrobe?category=Gourmand');
        $responseCategory->assertStatus(200);
        $responseCategory->assertSee('Alpha Perfume');
        $responseCategory->assertDontSee('Omega Perfume');

        // Test filtering by favorite / koleksi utama (only is_favorite=1)
        Perfume::create([
            'name' => 'Favorited Perfume',
            'brand' => 'Brand Fav',
            'concentration' => 'Eau de Parfum',
            'category' => 'Signature Scent, Floral',
            'size_ml' => 100,
            'remaining_ml' => 90,
            'season' => 'All Season',
            'is_favorite' => 1,
            'top_notes' => 'Rose',
            'heart_notes' => 'Jasmine',
            'base_notes' => 'Musk',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.8,
        ]);

        Perfume::create([
            'name' => 'Non Favorite Perfume',
            'brand' => 'Brand NonFav',
            'concentration' => 'Eau de Parfum',
            'category' => 'Signature Scent, Fresh',
            'size_ml' => 100,
            'remaining_ml' => 90,
            'season' => 'All Season',
            'is_favorite' => 0,
            'top_notes' => 'Lemon',
            'heart_notes' => 'Mint',
            'base_notes' => 'Cedar',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.0,
        ]);

        $responseFavorite = $this->get('/wardrobe?category=is_favorite');
        $responseFavorite->assertStatus(200);
        $responseFavorite->assertSee('Favorited Perfume');
        $responseFavorite->assertDontSee('Non Favorite Perfume');
    }

    /**
     * Test sotd route works.
     */
    public function test_sotd_page_is_accessible(): void
    {
        $response = $this->get('/sotd');
        $response->assertStatus(200);
        $response->assertSee('Scent of the');
    }

    /**
     * Test notes route works.
     */
    public function test_notes_page_is_accessible(): void
    {
        $response = $this->get('/notes');
        $response->assertStatus(200);
        $response->assertSee('Piramida Aroma');
    }

    /**
     * Test wishlist route works.
     */
    public function test_wishlist_page_is_accessible(): void
    {
        $response = $this->get('/wishlist');
        $response->assertStatus(200);
        $response->assertSee('Wishlist');
    }

    /**
     * Test analytics route works.
     */
    public function test_analytics_page_is_accessible(): void
    {
        $response = $this->get('/analytics');
        $response->assertStatus(200);
        $response->assertSee('Vault Insights');
    }

    /**
     * Test perfume can be updated.
     */
    public function test_perfume_can_be_updated(): void
    {
        $perfume = Perfume::create([
            'name' => 'Original Scent',
            'brand' => 'Maison Test',
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver',
            'size_ml' => 100,
            'remaining_ml' => 80,
            'season' => 'All Season',
            'top_notes' => 'Lemon, Bergamot',
            'heart_notes' => 'Lavender',
            'base_notes' => 'Cedar',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.5,
        ]);

        $response = $this->put("/wardrobe/{$perfume->id}", [
            'name' => 'Updated Scent Name',
            'brand' => 'Maison Test Luxury',
            'concentration' => 'Extrait de Parfum',
            'category' => 'Signature Scent',
            'size_ml' => 100,
            'remaining_ml' => 75,
            'season' => 'Winter / Fall',
            'top_notes' => 'Cardamom, Mandarin',
            'heart_notes' => 'Coffee, Dates, Honey',
            'base_notes' => 'Vanilla, Amber',
            'longevity' => 'Eternal (12h+)',
            'sillage' => 'Intense',
            'rating' => 4.9,
            'is_favorite' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('perfumes', [
            'id' => $perfume->id,
            'name' => 'Updated Scent Name',
            'brand' => 'Maison Test Luxury',
            'concentration' => 'Extrait de Parfum',
            'rating' => 4.9,
            'is_favorite' => 1,
        ]);

        // Test unchecking is_favorite
        $responseUncheck = $this->put("/wardrobe/{$perfume->id}", [
            'name' => 'Updated Scent Name',
            'brand' => 'Maison Test Luxury',
            'concentration' => 'Extrait de Parfum',
            'category' => ['Daily Driver'],
            'size_ml' => 100,
            'remaining_ml' => 75,
            'season' => 'Winter / Fall',
            'longevity' => 'Eternal (12h+)',
            'sillage' => 'Intense',
            'rating' => 4.9,
            // is_favorite omitted (checkbox unchecked)
        ]);

        $responseUncheck->assertRedirect();
        $perfume->refresh();
        $this->assertFalse($perfume->is_favorite);
    }

    /**
     * Test perfume can be updated with multi-category array and with comma rating.
     */
    public function test_perfume_can_be_updated_with_category_array_and_fallback(): void
    {
        $perfume = Perfume::create([
            'name' => 'Original Multi Scent',
            'brand' => 'Maison Multi',
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver, Summer Freshies',
            'size_ml' => 50,
            'remaining_ml' => 40,
            'season' => 'Spring / Summer',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.2,
        ]);

        // Test with category array and comma rating '4,7'
        $response = $this->put("/wardrobe/{$perfume->id}", [
            'name' => 'Updated Multi Scent',
            'brand' => 'Maison Multi Luxury',
            'concentration' => 'Extrait de Parfum',
            'category' => ['Daily Driver', 'Summer Freshies'],
            'size_ml' => 50,
            'remaining_ml' => 35,
            'season' => 'Spring / Summer',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => '4,7',
        ]);

        $response->assertRedirect();
        $perfume->refresh();
        $this->assertEquals('Updated Multi Scent', $perfume->name);
        $this->assertEquals(4.7, $perfume->rating);
        $this->assertStringContainsString('Daily Driver', $perfume->category);
        $this->assertStringContainsString('Summer Freshies', $perfume->category);

        // Test with empty category (fallback to existing category)
        $response2 = $this->put("/wardrobe/{$perfume->id}", [
            'name' => 'Updated Multi Scent Fallback',
            'brand' => 'Maison Multi Luxury',
            'concentration' => 'Extrait de Parfum',
            'category' => [],
            'size_ml' => 50,
            'remaining_ml' => 35,
            'season' => 'Spring / Summer',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => 4.8,
        ]);

        $response2->assertRedirect();
        $perfume->refresh();
        $this->assertEquals('Updated Multi Scent Fallback', $perfume->name);
        $this->assertNotEmpty($perfume->category);
    }

    /**
     * Test perfume can be deleted.
     */
    public function test_perfume_can_be_deleted(): void
    {
        $perfume = Perfume::create([
            'name' => 'Scent to Delete',
            'brand' => 'Maison Delete',
            'concentration' => 'Eau de Toilette',
            'category' => 'Daily Driver',
            'size_ml' => 50,
            'remaining_ml' => 20,
            'season' => 'Summer',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 3.5,
        ]);

        $response = $this->delete(route('wardrobe.destroy', $perfume));

        $response->assertRedirect('/wardrobe');
        $this->assertDatabaseMissing('perfumes', [
            'id' => $perfume->id,
        ]);
    }

    /**
     * Test hero video can be uploaded.
     */
    public function test_hero_video_can_be_uploaded(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('my_fragrance_video.mp4', 500, 'video/mp4');

        $response = $this->post('/hero-video', [
            'video' => $file,
        ]);

        $response->assertSessionHas('success');
    }

    /**
     * Test wishlist item can be deleted.
     */
    public function test_wishlist_item_can_be_deleted(): void
    {
        $wishlist = Wishlist::create([
            'name' => 'Grand Soir',
            'brand' => 'Maison Francis Kurkdjian',
            'type' => 'Full Bottle',
            'priority' => 'Must Have (High)',
            'status' => 'Wishlist',
            'blind_buy_risk' => 'Low Risk',
        ]);

        $response = $this->delete("/wishlist/{$wishlist->id}");

        $response->assertRedirect('/wishlist');
        $this->assertDatabaseMissing('wishlists', [
            'id' => $wishlist->id,
        ]);
    }

    /**
     * Test wishlist can be filtered by status and priority.
     */
    public function test_wishlist_can_be_filtered_by_status_and_priority(): void
    {
        $item1 = Wishlist::create([
            'name' => 'Backup Bottle Test Item',
            'brand' => 'Test House',
            'type' => 'Full Bottle',
            'priority' => 'Must Have (High)',
            'status' => 'Backup Bottle',
            'blind_buy_risk' => 'Low Risk',
        ]);

        $item2 = Wishlist::create([
            'name' => 'Sample Test Item',
            'brand' => 'Test House',
            'type' => 'Discovery Sample (2ml)',
            'priority' => 'Low / Curious',
            'status' => 'Testing',
            'blind_buy_risk' => 'Moderate',
        ]);

        $responseStatus = $this->get('/wishlist?status=Backup+Bottle');
        $responseStatus->assertStatus(200);
        $responseStatus->assertSee('Backup Bottle Test Item');
        $responseStatus->assertDontSee('Sample Test Item');

        $responsePriority = $this->get('/wishlist?priority=Low+%2F+Curious');
        $responsePriority->assertStatus(200);
        $responsePriority->assertSee('Sample Test Item');
        $responsePriority->assertDontSee('Backup Bottle Test Item');

        $item1->delete();
        $item2->delete();
    }

    /**
     * Test wishlist item can be updated.
     */
    public function test_wishlist_item_can_be_updated(): void
    {
        $wishlist = Wishlist::create([
            'name' => 'Initial Wishlist',
            'brand' => 'Initial Brand',
            'type' => 'Full Bottle',
            'priority' => 'Medium',
            'status' => 'Wishlist',
            'blind_buy_risk' => 'Moderate',
        ]);

        $response = $this->put("/wishlist/{$wishlist->id}", [
            'name' => 'Updated Wishlist Name',
            'brand' => 'Updated Brand',
            'type' => 'Full Bottle',
            'priority' => 'Must Have (High)',
            'status' => 'Backup Bottle',
            'blind_buy_risk' => 'Low Risk',
        ]);

        $response->assertRedirect('/wishlist');
        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'name' => 'Updated Wishlist Name',
            'status' => 'Backup Bottle',
            'priority' => 'Must Have (High)',
        ]);

        $wishlist->delete();
    }

    /**
     * Test perfume image can be updated via upload.
     */
    public function test_perfume_image_can_be_updated_via_upload(): void
    {
        $perfume = Perfume::create([
            'name' => 'Initial Bottle',
            'brand' => 'Maison Initiale',
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver',
            'size_ml' => 100,
            'remaining_ml' => 80,
            'season' => 'All Season',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.5,
            'image_url' => '/images/hero-perfume.jpg',
        ]);

        $imageFile = UploadedFile::fake()->create('my_flacon.jpg', 50, 'image/jpeg');

        $response = $this->put("/wardrobe/{$perfume->id}", [
            'name' => 'Updated Bottle With Image',
            'brand' => 'Maison Initiale',
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver',
            'size_ml' => 100,
            'remaining_ml' => 80,
            'season' => 'All Season',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.5,
            'image' => $imageFile,
        ]);

        $response->assertSessionHas('success');
        $perfume->refresh();
        $this->assertStringStartsWith('/images/perfumes/perfume_', $perfume->image_url);
    }

    /**
     * Test perfume show page displays multiple perfumers as separate rows when separated by comma.
     */
    public function test_perfume_show_displays_multiple_perfumers_as_rows(): void
    {
        $perfume = Perfume::create([
            'name' => 'Tuscan Leather Tribute',
            'brand' => 'Tom Ford',
            'concentration' => 'Eau de Parfum',
            'category' => 'Evening & Date Night',
            'size_ml' => 100,
            'remaining_ml' => 75,
            'season' => 'Dingin / Hujan',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => 4.8,
            'perfumer' => 'Quentin Bisch, Christophe Raynaud, Jordi Fernandez',
            'year_released' => 2021,
        ]);

        $response = $this->get(route('wardrobe.show', $perfume));

        $response->assertStatus(200);
        $response->assertSee('Perfumer');
        $response->assertSee('Quentin Bisch');
        $response->assertSee('Christophe Raynaud');
        $response->assertSee('Jordi Fernandez');
        $response->assertSee('The noses behind this fragrance are');
    }

    /**
     * Test perfume with 0 ml shows blurred image and HABIS overlay on wardrobe and show pages.
     */
    public function test_empty_perfume_displays_blur_and_habis_text(): void
    {
        $perfume = Perfume::create([
            'name' => 'Empty Bottle Test',
            'brand' => 'Maison Vide',
            'concentration' => 'Eau de Parfum',
            'category' => 'Daily Driver',
            'size_ml' => 100,
            'remaining_ml' => 0,
            'season' => 'All Season',
            'longevity' => 'Moderate (5-7h)',
            'sillage' => 'Moderate',
            'rating' => 4.2,
        ]);

        $wardrobeResponse = $this->get(route('wardrobe'));
        $wardrobeResponse->assertStatus(200);
        $wardrobeResponse->assertSee('HABIS');
        $wardrobeResponse->assertSee('blur-[1.5px]');
        $wardrobeResponse->assertSee('(Habis)');

        $showResponse = $this->get(route('wardrobe.show', $perfume));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('HABIS');
        $showResponse->assertSee('blur-[1.5px]');
    }

    /**
     * Test perfume can be added even without selecting category checkbox and with 2-decimal rating.
     */
    public function test_perfume_can_be_stored_with_default_category_and_decimal_rating(): void
    {
        $response = $this->post(route('wardrobe.store'), [
            'name' => 'Test Add Flacon',
            'brand' => 'Maison Test',
            'concentration' => 'Eau de Parfum',
            'size_ml' => 100,
            'remaining_ml' => 100,
            'season' => 'All Season',
            'longevity' => 'Long Lasting (8-10h)',
            'sillage' => 'Strong',
            'rating' => '4.75',
        ]);

        $response->assertRedirect(route('wardrobe'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('perfumes', [
            'name' => 'Test Add Flacon',
            'brand' => 'Maison Test',
            'category' => 'Daily Driver',
            'rating' => 4.75,
        ]);
    }
}
