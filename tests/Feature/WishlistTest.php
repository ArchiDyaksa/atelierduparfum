<?php

namespace Tests\Feature;

use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_wishlist_tab_excludes_backup_bottles_and_shows_counts(): void
    {
        Wishlist::factory()->create([
            'name' => 'Grand Soir',
            'brand' => 'MFK',
            'status' => 'Wishlist',
        ]);

        Wishlist::factory()->create([
            'name' => 'Layton',
            'brand' => 'Parfums de Marly',
            'status' => 'Testing',
        ]);

        Wishlist::factory()->create([
            'name' => 'Slow Living',
            'brand' => 'Mykonos',
            'status' => 'Backup Bottle',
        ]);

        $response = $this->get(route('wishlist'));

        $response->assertStatus(200);
        $response->assertSee('Grand Soir');
        $response->assertSee('Layton');
        $response->assertDontSee('Slow Living');
        $response->assertViewHas('activeTab', 'wishlist');
        $response->assertViewHas('wishlistCount', 2);
        $response->assertViewHas('backupCount', 1);
    }

    public function test_backup_tab_shows_only_backup_bottles(): void
    {
        Wishlist::factory()->create([
            'name' => 'Baccarat Rouge 540',
            'brand' => 'MFK',
            'status' => 'Wishlist',
        ]);

        Wishlist::factory()->create([
            'name' => 'Slow Living',
            'brand' => 'Mykonos',
            'status' => 'Backup Bottle',
        ]);

        $response = $this->get(route('wishlist', ['tab' => 'backup']));

        $response->assertStatus(200);
        $response->assertSee('Slow Living');
        $response->assertDontSee('Baccarat Rouge 540');
        $response->assertViewHas('activeTab', 'backup');
    }

    public function test_store_update_and_delete_redirect_to_matching_tab(): void
    {
        $storeResponse = $this->post(route('wishlist.store'), [
            'name' => '9 PM Rebel',
            'brand' => 'Afnan',
            'type' => 'Full Bottle',
            'priority' => 'Must Have (High)',
            'status' => 'Backup Bottle',
            'blind_buy_risk' => 'Low Risk',
        ]);

        $storeResponse->assertRedirect(route('wishlist', ['tab' => 'backup']));

        $item = Wishlist::where('name', '9 PM Rebel')->firstOrFail();

        $updateResponse = $this->put(route('wishlist.update', $item), [
            'name' => '9 PM Rebel',
            'brand' => 'Afnan',
            'type' => 'Full Bottle',
            'priority' => 'Medium',
            'status' => 'Wishlist',
            'blind_buy_risk' => 'Low Risk',
        ]);

        $updateResponse->assertRedirect(route('wishlist', ['tab' => 'wishlist']));
        $this->assertEquals('Wishlist', $item->fresh()->status);

        $deleteResponse = $this->delete(route('wishlist.destroy', $item));
        $deleteResponse->assertRedirect(route('wishlist', ['tab' => 'wishlist']));
        $this->assertDatabaseMissing('wishlists', ['id' => $item->id]);
    }
}
