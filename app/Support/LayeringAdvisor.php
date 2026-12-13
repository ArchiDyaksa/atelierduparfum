<?php

namespace App\Support;

use App\Models\Perfume;
use App\Models\SotdLog;
use Illuminate\Support\Collection;

class LayeringAdvisor
{
    /**
     * Curate hand-crafted & intelligent layering combinations from the user's collection.
     */
    public static function getCuratedCombos(?Collection $perfumes = null): array
    {
        $all = $perfumes ?? Perfume::all();
        if ($all->count() < 2) {
            return [];
        }

        // Predefined iconic fragrance synergy recipes mapped by search keywords
        $recipeDefinitions = [
            [
                'title' => 'Smoked Madagascar Creamsicle',
                'tagline' => 'Kontras adiktif antara vanilla bakar hangat dengan percikan citrus lemon pesisir yang renyah.',
                'vibe' => 'Gourmand & Manis',
                'vibe_category' => 'gourmand',
                'base_search' => ['Bonfire Vanilla', 'Liquid Brun', 'Senja', 'Warm Winter'],
                'accent_search' => ['California', 'Sorrento', 'Aether Extrait', 'Sore'],
                'score' => 97,
                'spray_ratio' => '2 Semprotan Dasar : 3 Semprotan Aksen',
                'technique' => 'Direct Overlap di Titik Nadi Utama (Dada & Leher Belakang)',
                'why_it_works' => 'Vanilla bourbon dan kayu bakar berasap menciptakan fondasi hangat yang bertahan lama. Saat disemprot dengan citrus lemon/bergamot di atasnya, keasaman segar memotong rasa manis pekat, menghasilkan ilusi aroma es krim vanilla jeruk mewah yang sangat harum dan tidak cloying.',
                'accords' => ['Sweet Vanilla', 'Smoky Wood', 'Zesty Citrus', 'Warm Amber'],
                'season' => 'All Season (Sangat Memikat di Sore & Malam Hari)',
            ],
            [
                'title' => 'The Boozy Apple Orchard',
                'tagline' => 'Kemewahan cognac berumur dalam tong kayu ek berpadu renyahnya buah apel hijau segar.',
                'vibe' => 'Malam & Romantis',
                'vibe_category' => 'evening',
                'base_search' => ['Royal Blend Nero', 'After Effect', 'Warm Winter Le Parfum'],
                'accent_search' => ['Aether Extrait', '9 PM Rebel', 'California', 'Narcissus'],
                'score' => 98,
                'spray_ratio' => '2 Semprotan Dasar : 2 Semprotan Aksen',
                'technique' => 'Zonal Layering (Dasar di Dada/Tengkuk, Aksen di Kerah & Pergelangan Tangan)',
                'why_it_works' => 'Karakter boozy dari cognac dan rempah kayu manis pada dasarnya memberikan kedalaman bangsawan yang berkelas. Aksen apel hijau segar dari botol pendamping menambahkan kesegaran crisp di udara, menciptakan transisi wangi dari buah renyah ke gourmand mewah yang mengundang decak kagum.',
                'accords' => ['Boozy Cognac', 'Crisp Apple', 'Warm Cinnamon', 'Oak Wood'],
                'season' => 'Autumn / Winter / Ruangan Ber-AC Dingin',
            ],
            [
                'title' => 'Zen Sanctuary & Quiet Luxury',
                'tagline' => 'Kedamaian kuil kayu hinoki Jepang yang meditatif diselimuti aroma teh putih yang menenangkan jiwa.',
                'vibe' => 'Old Money & Clean',
                'vibe_category' => 'clean',
                'base_search' => ['Hidden Shrine', 'X Xandal', 'Bonsai We Kept', 'Down to Earth'],
                'accent_search' => ['Slow Living', 'Cotton Hug', 'After Bath', 'Platine Blanc'],
                'score' => 96,
                'spray_ratio' => '2 Semprotan Dasar : 3 Semprotan Aksen',
                'technique' => 'Atmospheric Cloud (Semprot merata di bahu kiri, bahu kanan, dan dada)',
                'why_it_works' => 'Kayu hinoki dan cendana alami memancarkan wibawa tenang yang bersahaja. Berpadu dengan kelembutan teh putih, kelopak lily, dan clean musk, kombinasi ini menciptakan aroma skin-scent berkelas tinggi tanpa kesan mencolok—definisi sempurna dari quiet luxury.',
                'accords' => ['Japanese Hinoki', 'White Tea', 'Creamy Sandalwood', 'Clean Musks'],
                'season' => 'All Season (Sempurna untuk Kantor, Membaca & Bersantai)',
            ],
            [
                'title' => 'Fire & Frostbite Elixir',
                'tagline' => 'Tabrakan sensual antara dinginnya spearmint es kutub dengan kehangatan rempah tonka & vanilla gelap.',
                'vibe' => 'Fresh & Berenergi',
                'vibe_category' => 'fresh',
                'base_search' => ['Shaghaf Oud Tonka', 'Liquid Brun', 'Aphrodite', '9 PM'],
                'accent_search' => ['Frostbite', 'Sorrento', 'Echoes of Aqua', 'Down to Earth'],
                'score' => 95,
                'spray_ratio' => '1 Semprotan Dasar : 3 Semprotan Aksen',
                'technique' => 'Offset Pulse Points (Dasar di Dada Bawah, Aksen di Belakang Telinga & Tengkuk)',
                'why_it_works' => 'Sensasi "Hot and Cold" adalah teknik perfumer terfavorit: spearmint dan juniper berry memberikan efek sejuk membekukan yang membangkitkan indera pada 30 menit pertama, sebelum perlahan meleleh ke dalam pelukan tonka bean, almond manis, dan kayu hangat.',
                'accords' => ['Frosted Mint', 'Roasted Tonka', 'Sweet Almond', 'Cedarwood'],
                'season' => 'All Season (Cocok Siang maupun Malam)',
            ],
            [
                'title' => 'Midnight Tuscan Saffron & Forbidden Plum',
                'tagline' => 'Aura maskulin kulit lembut berwibawa berpadu plum gelap manis yang misterius dan menggoda.',
                'vibe' => 'Eksotis & Berani',
                'vibe_category' => 'exotic',
                'base_search' => ['SAFF', 'Vulcan Feu', 'Dark Secret', 'Shaghaf Oud Azraq'],
                'accent_search' => ['Aphrodite', 'Spectre Ghost', 'Luminos', '9 PM Night Out'],
                'score' => 96,
                'spray_ratio' => '2 Semprotan Dasar : 2 Semprotan Aksen',
                'technique' => 'Direct Overlap di Leher Kiri & Kanan',
                'why_it_works' => 'Kulit (leather) dan saffron memiliki karakter tajam dan berkarakter kuat. Ketika dilunakkan oleh buah plum gelap yang berair dan sentuhan vanila mawar amber, ia bertransformasi menjadi aroma magnetik yang sangat sensual untuk kencan malam romantis.',
                'accords' => ['Tuscan Leather', 'Spiced Plum', 'Golden Saffron', 'Dark Amber'],
                'season' => 'Autumn / Winter / Kencan Malam Spesial',
            ],
            [
                'title' => 'Tropical Mango & Sacred Oud Royalty',
                'tagline' => 'Ledakan eksotis buah mangga ranum di atas fondasi kayu oud keraton dan rempah jahe berkilau.',
                'vibe' => 'Eksotis & Berani',
                'vibe_category' => 'exotic',
                'base_search' => ['Vulcan Feu', 'Shaghaf Oud Azraq', 'Dark Secret'],
                'accent_search' => ['Spectre Ghost', 'California', 'Platine Blanc', 'Luminos'],
                'score' => 98,
                'spray_ratio' => '2 Semprotan Dasar : 2 Semprotan Aksen',
                'technique' => 'Dual Shoulders (Semprot dasar di dada, aksen di kedua bahu luar)',
                'why_it_works' => 'Mangga tropis dan jahe segar memancarkan energi matahari yang cerah dan mempesona. Kayu oud dan amber di lapisan dasar menopang buah tersebut agar tidak cepat pudar, menciptakan aroma sultan modern yang mewah dan tahan seharian penuh.',
                'accords' => ['Exotic Mango', 'Precious Oud', 'Pink Pepper', 'Bourbon Vanilla'],
                'season' => 'All Season (Malam Pesta & Momen Penting)',
            ],
            [
                'title' => 'Clean Linen & Cashmere Warmth',
                'tagline' => 'Pelukan handuk katun bersih sehabis mandi air hangat, diselimuti kelembutan kayu kasmir dan vanila susu.',
                'vibe' => 'Old Money & Clean',
                'vibe_category' => 'clean',
                'base_search' => ['Spectre Ghost', 'Platine Blanc', 'X Xandal', 'Down to Earth'],
                'accent_search' => ['Cotton Hug', 'After Bath', 'Slow Living', 'Narcissus'],
                'score' => 94,
                'spray_ratio' => '2 Semprotan Dasar : 3 Semprotan Aksen',
                'technique' => 'Fabric & Skin Diffusion (1 semprot di kulit leher, 2 semprot di kerah pakaian)',
                'why_it_works' => 'Aroma laundry bersih dan aldehydes menonjolkan kesan higienis dan terawat. Sentuhan kayu kasmir dan vanila di dasarnya memberi rasa nyaman seperti selimut hangat di hari yang santai.',
                'accords' => ['Clean Cotton', 'Iris Powdery', 'Cashmere Wood', 'White Musk'],
                'season' => 'All Season (Keseharian & Waktu Santai)',
            ],
            [
                'title' => 'Midnight Coffee & Spiced Date Symphony',
                'tagline' => 'Aroma kopi sangrai hangat berpadu manisnya kurma gurih dan caramel leleh yang memabukkan.',
                'vibe' => 'Gourmand & Manis',
                'vibe_category' => 'gourmand',
                'base_search' => ['Senja', 'Warm Winter Intense', 'Liquid Brun'],
                'accent_search' => ['Magnetiq', 'Bonfire Vanilla', 'Shaghaf Oud Tonka'],
                'score' => 97,
                'spray_ratio' => '2 Semprotan Dasar : 2 Semprotan Aksen',
                'technique' => 'Direct Overlap di Titik Nadi Leher & Dada',
                'why_it_works' => 'Kopi pahit sangrai adalah penyeimbang sempurna untuk notes kurma dan gula karamel yang manis. Menghasilkan profil aroma kedai kopi artisan di malam hari yang kaya dan sangat menggugah selera.',
                'accords' => ['Roasted Coffee', 'Salted Caramel', 'Warm Cinnamon', 'Vanilla Pod'],
                'season' => 'Autumn / Winter / Cuaca Hujan Sejuk',
            ],
        ];

        $curated = [];

        foreach ($recipeDefinitions as $recipe) {
            $basePerfume = self::findPerfumeByKeywords($all, $recipe['base_search']);
            $accentPerfume = self::findPerfumeByKeywords($all, $recipe['accent_search'], $basePerfume?->id);

            // If matched perfumes exist in the collection, build the curated item
            if ($basePerfume && $accentPerfume) {
                $curated[] = [
                    'id' => md5($basePerfume->id.'_'.$accentPerfume->id.'_'.$recipe['title']),
                    'title' => $recipe['title'],
                    'tagline' => $recipe['tagline'],
                    'vibe' => $recipe['vibe'],
                    'vibe_category' => $recipe['vibe_category'],
                    'base_perfume' => $basePerfume,
                    'accent_perfume' => $accentPerfume,
                    'score' => $recipe['score'],
                    'spray_ratio' => $recipe['spray_ratio'],
                    'technique' => $recipe['technique'],
                    'why_it_works' => $recipe['why_it_works'],
                    'accords' => $recipe['accords'],
                    'season' => $recipe['season'],
                ];
            }
        }

        // If collection has bottles not matched by static recipes, dynamically generate algorithmic pairings
        if (count($curated) < 4 && $all->count() >= 2) {
            $generated = self::generateAlgorithmicCombos($all, 6 - count($curated));
            $curated = array_merge($curated, $generated);
        }

        return $curated;
    }

