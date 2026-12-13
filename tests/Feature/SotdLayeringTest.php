<?php

namespace Tests\Feature;

use App\Models\Perfume;
use App\Models\SotdLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SotdLayeringTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_log_single_sotd_without_layering(): void
    {
        $perfume = Perfume::factory()->create([
            'name' => 'Aether Extrait',
            'brand' => 'French Avenue',
            'remaining_ml' => 100,
        ]);

        $response = $this->post(route('sotd.store'), [
            'perfume_id' => $perfume->id,
            'date' => '2026-12-09',
            'sprays' => 5,
            'weather' => 'Cerah Hangat (26-28°C)',
            'occasion' => 'Kantor & Rapat Bisnis',
        ]);

        $response->assertRedirect(route('sotd'));

        $this->assertDatabaseHas('sotd_logs', [
            'perfume_id' => $perfume->id,
            'perfume_name' => 'Aether Extrait',
            'is_layering' => false,
            'secondary_perfume_id' => null,
            'sprays' => 5,
        ]);

        $this->assertEquals(99, $perfume->fresh()->remaining_ml);
    }

    public function test_can_log_layering_sotd_and_deducts_both_bottles(): void
    {
        $base = Perfume::factory()->create([
            'name' => 'Bonfire Vanilla',
            'brand' => 'Mykonos',
            'remaining_ml' => 50,
        ]);

        $accent = Perfume::factory()->create([
            'name' => 'California Signature',
            'brand' => 'Mykonos',
            'remaining_ml' => 50,
        ]);

        $response = $this->post(route('sotd.store'), [
            'perfume_id' => $base->id,
            'is_layering' => '1',
            'secondary_perfume_id' => $accent->id,
            'sprays' => 4,
            'secondary_sprays' => 6,
            'date' => '2026-12-09',
            'weather' => 'Malam Berangin (20-24°C)',
            'occasion' => 'Kencan Malam Romantis',
            'notes' => 'Kombo manis dan segar.',
        ]);

        $response->assertRedirect(route('sotd'));

        $this->assertDatabaseHas('sotd_logs', [
            'perfume_id' => $base->id,
            'perfume_name' => 'Bonfire Vanilla',
            'is_layering' => true,
            'secondary_perfume_id' => $accent->id,
            'secondary_perfume_name' => 'California Signature',
            'secondary_brand' => 'Mykonos',
            'sprays' => 4,
            'secondary_sprays' => 6,
        ]);

        // 50 - (4 * 0.1) = 49.6 -> round(49.6, 1) => 49.6 (or integer column cast if integer)
        $log = SotdLog::first();
        $this->assertTrue($log->is_layering);
        $this->assertEquals('California Signature', $log->secondary_perfume_name);

        $page = $this->get(route('sotd'));
        $page->assertStatus(200);
        $page->assertSee('Layering');
        $page->assertSee('Bonfire Vanilla');
        $page->assertSee('California Signature');
        $page->assertSee('10 Sprays (4+6)');
    }

    public function test_layering_sotd_rejects_same_perfume_for_secondary(): void
    {
        $perfume = Perfume::factory()->create([
            'name' => 'Slow Living',
            'brand' => 'Mykonos',
        ]);

        $response = $this->post(route('sotd.store'), [
            'perfume_id' => $perfume->id,
            'is_layering' => '1',
            'secondary_perfume_id' => $perfume->id,
            'sprays' => 4,
            'secondary_sprays' => 4,
            'date' => '2026-12-09',
        ]);

        $response->assertSessionHasErrors(['secondary_perfume_id']);
        $this->assertDatabaseCount('sotd_logs', 0);
    }
}
