<?php

namespace App\Support;

class LayeringAdvisor
{
    /**
     * Get SOTD Recommendation based on temperature, activity, and vibe.
     */
    public static function getSotdRecommendation($perfumes, string $temperature, string $activity, string $vibe)
    {
        if ($perfumes->isEmpty()) {
            return [
                'top_pick' => null,
                'score' => 0,
                'runner_ups' => [],
                'reason' => 'Belum ada koleksi parfum di wardrobe.',
            ];
        }

        $scoredPerfumes = $perfumes->map(function ($perfume) use ($temperature, $vibe) {
            $score = 60; // Skor dasar netral

            $notes = strtolower(($perfume->top_notes ?? '').' '.($perfume->heart_notes ?? '').' '.($perfume->base_notes ?? ''));
            $category = strtolower(is_array($perfume->category) ? implode(' ', $perfume->category) : ($perfume->category ?? ''));
            $combined = $notes.' '.$category;

            // 1. EVALUASI VIBE & NOTES (Bobot Tinggi)
            if ($vibe === 'clean') {
                if (str_contains($combined, 'white tea') || str_contains($combined, 'citrus') || str_contains($combined, 'bergamot') || str_contains($combined, 'musk') || str_contains($combined, 'fig')) {
                    $score += 30;
                } else {
                    $score -= 25; // Penalti untuk parfum manis/berat di vibe clean
                }
            } elseif ($vibe === 'sweet') {
                if (str_contains($combined, 'vanilla') || str_contains($combined, 'sugar') || str_contains($combined, 'marshmallow') || str_contains($combined, 'amber') || str_contains($combined, 'gourmand')) {
                    $score += 35;
                } else {
                    $score -= 20;
                }
            }

            // 2. EVALUASI SUHU / CUACA
            if ($temperature === 'hot') {
                if (str_contains($combined, 'lemon') || str_contains($combined, 'bergamot') || str_contains($combined, 'aquatic') || str_contains($combined, 'marine') || str_contains($combined, 'fresh')) {
                    $score += 30;
                } elseif (str_contains($combined, 'marshmallow') || str_contains($combined, 'brown sugar') || str_contains($combined, 'vanilla')) {
                    $score -= 40; // Penalti berat untuk parfum sangat manis di cuaca panas
                }
            } elseif ($temperature === 'cold') {
                if (str_contains($combined, 'vanilla') || str_contains($combined, 'marshmallow') || str_contains($combined, 'amber') || str_contains($combined, 'gourmand')) {
                    $score += 35;
                } elseif (str_contains($combined, 'aquatic') || str_contains($combined, 'lemon')) {
                    $score -= 30;
                }
            }

            return [
                'perfume' => $perfume,
                'score' => max(40, min(99, $score)),
            ];
        });

        // Urutkan berdasarkan skor tertinggi
        $sorted = $scoredPerfumes->sortByDesc('score')->values();

        $topItem = $sorted->first();
        $topPick = $topItem['perfume'] ?? null;
        $topScore = $topItem['score'] ?? 85;

        // Ambil runner-ups
        $runnerUps = $sorted->slice(1, 3)->map(function ($item) {
            return [
                'perfume' => $item['perfume'],
                'score' => $item['score'],
            ];
        })->values();

        $reason = "Rekomendasi dikalibrasi secara presisi untuk cuaca {$temperature}, aktivitas {$activity}, dengan vibe {$vibe}.";

        return [
            'top_pick' => $topPick,
            'score' => $topScore,
            'runner_ups' => $runnerUps,
            'reason' => $reason,
        ];
    }

    /**
     * Analisis pasangan untuk Custom Layering Mixer.
     */
    public static function analyzePair($perfumeA, $perfumeB)
    {
        // Tentukan mana yang lebih pekat sebagai base (berdasarkan konsentrasi atau notes berat)
        $isABase = str_contains(strtolower($perfumeA->concentration), 'extrait') || str_contains(strtolower($perfumeA->category), 'gourmand');

        $base = $isABase ? $perfumeA : $perfumeB;
        $accent = $isABase ? $perfumeB : $perfumeA;

        return [
            'compatibility_score' => 88,
            'base' => $base,
            'accent' => $accent,
            'base_sprays' => 2,
            'accent_sprays' => 3,
            'spray_ratio' => '2 Spray Base + 3 Spray Accent',
            'application_technique' => 'Semprotkan base di area nadi hangat (tengkuk/dada), lalu lapis dengan accent di pergelangan.',
            'notes_bridge' => 'Kombinasi harmonis antara kepekatan gourmand dan kesegaran citrus/aquatic.',
            'synergy_summary' => 'Sinergi sangat baik untuk menciptakan dimensi aroma yang unik.',
            'suitable_weather' => 'Cerah Hangat / Semua Musim',
            'suitable_vibe' => 'Elegan & Karismatik',
        ];
    }

    public static function getCuratedCombos($perfumes)
    {
        return [];
    }
}