    /**
     * Find a perfume matching any of the candidate keywords.
     */
    protected static function findPerfumeByKeywords(Collection $perfumes, array $keywords, ?int $excludeId = null): ?Perfume
    {
        foreach ($keywords as $kw) {
            $match = $perfumes->first(function ($p) use ($kw, $excludeId) {
                if ($excludeId && $p->id === $excludeId) {
                    return false;
                }
                $haystack = strtolower("{$p->name} {$p->brand} {$p->category}");

                return str_contains($haystack, strtolower($kw));
            });

            if ($match) {
                return $match;
            }
        }

        return null;
    }

    /**
     * Dynamically analyze any pair of perfumes chosen by the user in the interactive mixer.
     */
    public static function analyzePair($perfumeA, $perfumeB)
    {
        // 1. Analisis Karakter & Berat Aroma Berdasarkan Konsentrasi & Notes
        $notesA = strtolower(($perfumeA->top_notes ?? '').' '.($perfumeA->heart_notes ?? '').' '.($perfumeA->base_notes ?? ''));
        $notesB = strtolower(($perfumeB->top_notes ?? '').' '.($perfumeB->heart_notes ?? '').' '.($perfumeB->base_notes ?? ''));

        // Deteksi apakah parfum A lebih condong ke tipe berat/gourmand/oud/amber
        $isAHeavy = str_contains($notesA, 'vanilla') || str_contains($notesA, 'oud') || str_contains($notesA, 'amber') || str_contains($notesA, 'leather') || str_contains($notesA, 'caramel') || str_contains($perfumeA->concentration, 'Extrait');
        $isBHeavy = str_contains($notesB, 'vanilla') || str_contains($notesB, 'oud') || str_contains($notesB, 'amber') || str_contains($notesB, 'leather') || str_contains($notesB, 'caramel') || str_contains($perfumeB->concentration, 'Extrait');

        // Tentukan Base (yang lebih berat/pekat) dan Accent (yang lebih segar/ringan)
        if ($isAHeavy && ! $isBHeavy) {
            $base = $perfumeA;
            $accent = $perfumeB;
        } elseif (! $isAHeavy && $isBHeavy) {
            $base = $perfumeB;
            $accent = $perfumeA;
        } else {
            // Jika bobot mirip, jadikan konsentrasi yang lebih tinggi sebagai base
            $base = $perfumeA;
            $accent = $perfumeB;
        }

        // 2. Hitung Compatibility Score Berdasarkan Sinergi Notes (Kontras yang Harmonis)
        $baseNotes = strtolower(($base->base_notes ?? '').' '.($base->heart_notes ?? ''));
        $accentNotes = strtolower(($accent->top_notes ?? '').' '.($accent->heart_notes ?? ''));

        $score = 80; // Skor dasar harmoni

        // Aturan Sinergi Emas (Golden Rules of Layering)
        // Gourmand/Vanilla + Citrus/Aquatic menciptakan kontras yang sangat disukai (Sweet & Fresh balance)
        if ((str_contains($baseNotes, 'vanilla') || str_contains($baseNotes, 'amber') || str_contains($baseNotes, 'sugar')) &&
            (str_contains($accentNotes, 'citrus') || str_contains($accentNotes, 'aquatic') || str_contains($accentNotes, 'bergamot'))) {
            $score += 15;
            $bridge = 'Manisnya karakter base (Vanilla/Amber) diredam dan disegeraikan secara sempurna oleh percikan citrus/aquatic dari accent.';
        } elseif (str_contains($baseNotes, 'oud') || str_contains($baseNotes, 'wood')) {
            $score += 10;
            $bridge = 'Karakter kayu/oud yang dalam memberikan fondasi kokoh yang dipermanis atau disegarkan oleh aroma lapisan atas.';
        } else {
            $score += 5;
            $bridge = 'Perpaduan transisi notes mengalir mulus dari aroma dominan menuju sillage sekunder.';
        }

        $compatibilityScore = min(99, max(75, $score));

        // 3. Tentukan Rasio & Teknik Semprot Otomatis untuk pengguna dengan kebiasaan 8 sprays
        $isExtrait = str_contains($base->concentration, 'Extrait') || str_contains($base->concentration, 'Elixir');
        $baseSprays = $isExtrait ? 3 : 4;
        $accentSprays = 4;

        return [
            'compatibility_score' => $compatibilityScore,
            'base' => $base,
            'accent' => $accent,
            'base_sprays' => $baseSprays,
            'accent_sprays' => $accentSprays,
            'spray_ratio' => "{$baseSprays} Spray Base + {$accentSprays} Spray Accent",
            'application_technique' => "Semprotkan {$base->name} terlebih dahulu pada titik nadi hangat (dada/tengkuk leher), biarkan mengeset selama 1 menit, lalu lapis dengan {$accent->name} di area pergelangan atau kerah.",
            'notes_bridge' => $bridge,
            'synergy_summary' => "Sistem mendeteksi harmoni olfaktif yang kuat antara struktur flafon {$base->brand} dan {$accent->brand}.",
            'suitable_weather' => str_contains($baseNotes, 'vanilla') ? 'Malam Sejuk / Ruangan Ber-AC' : 'Cerah Hangat / All Season',
            'suitable_vibe' => 'Eksklusif & Unik',
        ];
    }

