<?php

namespace Tests\Feature;

use App\Models\Perfume;
use App\Models\TopTenItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopTenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Perfume::factory()->count(15)->create([
            'season' => 'Panas terik / Cerah',
            'category' => 'Daily Driver, Summer Freshies',
        ]);

        Perfume::factory()->count(15)->create([
            'season' => 'Dingin / Hujan',
            'category' => 'Evening & Date Night, Warm Gourmands',
        ]);

        Perfume::factory()->count(15)->create([
            'season' => 'All Season',
        ]);
    }

    public function test_universal_top_ten_loads_and_ensures_ten_slots(): void
    {
        $response = $this->get(route('top10', ['list' => 'universal']));

        $response->assertStatus(200);
        $response->assertSee('Top 10 Parfum Siang');
        $response->assertSee('Top 10 Parfum Malam');
        $response->assertSee('Top 10 Parfum Versatile');

        $this->assertDatabaseCount('top_ten_items', 10);
        $this->assertEquals(10, TopTenItem::where('list_type', 'universal')->count());
    }

    public function test_lokal_top_ten_loads_and_ensures_ten_slots(): void
    {
        $response = $this->get(route('top10', ['list' => 'lokal']));

        $response->assertStatus(200);
        $response->assertSee('Top 10 Parfum Lokal');

        $this->assertEquals(10, TopTenItem::where('list_type', 'lokal')->count());
    }

    public function test_siang_top_ten_loads_and_ensures_ten_slots(): void
    {
        $response = $this->get(route('top10', ['list' => 'siang']));

        $response->assertStatus(200);
        $response->assertSee('Top 10 Parfum Siang');

        $items = TopTenItem::where('list_type', 'siang')->get();
        $this->assertCount(10, $items);
    }

    public function test_malam_top_ten_loads_and_ensures_ten_slots(): void
    {
        $response = $this->get(route('top10', ['list' => 'malam']));

        $response->assertStatus(200);
        $response->assertSee('Top 10 Parfum Malam');

        $items = TopTenItem::where('list_type', 'malam')->get();
        $this->assertCount(10, $items);
    }

    public function test_versatile_top_ten_loads_and_ensures_ten_slots(): void
    {
        $response = $this->get(route('top10', ['list' => 'versatile']));

        $response->assertStatus(200);
        $response->assertSee('Top 10 Parfum Versatile');

        $items = TopTenItem::with('perfume')->where('list_type', 'versatile')->get();
        $this->assertCount(10, $items);

        // Pastikan semua parfum yang otomatis diisi (pre-seeded) adalah All Season
        foreach ($items as $item) {
            if ($item->perfume) {
                $this->assertStringContainsStringIgnoringCase('all', $item->perfume->season);
            }
        }

        // Pastikan dropdown list hanya berisi parfum All Season
        $available = $response->viewData('availablePerfumes');
        foreach ($available as $perfume) {
            $this->assertStringContainsStringIgnoringCase('all', $perfume->season);
        }
    }

    public function test_can_update_and_swap_top_ten_rank_for_siang(): void
    {
        $this->get(route('top10', ['list' => 'siang']));

        $perfume = Perfume::where('season', 'Panas terik / Cerah')->first();

        $response = $this->post(route('top10.update', ['rank' => 1]), [
            'list_type' => 'siang',
            'perfume_id' => $perfume->id,
            'notes' => 'Aroma segar siang favorit.',
        ]);

        $response->assertRedirect(route('top10', ['list' => 'siang']));

        $rank1 = TopTenItem::where('list_type', 'siang')->where('rank', 1)->first();
        $this->assertEquals($perfume->id, $rank1->perfume_id);
        $this->assertEquals('Aroma segar siang favorit.', $rank1->notes);

        // Swap rank 1 down to rank 2
        $swapResponse = $this->post(route('top10.swap'), [
            'list_type' => 'siang',
            'rank' => 1,
            'direction' => 'down',
        ]);

        $swapResponse->assertRedirect(route('top10', ['list' => 'siang']));

        $rank2 = TopTenItem::where('list_type', 'siang')->where('rank', 2)->first();
        $this->assertEquals($perfume->id, $rank2->perfume_id);
    }

    public function test_can_update_and_swap_top_ten_rank_for_malam(): void
    {
        $this->get(route('top10', ['list' => 'malam']));

        $perfume = Perfume::where('season', 'Dingin / Hujan')->first();

        $response = $this->post(route('top10.update', ['rank' => 1]), [
            'list_type' => 'malam',
            'perfume_id' => $perfume->id,
            'notes' => 'Aroma malam manis & hangat.',
        ]);

        $response->assertRedirect(route('top10', ['list' => 'malam']));

        $rank1 = TopTenItem::where('list_type', 'malam')->where('rank', 1)->first();
        $this->assertEquals($perfume->id, $rank1->perfume_id);

        // Swap rank 1 down to rank 2
        $swapResponse = $this->post(route('top10.swap'), [
            'list_type' => 'malam',
            'rank' => 1,
            'direction' => 'down',
        ]);

        $swapResponse->assertRedirect(route('top10', ['list' => 'malam']));

        $rank2 = TopTenItem::where('list_type', 'malam')->where('rank', 2)->first();
        $this->assertEquals($perfume->id, $rank2->perfume_id);
    }

    public function test_can_update_and_swap_top_ten_rank_for_versatile(): void
    {
        $this->get(route('top10', ['list' => 'versatile']));

        $perfume = Perfume::where('season', 'All Season')->first();

        $response = $this->post(route('top10.update', ['rank' => 1]), [
            'list_type' => 'versatile',
            'perfume_id' => $perfume->id,
            'notes' => 'Aroma versatile favorit.',
        ]);

        $response->assertRedirect(route('top10', ['list' => 'versatile']));

        $rank1 = TopTenItem::where('list_type', 'versatile')->where('rank', 1)->first();
        $this->assertEquals($perfume->id, $rank1->perfume_id);
        $this->assertEquals('Aroma versatile favorit.', $rank1->notes);

        // Swap rank 1 down to rank 2
        $swapResponse = $this->post(route('top10.swap'), [
            'list_type' => 'versatile',
            'rank' => 1,
            'direction' => 'down',
        ]);

        $swapResponse->assertRedirect(route('top10', ['list' => 'versatile']));

        $rank2 = TopTenItem::where('list_type', 'versatile')->where('rank', 2)->first();
        $this->assertEquals($perfume->id, $rank2->perfume_id);
    }
}