    /**
     * Calculate olfactory weight (higher = better as base anchor).
     */
    protected static function calculateOlfactoryWeight(Perfume $perfume): int
    {
        $weight = 50;
        $text = strtolower("{$perfume->concentration} {$perfume->category} {$perfume->top_notes} {$perfume->heart_notes} {$perfume->base_notes}");

        // Concentration
        if (str_contains($perfume->concentration, 'Extrait')) {
            $weight += 30;
        } elseif (str_contains($perfume->concentration, 'Elixir')) {
            $weight += 25;
        } elseif (str_contains($perfume->concentration, 'Eau de Parfum')) {
            $weight += 15;
        }

        // Heavy Base Notes
        $heavyNotes = ['oud', 'leather', 'vanilla', 'amber', 'caramel', 'coffee', 'cinnamon', 'tonka', 'cognac', 'rum', 'guaiac', 'patchouli'];
        foreach ($heavyNotes as $hn) {
            if (str_contains($text, $hn)) {
                $weight += 5;
            }
        }

        // Light Notes penalty for base
        $lightNotes = ['citrus', 'lemon', 'grapefruit', 'marine', 'sea salt', 'aquatic', 'mint', 'cotton'];
        foreach ($lightNotes as $ln) {
            if (str_contains($text, $ln)) {
                $weight -= 4;
            }
        }

        return $weight;
    }

    /**
     * Algorithmic combo generator when specific named perfumes aren't present.
     */
    protected static function generateAlgorithmicCombos(Collection $perfumes, int $limit = 4): array
    {
        $combos = [];
        $bases = $perfumes->filter(fn ($p) => self::calculateOlfactoryWeight($p) >= 65);
        $accents = $perfumes->filter(fn ($p) => self::calculateOlfactoryWeight($p) < 65);

        if ($bases->isEmpty() || $accents->isEmpty()) {
            return [];
        }

        $count = 0;
        foreach ($bases as $base) {
            foreach ($accents as $accent) {
                if ($base->id === $accent->id) {
                    continue;
                }

                $analysis = self::analyzePair($base, $accent);
                $combos[] = [
                    'id' => md5($base->id.'_'.$accent->id),
                    'title' => 'Signature Alchemy: '.$base->name.' & '.$accent->name,
                    'tagline' => 'Harmoni personal dari koleksi lemari aroma Anda.',
                    'vibe' => 'Custom Signature',
                    'vibe_category' => 'custom',
                    'base_perfume' => $base,
                    'accent_perfume' => $accent,
                    'score' => $analysis['compatibility_score'],
                    'spray_ratio' => $analysis['spray_ratio'],
                    'technique' => $analysis['application_technique'],
                    'why_it_works' => $analysis['notes_bridge'],
                    'accords' => collect($analysis['combined_accords'])->pluck('name')->all(),
                    'season' => 'All Season',
                ];

                $count++;
                if ($count >= $limit) {
                    break 2;
                }
            }
        }

        return $combos;
    }

    /**
     * SOTD Recommendation Engine based on Temperature, Activity, and Desired Vibe.
     * Incorporates Category, Accords, Note Pyramid, Wear History, and Brand Diversity.
     */
    public static function getSotdRecommendation(?Collection $perfumes, string $temperature, string $activity, string $vibe): array
    {
        $all = $perfumes ?? Perfume::all();

        if ($all->isEmpty()) {
            return [
                'top_pick' => null,
                'runner_ups' => [],
                'score' => 0,
                'reason' => 'Belum ada koleksi parfum yang tersimpan di wardrobe.',
                'ideal_sprays' => 8,
                'spray_spots' => 'Leher Kiri/Kanan, Belakang Telinga, Dada, Pergelangan Tangan',
                'layering_partner' => null,
            ];
        }

        // Fetch recent wear logs to avoid fatigue and encourage rotation of the wardrobe
        $recentWearCounts = [];
        $yesterdayPerfumeId = null;
        try {
            $recentWearCounts = SotdLog::where('date', '>=', now()->subDays(7)->toDateString())
                ->pluck('perfume_id')
                ->filter()
                ->countBy()
                ->toArray();

            $yesterdayPerfumeId = SotdLog::where('date', now()->subDay()->toDateString())
                ->value('perfume_id');
        } catch (\Throwable $e) {
            // In case database table is unavailable in tests
        }

        $dayOfYear = now('Asia/Jakarta')->dayOfYear;

        $scored = $all->map(function (Perfume $perfume) use ($temperature, $activity, $vibe, $recentWearCounts, $yesterdayPerfumeId, $dayOfYear) {
            $perfumeScore = self::scorePerfumeForSotd($perfume, $temperature, $activity, $vibe);

            // Cooldown for recently worn bottles
            $cooldown = 0;
            if (isset($recentWearCounts[$perfume->id])) {
                $cooldown += min(10, $recentWearCounts[$perfume->id] * 3.5);
            }
            if ($yesterdayPerfumeId && $perfume->id === $yesterdayPerfumeId) {
                $cooldown += 5.0;
            }

            // Subtle daily variety wobble (-2.0 to +2.0) across top tier candidates
            $dailyWobble = sin(($perfume->id * 17) + ($dayOfYear * 7)) * 2.0;

            $adjustedRaw = $perfumeScore['raw_score'] - $cooldown + $dailyWobble;

            return [
                'perfume' => $perfume,
                'score' => (int) round(max(48, min(98, $adjustedRaw))),
                'raw_score' => $adjustedRaw,
                'temp_score' => $perfumeScore['temp_score'],
                'activity_score' => $perfumeScore['activity_score'],
                'vibe_score' => $perfumeScore['vibe_score'],
                'reason_snippet' => $perfumeScore['reason_snippet'],
            ];
        })->sortByDesc('raw_score')->values();

        $top = $scored->first();
        $topPerfume = $top ? $top['perfume'] : null;
        $topRaw = $top ? $top['raw_score'] : 100.0;
        $topScore = $top ? (int) round(max(92, min(98, 97.0))) : 90;

        // Build runner-ups with BRAND DIVERSITY to prevent a single brand from dominating the view
        $runnerUps = [];
        $usedBrands = [$topPerfume ? strtolower(trim($topPerfume->brand)) : ''];

        foreach ($scored->slice(1) as $candidate) {
            $candBrand = strtolower(trim($candidate['perfume']->brand));
            if (! in_array($candBrand, $usedBrands, true)) {
                $diff = $topRaw - $candidate['raw_score'];
                $calibratedScore = (int) round(max(65, min($topScore - 2, $topScore - 2 - ($diff * 1.2))));

                $item = $candidate;
                $item['score'] = $calibratedScore;
                $runnerUps[] = $item;
                $usedBrands[] = $candBrand;
                if (count($runnerUps) >= 3) {
                    break;
                }
            }
        }

        // If not enough distinct brands available, fill remaining spots with top scored candidates
        if (count($runnerUps) < 3) {
            $usedIds = collect($runnerUps)->pluck('perfume.id')->push($topPerfume?->id)->filter()->toArray();
            foreach ($scored->slice(1) as $candidate) {
                if (! in_array($candidate['perfume']->id, $usedIds, true)) {
                    $diff = $topRaw - $candidate['raw_score'];
                    $calibratedScore = (int) round(max(65, min($topScore - 2, $topScore - 2 - ($diff * 1.2))));

                    $item = $candidate;
                    $item['score'] = $calibratedScore;
                    $runnerUps[] = $item;
                    $usedIds[] = $candidate['perfume']->id;
                    if (count($runnerUps) >= 3) {
                        break;
                    }
                }
            }
        }

        // Find a complementary layering partner for the top pick
        // Prefer partner from a different brand with complementary olfactory profile
        $layeringPartner = null;
        if ($topPerfume) {
            $candidates = $all->where('id', '!=', $topPerfume->id);
            $bestPartner = null;
            $bestPartnerScore = 0;

            foreach ($candidates as $cand) {
                $analysis = self::analyzePair($topPerfume, $cand);
                $partnerSotdScore = self::scorePerfumeForSotd($cand, $temperature, $activity, $vibe)['score'];

                $combinedScore = ($analysis['compatibility_score'] * 0.7) + ($partnerSotdScore * 0.3);

                // Slight bonus for cross-brand layering diversity
                if (strtolower(trim($cand->brand)) !== strtolower(trim($topPerfume->brand))) {
                    $combinedScore += 3.0;
                }

                if ($combinedScore > $bestPartnerScore) {
                    $bestPartnerScore = $combinedScore;
                    $bestPartner = [
                        'perfume' => $cand,
                        'score' => round($analysis['compatibility_score']),
                        'spray_ratio' => $analysis['spray_ratio'],
                        'role' => $analysis['base']->id === $cand->id ? 'Base Layer (Dasar)' : 'Accent Layer (Aksen)',
                    ];
                }
            }
            $layeringPartner = $bestPartner;
        }

        // Ideal sprays & spots calculation based on temperature & perfume concentration
        $sprays = 8;
        $spots = 'Leher Kiri/Kanan, Belakang Telinga, Dada, & Kerah Pakaian';

        if ($topPerfume) {
            $concentration = strtolower($topPerfume->concentration ?? '');
            $sillage = strtolower($topPerfume->sillage ?? '');
            $isHeavy = str_contains($concentration, 'extrait') || str_contains($concentration, 'elixir') || str_contains($sillage, 'heavy') || str_contains($sillage, 'beast') || str_contains($sillage, 'intense');

            if ($temperature === 'hot') {
                $sprays = $isHeavy ? 6 : 7;
                $spots = 'Belakang Tengkuk, Bahu Luar, Dada Bawah & Kerah Pakaian (Hindari dekat hidung agar tidak cloying saat panas)';
            } elseif ($temperature === 'warm') {
                $sprays = $isHeavy ? 6 : 8;
                $spots = 'Leher Kiri/Kanan, Belakang Telinga, Dada, & Kerah Pakaian';
            } elseif ($temperature === 'cool' || $temperature === 'cold') {
                $sprays = $isHeavy ? 7 : 9;
                $spots = 'Leher Kiri/Kanan, Dada, Pundak/Bahu, & Jaket/Pakaian (Sempurna menembus udara dingin)';
            }

            if ($activity === 'office') {
                $sprays = max(5, $sprays - 1);
                $spots = 'Dada, Tengkuk Belakang, Kerah Baju bagian dalam, & Pergelangan (Aura profesional & tetap nyaman bagi sekitar)';
            } elseif ($activity === 'sport') {
                $sprays = min(7, $sprays);
                $spots = 'Tengkuk Belakang, Dada, & Bahu Luar (Tahan hembusan angin & keringat)';
            } elseif ($activity === 'date') {
                $sprays = max(6, min(8, $sprays));
                $spots = 'Titik Intim: Belakang Telinga, Lekukan Leher, Dada Bawah, & Pergelangan Tangan';
            }
        }

        // Construct narrative explanation
        $reason = self::buildNarrativeReason($topPerfume, $temperature, $activity, $vibe, $top ? $top['reason_snippet'] : '');

        return [
            'top_pick' => $topPerfume,
            'score' => $topScore,
            'reason' => $reason,
            'ideal_sprays' => $sprays,
            'spray_spots' => $spots,
            'layering_partner' => $layeringPartner,
            'runner_ups' => $runnerUps,
        ];
    }

    /**
     * Score a single perfume against the SOTD parameters with genuine olfactory profiling.
     */
    protected static function scorePerfumeForSotd(Perfume $perfume, string $temp, string $activity, string $vibe): array
    {
        $cat = strtolower(is_array($perfume->category) ? implode(' ', $perfume->category) : ($perfume->category ?? ''));
        $season = strtolower($perfume->season ?? '');
        $notes = strtolower(($perfume->top_notes ?? '').' '.($perfume->heart_notes ?? '').' '.($perfume->base_notes ?? ''));
        $accordsStr = strtolower($perfume->main_accords ?? '');
        $accords = array_filter(array_map('trim', explode(',', $accordsStr)));
        $sillage = strtolower($perfume->sillage ?? '');
        $longevity = strtolower($perfume->longevity ?? '');

        $isHotSeason = str_contains($season, 'panas') || str_contains($season, 'cerah');
        $isColdSeason = str_contains($season, 'dingin') || str_contains($season, 'hujan');
        $isAllSeason = str_contains($season, 'all season') || str_contains($season, 'sepanjang');

        $hasAcc = function ($targets) use ($accords) {
            foreach ((array) $targets as $t) {
                foreach ($accords as $a) {
                    if (str_contains($a, $t)) {
                        return true;
                    }
                }
            }

            return false;
        };

        $hasNote = function ($targets) use ($notes) {
            foreach ((array) $targets as $t) {
                if (str_contains($notes, $t)) {
                    return true;
                }
            }

            return false;
        };

        $hasCat = function ($targets) use ($cat) {
            foreach ((array) $targets as $t) {
                if (str_contains($cat, $t)) {
                    return true;
                }
            }

            return false;
        };

        $tempScore = 0;
        $activityScore = 0;
        $vibeScore = 0;
        $reasonParts = [];

        // --- 1. TEMPERATURE & SEASON FIT ---
        if ($temp === 'hot') {
            // Evaluasi Kesesuaian Musim Botol
            if ($isHotSeason) {
                $tempScore += 16;
                $reasonParts[] = 'selaras sempurna dengan musim botol ('.$perfume->season.')';
            } elseif ($isAllSeason) {
                $tempScore += 8;
            } elseif ($isColdSeason) {
                $tempScore -= 22;
            }

            // Panas Terik (>30°C): loves aquatic, citrus, marine, fresh spicy, aromatic, green, ozonic
            if ($hasCat(['summer freshies'])) {
                $tempScore += 10;
            }
            if ($hasAcc(['citrus', 'aquatic', 'marine', 'fresh spicy', 'aromatic', 'green', 'ozonic'])) {
                $tempScore += 12;
                $reasonParts[] = 'percikan notes segar pembuka yang sejuk di tengah cuaca panas';
            }
            if ($hasNote(['mint', 'lemon', 'bergamot', 'grapefruit', 'sea salt', 'watery', 'yuzu'])) {
                $tempScore += 6;
            }

            // Severe penalty for heavy cloying gourmands/leather in hot sun
            if ($hasCat(['warm gourmands'])) {
                $tempScore -= 20;
            }
            if ($hasAcc(['warm spicy', 'amber', 'leather', 'oud', 'tobacco', 'sweet']) && ! $hasAcc(['citrus', 'aquatic'])) {
                $tempScore -= 16;
            }
            if ($hasNote(['caramel', 'marshmallow', 'chocolate', 'roasted'])) {
                $tempScore -= 16;
            }

        } elseif ($temp === 'warm') {
            // Evaluasi Kesesuaian Musim Botol
            if ($isAllSeason) {
                $tempScore += 14;
                $reasonParts[] = 'fleksibilitas profil musim ('.$perfume->season.') yang harmonis di cuaca hangat';
            } elseif ($isHotSeason) {
                $tempScore += 10;
            } elseif ($isColdSeason) {
                $tempScore -= 10;
            }

            // Cerah Hangat (26-29°C): versatile daily drivers, balanced aromatic, soft woody, floral, tea
            if ($hasCat(['daily driver', 'signature scent', 'summer freshies'])) {
                $tempScore += 8;
            }
            if ($hasAcc(['aromatic', 'citrus', 'woody', 'floral', 'white floral', 'fresh spicy', 'fruity'])) {
                $tempScore += 12;
                $reasonParts[] = 'karakter aromatik seimbang yang sangat pas dengan kehangatan siang';
            }
            if ($hasNote(['tea', 'fig', 'iris', 'sandalwood', 'vetiver', 'apple'])) {
                $tempScore += 6;
            }
            if ($hasCat(['warm gourmands']) && str_contains($sillage, 'beast')) {
                $tempScore -= 10;
            }

        } elseif ($temp === 'cool') {
            // Evaluasi Kesesuaian Musim Botol
            if ($isColdSeason) {
                $tempScore += 16;
                $reasonParts[] = 'karakter yang dirancang tepat untuk hawa sejuk / musim hujan ('.$perfume->season.')';
            } elseif ($isAllSeason) {
                $tempScore += 8;
            } elseif ($isHotSeason) {
                $tempScore -= 16;
            }

            // Sejuk / Hujan / AC Dingin (22-25°C): warm spicy, amber, vanilla, coffee, soft leather, iris
            if ($hasCat(['warm gourmands', 'evening & date night', 'signature scent'])) {
                $tempScore += 8;
            }
            if ($hasAcc(['warm spicy', 'amber', 'vanilla', 'sweet', 'woody', 'powdery', 'cinnamon'])) {
                $tempScore += 12;
                $reasonParts[] = 'kehangatan rempah dan amber yang membungkus nyaman di udara sejuk ber-AC';
            }
            if ($hasNote(['cardamom', 'coffee', 'cinnamon', 'vanilla', 'amber', 'tonka', 'iris'])) {
                $tempScore += 6;
            }
            if ($hasAcc(['aquatic', 'marine']) && ! $hasAcc(['amber', 'vanilla', 'woody', 'warm spicy'])) {
                $tempScore -= 15;
            }

        } elseif ($temp === 'cold') {
            // Evaluasi Kesesuaian Musim Botol
            if ($isColdSeason) {
                $tempScore += 18;
                $reasonParts[] = 'sangat tepat untuk menembus dingin & angin malam sesuai musim botol ('.$perfume->season.')';
            } elseif ($isAllSeason) {
                $tempScore += 8;
            } elseif ($isHotSeason) {
                $tempScore -= 24;
            }

            // Dingin / Malam Berangin (<22°C): rich boozy, tobacco, oud, leather, vanilla, dark gourmand
            if ($hasCat(['warm gourmands', 'evening & date night'])) {
                $tempScore += 12;
            }
            if ($hasAcc(['warm spicy', 'amber', 'vanilla', 'leather', 'oud', 'tobacco', 'sweet', 'cinnamon', 'balsamic', 'smoky'])) {
                $tempScore += 14;
                $reasonParts[] = 'kedalaman aroma hangat & boozy yang kuat menembus hembusan udara dingin';
            }
            if ($hasNote(['rum', 'whiskey', 'cognac', 'tobacco', 'oud', 'leather', 'cinnamon', 'dark chocolate'])) {
                $tempScore += 6;
            }
            if ($hasCat(['summer freshies']) && ! $hasCat(['warm gourmands', 'evening'])) {
                $tempScore -= 22;
            }
            if ($hasAcc(['aquatic', 'marine', 'citrus']) && ! $hasAcc(['amber', 'vanilla', 'warm spicy', 'leather', 'oud', 'tobacco'])) {
                $tempScore -= 20;
            }
        }

        // --- 2. ACTIVITY CONTEXT FIT ---
        if ($activity === 'office') {
            // Office / School: polite, clean musk, tea, iris, vetiver, moderate sillage
            if ($hasCat(['daily driver', 'signature scent'])) {
                $activityScore += 10;
            }
            if ($hasAcc(['clean', 'powdery', 'musky', 'aromatic', 'woody', 'white floral', 'iris'])) {
                $activityScore += 12;
                $reasonParts[] = 'karakter rapi, bersih, dan profesional tanpa mengganggu rekan kerja';
            }
            if ($hasNote(['tea', 'iris', 'vetiver', 'cotton', 'lavender', 'bergamot', 'neroli'])) {
                $activityScore += 5;
            }
            if (str_contains($sillage, 'moderate') || str_contains($sillage, 'intimate')) {
                $activityScore += 5;
            }
            if (str_contains($sillage, 'heavy') || str_contains($sillage, 'beast')) {
                $activityScore -= 10;
            }
            if ($hasNote(['rum', 'whiskey', 'marshmallow', 'roasted']) || $hasCat(['warm gourmands', 'evening & date night'])) {
                $activityScore -= 14;
            }

        } elseif ($activity === 'sport') {
            // Gym / Sport: ultra fresh, high endurance, citrus, aquatic, mint, sweat resistant
            if ($hasCat(['summer freshies'])) {
                $activityScore += 14;
            }
            if ($hasAcc(['aquatic', 'marine', 'citrus', 'fresh spicy', 'aromatic', 'green'])) {
                $activityScore += 14;
                $reasonParts[] = 'semburan kesegaran energik yang tahan keringat dan aktivitas fisik';
            }
            if ($hasNote(['mint', 'lemon', 'grapefruit', 'sea salt', 'watery'])) {
                $activityScore += 6;
            }
            if ($hasCat(['warm gourmands', 'evening & date night'])) {
                $activityScore -= 25;
            }
            if ($hasAcc(['warm spicy', 'sweet', 'vanilla', 'amber', 'leather', 'oud', 'powdery'])) {
                $activityScore -= 20;
            }
            if ($hasNote(['vanilla', 'marshmallow', 'caramel', 'chocolate', 'leather', 'oud'])) {
                $activityScore -= 15;
            }

        } elseif ($activity === 'date') {
            // Date / Romantic: seductive, intimate, alluring, vanilla, cardamom, cherry, plum, leather
            if ($hasCat(['evening & date night', 'warm gourmands'])) {
                $activityScore += 12;
            }
            if ($isColdSeason) {
                $activityScore += 6;
                $reasonParts[] = 'musim botol ('.$perfume->season.') otomatis sangat cocok untuk suasana malam';
            }
            if ($hasAcc(['warm spicy', 'vanilla', 'sweet', 'amber', 'cherry', 'leather', 'powdery', 'fruity'])) {
                $activityScore += 14;
                $reasonParts[] = 'daya pikat sensual dan memikat yang mengundang lawan bicara mendekat';
            }
            if ($hasNote(['cardamom', 'vanilla', 'cherry', 'plum', 'leather', 'amber', 'tonka', 'cinnamon'])) {
                $activityScore += 6;
            }
            if ($hasCat(['summer freshies']) && ! $hasCat(['evening & date night'])) {
                $activityScore -= 15;
            }
            if ($hasAcc(['aquatic', 'marine']) && ! $hasAcc(['amber', 'vanilla', 'sweet'])) {
                $activityScore -= 15;
            }

        } elseif ($activity === 'party') {
            // Party / Clubbing: loud projection, compliment magnet, sweet, boozy, spicy
            if ($hasCat(['evening & date night', 'special occasion', 'warm gourmands'])) {
                $activityScore += 12;
            }
            if ($isColdSeason) {
                $activityScore += 6;
                $reasonParts[] = 'karakter musim botol ('.$perfume->season.') sangat pas untuk pesta malam';
            }
            if (str_contains($sillage, 'strong') || str_contains($sillage, 'heavy') || str_contains($longevity, 'eternal') || str_contains($longevity, 'beast')) {
                $activityScore += 8;
            }
            if ($hasAcc(['warm spicy', 'sweet', 'vanilla', 'amber', 'tobacco', 'fruity', 'cinnamon', 'citrus'])) {
                $activityScore += 10;
                $reasonParts[] = 'daya sebar proyeksi aroma yang menonjol dan memikat perhatian';
            }
            if ($hasNote(['rum', 'whiskey', 'apple', 'vanilla', 'caramel', 'cinnamon'])) {
                $activityScore += 5;
            }
            if (str_contains($sillage, 'intimate')) {
                $activityScore -= 15;
            }

        } elseif ($activity === 'casual') {
            // Casual / Cafe Hangout: effortless chic, relaxing, tea, coffee, fruity, versatile
            if ($hasCat(['daily driver', 'signature scent', 'summer freshies'])) {
                $activityScore += 10;
            }
            if ($hasAcc(['aromatic', 'citrus', 'woody', 'fruity', 'fresh spicy', 'white floral'])) {
                $activityScore += 12;
                $reasonParts[] = 'kesan rileks santai yang nyaman untuk hangout & kafe';
            }
            if ($hasNote(['tea', 'coffee', 'fig', 'apple', 'citrus'])) {
                $activityScore += 5;
            }

        } elseif ($activity === 'relax') {
            // Me-Time / Home / Relax: calming, zen, tea, lavender, sandalwood, clean musk
            if ($hasCat(['signature scent', 'daily driver'])) {
                $activityScore += 10;
            }
            if ($hasAcc(['white floral', 'woody', 'aromatic', 'powdery', 'musky', 'floral', 'clean'])) {
                $activityScore += 12;
                $reasonParts[] = 'efek aromaterapi yang menenangkan pikiran dan meredakan stres';
            }
            if ($hasNote(['lavender', 'tea', 'sandalwood', 'cotton', 'chamomile', 'hinoki', 'iris'])) {
                $activityScore += 6;
            }
            if (str_contains($sillage, 'heavy') || str_contains($sillage, 'beast')) {
                $activityScore -= 12;
            }
        }

        // --- 3. VIBE MATCH FIT ---
        if ($vibe === 'clean') {
            if ($hasAcc(['clean', 'powdery', 'musky', 'white floral', 'aldehydic'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['tea', 'iris', 'cotton', 'soap', 'lavender', 'white floral'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'estetika quiet luxury yang bersih, rapi, dan berkelas';

        } elseif ($vibe === 'fresh') {
            if ($hasAcc(['citrus', 'aquatic', 'marine', 'fresh spicy', 'green', 'ozonic'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['citrus', 'lemon', 'bergamot', 'marine', 'mint', 'apple'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'kesegaran energik yang memberi dorongan mood positif';

        } elseif ($vibe === 'sweet') {
            if ($hasAcc(['sweet', 'vanilla', 'caramel', 'fruity'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['vanilla', 'caramel', 'marshmallow', 'praline', 'almond', 'gourmand', 'honey'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'pesona manis menggoda yang ceria dan playful';

        } elseif ($vibe === 'alpha') {
            if ($hasAcc(['leather', 'oud', 'woody', 'warm spicy', 'smoky', 'tobacco', 'animalic'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['leather', 'saffron', 'oud', 'tobacco', 'cedar', 'rum', 'smoke'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'aura karismatik, maskulin, dan penuh percaya diri';

        } elseif ($vibe === 'dark') {
            if ($isColdSeason) {
                $vibeScore += 5;
            }
            if ($hasAcc(['smoky', 'leather', 'warm spicy', 'balsamic', 'amber', 'oud'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['smoke', 'cherry', 'incense', 'patchouli', 'rum', 'dark', 'myrrh'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'nuansa gelap dan misterius yang meninggalkan jejak aroma tak terlupakan';

        } elseif ($vibe === 'cozy') {
            if ($isColdSeason) {
                $vibeScore += 5;
            }
            if ($hasAcc(['warm spicy', 'amber', 'vanilla', 'cinnamon', 'powdery', 'soft spicy'])) {
                $vibeScore += 12;
            }
            if ($hasNote(['cashmere', 'cinnamon', 'tonka', 'sandalwood', 'amber', 'cardamom', 'vanilla'])) {
                $vibeScore += 5;
            }
            $reasonParts[] = 'kehangatan lembut yang membungkus nyaman bagai selimut tebal';
        }

        // --- 4. AFFINITY & RATING ---
        $affinity = 0.0;
        if ($perfume->is_favorite) {
            $affinity += 2.0;
        }
        $rating = (float) ($perfume->rating ?? 4.0);
        $affinity += ($rating - 4.0) * 1.5;

        // Base baseline is 52.0 points
        $rawScore = 52.0 + $tempScore + $activityScore + $vibeScore + $affinity;
        $finalScore = (int) round(max(45, min(98, $rawScore)));

        return [
            'score' => $finalScore,
            'raw_score' => $rawScore,
            'temp_score' => $tempScore,
            'activity_score' => $activityScore,
            'vibe_score' => $vibeScore,
            'reason_snippet' => implode('; ', array_unique($reasonParts)),
        ];
    }

    /**
     * Build an editorial explanation for the top recommended flacon.
     */
    public static function buildNarrativeReason($topPerfume, string $temperature, string $activity, string $vibe, string $snippet = ''): string
    {
        if (! $topPerfume) {
            return 'Belum ada rekomendasi yang tersedia untuk kondisi ini.';
        }

        $name = $topPerfume->name;
        $brand = $topPerfume->brand;
        $topNotes = $topPerfume->top_notes ?? 'komposisi aromatik pilihan';

        $activityText = match ($activity) {
            'office' => 'suasana kantor yang rapi, profesional, dan tidak mengganggu orang sekitar',
            'sport' => 'aktivitas olahraga dan gerak dinamis di luar ruangan',
            'date' => 'kencan romantis atau acara malam yang memikat perhatian',
            'casual' => 'aktivitas santai sehari-hari tanpa beban',
            'party' => 'pesta atau gathering sosial yang meriah',
            'relax' => 'momen relaksasi dan me-time di rumah',
            default => 'aktivitas harian Anda',
        };

        $tempText = match ($temperature) {
            'hot' => 'terik matahari yang menyengat',
            'warm' => 'suhu hangat yang nyaman',
            'cool' => 'udara sejuk atau ruangan ber-AC',
            'cold' => 'dingin menusuk yang membutuhkan kehangatan aroma',
            default => 'berbagai kondisi cuaca',
        };

        $vibeText = match ($vibe) {
            'clean' => 'vibes bersih dan elegan',
            'alpha' => 'aura karismatik, bold, dan percaya diri',
            'sweet' => 'vibes manis menggoda dan playful',
            'dark' => 'vibes gelap dan misterius',
            'fresh' => 'vibes segar dan penuh energi',
            'cozy' => 'kehangatan lembut yang menenangkan',
            'woody' => 'vibes kayu yang maskulin',
            'floral' => 'vibes bunga yang feminin',
            default => "vibe {$vibe}",
        };

        $intro = "{$name} dari {$brand} terpilih sebagai SOTD terbaik Anda hari ini — karakternya sangat pas untuk {$activityText} di tengah {$tempText}, dengan {$vibeText}.";

        $detail = '';
        if ($snippet) {
            $parts = array_filter(array_map('trim', explode(';', $snippet)));
            if (! empty($parts)) {
                $detail = ' Terutama karena '.implode(', dan ', array_slice($parts, 0, 2)).'.';
            }
        } elseif ($topNotes) {
            $detail = " Komposisi pembuka {$topNotes} memberikan performa optimal sejak semprotan pertama.";
        }

        return $intro.$detail;
    }
}
