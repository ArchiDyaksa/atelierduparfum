<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\SavedLayeringCombo;
use App\Models\SotdLog;
use App\Models\TopTenItem;
use App\Models\Wishlist;
use App\Support\FragranceHelper;
use App\Support\LayeringAdvisor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon; // <-- PASTIKAN INI ADA DI IMPORT ATAS
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FragranceController extends Controller
{
    /**
     * Homepage: Pure visual cinematic showcase.
     */
    public function home(): View
    {
        $perfumesCount = Perfume::count();
        $signature = Perfume::where('category', 'Signature Scent')->first() ?? Perfume::first();
        $latestSotd = SotdLog::latest('date')->first();
        $totalMl = Perfume::sum('remaining_ml');

        return view('home', compact('perfumesCount', 'signature', 'latestSotd', 'totalMl'));
    }

    /**
     * Wardrobe: Full collection view with filters and modals.
     */
    public function wardrobe(Request $request): View
    {
        $query = Perfume::query();

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('top_notes', 'like', "%{$search}%")
                    ->orWhere('heart_notes', 'like', "%{$search}%")
                    ->orWhere('base_notes', 'like', "%{$search}%")
                    ->orWhere('main_accords', 'like', "%{$search}%");
            });
        }

        // --- FILTER KATEGORI & SIGNATURE SCENT ---
        if ($request->filled('category') && $request->input('category') !== 'all') {
            $selectedCategory = $request->input('category');

            if ($selectedCategory === 'is_favorite') {
                // Murni menyaring berdasarkan status favorit (centang bintang)
                $query->where('is_favorite', 1);
            } else {
                // Menyaring berdasarkan teks kategori di database (termasuk 'Signature Scent')
                $query->where('category', 'like', "%{$selectedCategory}%");
            }
        }

        // Season Filter
        if ($request->filled('season') && $request->input('season') !== 'all') {
            $query->where('season', 'like', "%{$request->input('season')}%");
        }

        // Concentration Filter
        if ($request->filled('concentration') && $request->input('concentration') !== 'all') {
            $query->where('concentration', $request->input('concentration'));
        }

        // Sorting
        $sort = $request->input('sort', 'brand_asc');
        switch ($sort) {
            case 'brand_desc':
                $query->orderBy('brand', 'desc')->orderBy('name', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'rating_desc':
                $query->orderBy('rating', 'desc')->orderBy('brand', 'asc');
                break;
            case 'remaining_asc':
                $query->orderBy('remaining_ml', 'asc');
                break;
            case 'remaining_desc':
                $query->orderBy('remaining_ml', 'desc');
                break;
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'brand_asc':
            default:
                $query->orderBy('brand', 'asc')->orderBy('name', 'asc');
                break;
        }

        $perfumes = $query->get();

        // AMBIL DAFTAR PILIHAN KATEGORI UNIK DAN BERSIH UNTUK DROPDOWN
        $rawCategories = Perfume::pluck('category');
        $categoriesList = collect();

        foreach ($rawCategories as $cat) {
            if (is_array($cat)) {
                foreach ($cat as $subCat) {
                    $split = preg_split('/[•,]/', $subCat);
                    foreach ($split as $s) {
                        if (trim($s)) {
                            $categoriesList->push(trim($s));
                        }
                    }
                }
            } elseif (is_string($cat)) {
                $clean = str_replace(['[', ']', '"', "'"], '', $cat);
                $items = preg_split('/[•,]/', $clean);
                foreach ($items as $item) {
                    if (trim($item)) {
                        $categoriesList->push(trim($item));
                    }
                }
            }
        }

        $categories = $categoriesList->map(fn ($c) => trim($c))->filter()->unique()->sort()->values();

        // Urutan Konsentrasi
        $concentrations = Perfume::select('concentration')
            ->distinct()
            ->orderByRaw("CASE concentration 
                WHEN 'Extrait de Parfum' THEN 1 
                WHEN 'Elixir' THEN 2 
                WHEN 'Eau de Parfum' THEN 3 
                WHEN 'Eau de Toilette' THEN 4 
                WHEN 'Parfum Cologne' THEN 5 
                ELSE 6 END")
            ->pluck('concentration');

        return view('wardrobe', compact('perfumes', 'categories', 'concentrations'));
    }

    /**
     * Store newly added perfume.
     */
    public function storePerfume(Request $request): RedirectResponse
    {
        if (! $request->has('category') || empty($request->input('category'))) {
            $request->merge(['category' => 'Daily Driver']);
        }

        if ($request->filled('rating')) {
            $cleanedRating = str_replace(',', '.', (string) $request->input('rating'));
            if (is_numeric($cleanedRating)) {
                $request->merge(['rating' => (float) $cleanedRating]);
            }
        }

        if ($request->filled('price_paid')) {
            $cleanedPrice = preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string) $request->input('price_paid')));
            if (is_numeric($cleanedPrice)) {
                $request->merge(['price_paid' => (float) $cleanedPrice]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'concentration' => 'required|string',
            'category' => 'required',
            'size_ml' => 'required|integer|min:1',
            'remaining_ml' => 'required|integer|min:0',
            'season' => 'required|string',
            'top_notes' => 'nullable|string',
            'heart_notes' => 'nullable|string',
            'base_notes' => 'nullable|string',
            'longevity' => 'required|string',
            'sillage' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
            'price_paid' => 'nullable|numeric',
            'batch_code' => 'nullable|string',
            'perfumer' => 'nullable|string',
            'year_released' => 'nullable|integer',
            'description' => 'nullable|string',
            'main_accords' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_url' => 'nullable|string',
            'is_favorite' => 'nullable|boolean',
        ]);

        $isFavorite = $request->boolean('is_favorite');

        $categories = [];
        if (isset($validated['category'])) {
            if (is_array($validated['category'])) {
                $categories = $validated['category'];
            } elseif (is_string($validated['category'])) {
                $categories = preg_split('/[•,]/', $validated['category']);
            }
        }
        $categories = array_values(array_filter(array_map('trim', $categories)));

        if (empty($categories)) {
            $categories = ['Daily Driver'];
        }

        $validated['category'] = implode(', ', $categories);
        $validated['is_favorite'] = $isFavorite;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('images/perfumes');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'perfume_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['image_url'] = '/images/perfumes/'.$filename;
        } elseif (empty($validated['image_url'])) {
            $defaultImages = [
                '/images/hero-perfume.jpg',
                '/images/oud-noir.jpg',
                '/images/aqua-amara.jpg',
                '/images/ambre-etoilee.jpg',
                '/images/rose-rouge.jpg',
            ];
            $validated['image_url'] = $defaultImages[array_rand($defaultImages)];
        }

        Perfume::create($validated);

        if ($request->filled('from_wishlist')) {
            $wishlistItem = Wishlist::find($request->input('from_wishlist'));
            if ($wishlistItem) {
                $wishlistItem->delete();

                return redirect()->route('wardrobe')->with('success', "Parfum \"{$validated['name']}\" berhasil dipindahkan dari wishlist ke wardrobe Anda!");
            }
        }

        return redirect()->route('wardrobe')->with('success', 'Parfum berhasil ditambahkan ke koleksi wardrobe Anda!');
    }

    /**
     * Update an existing perfume flacon.
     */
    public function updatePerfume(Request $request, Perfume $perfume): RedirectResponse
    {
        // Pastikan field penting tetap mempertahankan nilai tersimpan jika tidak diubah
        if (! $request->has('category') || empty($request->input('category'))) {
            $rawCat = $perfume->getRawOriginal('category') ?: 'Daily Driver';
            $request->merge([
                'category' => $rawCat,
            ]);
        }

        if (! $request->filled('concentration')) {
            $request->merge(['concentration' => $perfume->concentration ?: 'Eau de Parfum']);
        }

        if (! $request->filled('season')) {
            $request->merge(['season' => $perfume->season ?: 'All Season']);
        }

        if (! $request->filled('longevity')) {
            $request->merge(['longevity' => $perfume->longevity ?: 'Long Lasting (8-10h)']);
        }

        if (! $request->filled('sillage')) {
            $request->merge(['sillage' => $perfume->sillage ?: 'Moderate']);
        }

        if (! $request->filled('size_ml')) {
            $request->merge(['size_ml' => $perfume->size_ml ?: 100]);
        }

        if (! $request->filled('remaining_ml')) {
            $request->merge(['remaining_ml' => $perfume->remaining_ml ?: 0]);
        }

        if ($request->filled('rating')) {
            $cleanedRating = str_replace(',', '.', (string) $request->input('rating'));
            if (is_numeric($cleanedRating)) {
                $request->merge(['rating' => (float) $cleanedRating]);
            }
        } elseif ($perfume->rating !== null) {
            $request->merge(['rating' => (float) $perfume->rating]);
        }

        if ($request->filled('price_paid')) {
            $cleanedPrice = preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string) $request->input('price_paid')));
            if (is_numeric($cleanedPrice)) {
                $request->merge(['price_paid' => (float) $cleanedPrice]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'concentration' => 'required|string',
            'category' => 'required',
            'size_ml' => 'required|integer|min:1',
            'remaining_ml' => 'required|integer|min:0',
            'season' => 'required|string',
            'top_notes' => 'nullable|string',
            'heart_notes' => 'nullable|string',
            'base_notes' => 'nullable|string',
            'longevity' => 'required|string',
            'sillage' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
            'price_paid' => 'nullable|numeric',
            'batch_code' => 'nullable|string',
            'perfumer' => 'nullable|string',
            'year_released' => 'nullable|integer',
            'description' => 'nullable|string',
            'main_accords' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_url' => 'nullable|string',
            'is_favorite' => 'nullable',
        ]);

        $isFavorite = $request->boolean('is_favorite');

        $categories = [];
        if (isset($validated['category'])) {
            if (is_array($validated['category'])) {
                $categories = $validated['category'];
            } elseif (is_string($validated['category'])) {
                $categories = preg_split('/[•,]/', $validated['category']);
            }
        }
        $categories = array_values(array_filter(array_map('trim', $categories)));

        if (empty($categories)) {
            $categories = ['Daily Driver'];
        }

        $validated['category'] = implode(', ', $categories);
        $validated['is_favorite'] = $isFavorite;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('images/perfumes');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'perfume_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['image_url'] = '/images/perfumes/'.$filename;
        } elseif (empty($validated['image_url'])) {
            $validated['image_url'] = $perfume->image_url ?? '/images/hero-perfume.jpg';
        }

        $perfume->update($validated);

        return redirect()->back()->with('success', "Detail parfum \"{$perfume->name}\" berhasil diperbarui!");
    }

    /**
     * Delete a perfume flacon from wardrobe.
     */
    public function destroyPerfume(Perfume $perfume): RedirectResponse
    {
        $name = $perfume->name;
        $perfume->delete();

        return redirect()->route('wardrobe')->with('success', "Parfum \"{$name}\" berhasil dihapus dari koleksi wardrobe.");
    }

    /**
     * Layering Lab: Curated combinations and interactive pairing analyzer.
     */
    public function layering(Request $request): View
    {
        $perfumes = Perfume::orderBy('brand')->orderBy('name')->get();
        $curatedCombos = LayeringAdvisor::getCuratedCombos($perfumes);

        // Ambil saved combos dari database dan ubah formatnya agar selaras dengan $curatedCombos
        $savedCombosDb = SavedLayeringCombo::with(['basePerfume', 'accentPerfume'])->latest()->get();
        $savedCombosFormatted = $savedCombosDb->map(function ($combo) {
            // Tambahkan 'exotic' dan kategori lainnya di sini
            $vibeLabels = [
                'evening' => 'Malam / Formal',
                'fresh' => 'Fresh & Energetic',
                'date' => 'Kencan Romantis',
                'office' => 'Kantor & Profesional',
                'casual' => 'Kasual Harian',
                'exotic' => 'Eksotis & Misterius',
                'gourmand' => 'Gourmand / Manis',
                'clean' => 'Old Money & Clean',
                'saved' => 'Arsip Kustom',
                'all' => 'Semua Kombo',
            ];

            $rawCategory = $combo->vibe_category;

            $vibeText = $vibeLabels[$rawCategory] ?? ($rawCategory ? ucfirst($rawCategory) : 'Arsip Kustom');
            $categoryKey = isset($vibeLabels[$rawCategory]) ? $rawCategory : 'evening';

            return [
                'id' => $combo->id,
                'title' => $combo->title,
                'tagline' => 'Arsip racikan kustom pribadi Anda.',
                'vibe' => $vibeText,
                'vibe_category' => $categoryKey,
                'score' => $combo->compatibility_score,
                'base_perfume' => $combo->basePerfume,
                'accent_perfume' => $combo->accentPerfume,
                'accords' => ['Custom Blend', 'Personal Recipe'],
                'why_it_works' => $combo->notes_bridge,
                'spray_ratio' => $combo->spray_ratio,
                'technique' => $combo->application_technique ?? 'Semprotkan sesuai preferensi kustom.',
                'season' => $combo->season ?? 'All Season',
                'is_saved' => true,
            ];
        })->toArray();

        // Gabungkan saved combos di urutan paling atas, diikuti curated combos
        $combos = array_merge($savedCombosFormatted, $curatedCombos);

        $selectedCategory = $request->input('category', 'all');
        if ($selectedCategory !== 'all') {
            $combos = array_values(array_filter($combos, function ($c) use ($selectedCategory) {
                return ($c['vibe_category'] ?? '') === $selectedCategory;
            }));
        }

        return view('layering', compact('combos', 'perfumes', 'selectedCategory'));
    }

    /**
     * Live analysis of 2 perfumes selected in the Custom Layering Mixer.
     */
    public function analyzeLayering(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'perfume_a_id' => 'required|exists:perfumes,id',
            'perfume_b_id' => 'required|exists:perfumes,id|different:perfume_a_id',
        ]);

        $perfumeA = Perfume::findOrFail($validated['perfume_a_id']);
        $perfumeB = Perfume::findOrFail($validated['perfume_b_id']);

        $analysis = LayeringAdvisor::analyzePair($perfumeA, $perfumeB);

        return response()->json([
            'success' => true,
            'analysis' => $analysis,
        ]);
    }

    /**
     * Scent of the Day (SOTD) Journal with Smart SOTD Recommendations.
     */
    public function sotd(Request $request): View
    {
        $perfumes = Perfume::orderBy('name')->get();
        $logs = SotdLog::latest('date')->get();
        $mostWorn = SotdLog::select('perfume_name', DB::raw('count(*) as count'))
            ->groupBy('perfume_name')
            ->orderByDesc('count')
            ->limit(3)
            ->get();

        $temperature = $request->input('temperature', 'warm');
        $activity = $request->input('activity', 'office');
        $vibe = $request->input('vibe', 'clean');

        $initialRecommendation = LayeringAdvisor::getSotdRecommendation($perfumes, $temperature, $activity, $vibe);

        return view('sotd', compact('perfumes', 'logs', 'mostWorn', 'initialRecommendation', 'temperature', 'activity', 'vibe'));
    }

    /**
     * API for live SOTD Recommendation based on temperature, activity, and vibe.
     */
    public function recommendSotd(Request $request): JsonResponse
    {
        $nowWib = Carbon::now('Asia/Jakarta');

        $vibe = $request->input('vibe', 'clean');
        $temperature = $request->input('temperature', 'warm');
        $activity = $request->input('activity', 'office');

        $perfumes = Perfume::all();

        $recommendation = LayeringAdvisor::getSotdRecommendation(
            $perfumes,
            $temperature,
            $activity,
            $vibe
        );

        return response()->json([
            'success' => true,
            'current_time_wib' => $nowWib->format('H:i T'),
            'recommendation' => $recommendation,
        ]);
    }

    /**
     * Helper untuk menghitung penyesuaian skor berdasarkan cuaca dan notes parfum.
     */
    private function calculateWeatherScore($perfume, string $temperature): int
    {
        $scoreModifier = 0;
        $notesLower = strtolower(($perfume->top_notes ?? '').' '.($perfume->heart_notes ?? '').' '.($perfume->base_notes ?? ''));
        $categoryLower = strtolower(is_array($perfume->category) ? implode(' ', $perfume->category) : ($perfume->category ?? ''));
        $combinedText = $notesLower.' '.$categoryLower;

        $warmKeywords = ['vanilla', 'amber', 'leather', 'oud', 'spice', 'cinnamon', 'coffee', 'caramel', 'tobacco', 'rum', 'gourmand', 'sandalwood', 'boozy', 'resins', 'incense', 'patchouli'];
        $freshKeywords = ['citrus', 'bergamot', 'lemon', 'mandarin', 'lime', 'grapefruit', 'sea', 'aquatic', 'marine', 'mint', 'green', 'cucumber', 'neroli', 'blue'];

        $hasWarm = collect($warmKeywords)->contains(fn ($kw) => str_contains($combinedText, $kw));
        $hasFresh = collect($freshKeywords)->contains(fn ($kw) => str_contains($combinedText, $kw));

        if ($temperature === 'cold' || $temperature === 'cool') {
            if ($hasWarm) {
                $scoreModifier += 35;
            }
            if ($hasFresh && ! $hasWarm) {
                $scoreModifier -= 45;
            }
        } elseif ($temperature === 'hot') {
            if ($hasFresh) {
                $scoreModifier += 35;
            }
            if ($hasWarm && ! $hasFresh) {
                $scoreModifier -= 45;
            }
        }

        return $scoreModifier;
    }

    /**
     * Helper untuk menghitung jumlah semprotan (spray) ideal berdasarkan konsentrasi, sillage, dan notes.
     * Dikalibrasi untuk preferensi harian pengguna (default baseline: 8 sprays).
     */
    private function calculateIdealSprays($perfume, int $userBasePreference = 8): int
    {
        $baseSprays = $userBasePreference;

        $notes = strtolower(($perfume->top_notes ?? '').' '.($perfume->heart_notes ?? '').' '.($perfume->base_notes ?? ''));
        $concentration = strtolower($perfume->concentration ?? '');
        $sillage = strtolower($perfume->sillage ?? '');
        $longevity = strtolower($perfume->longevity ?? '');

        // Reduksi jika parfum sangat pekat / beast mode agar tetap seimbang dan tidak cloying
        if (str_contains($concentration, 'extrait') || str_contains($concentration, 'elixir') || str_contains($sillage, 'heavy') || str_contains($sillage, 'intense') || str_contains($sillage, 'beast') || str_contains($longevity, 'beast')) {
            $baseSprays -= 2;
        } elseif (str_contains($concentration, 'eau de toilette') || str_contains($concentration, 'cologne') || str_contains($sillage, 'intimate') || str_contains($sillage, 'soft') || str_contains($sillage, 'moderate')) {
            $baseSprays += 1;
        }

        $heavyNotes = ['oud', 'leather', 'tobacco', 'patchouli', 'incense', 'spices', 'vanilla', 'amber'];
        $lightNotes = ['citrus', 'bergamot', 'lemon', 'sea', 'aquatic', 'mint', 'green', 'tea', 'neroli'];

        $hasHeavy = collect($heavyNotes)->contains(fn ($n) => str_contains($notes, $n));
        $hasLight = collect($lightNotes)->contains(fn ($n) => str_contains($notes, $n));

        if ($hasHeavy && ! $hasLight) {
            $baseSprays -= 1;
        } elseif ($hasLight && ! $hasHeavy) {
            $baseSprays += 1;
        }

        // Untuk pengguna dengan baseline 8 sprays, rentang semprotan ideal berkisar antara 5 (parfum pekat/beast) hingga 10 (parfum ringan/segar)
        return max(5, min(10, $baseSprays));
    }

    /**
     * Store SOTD log entry.
     */
    public function storeSotd(Request $request): RedirectResponse
    {
        if ($request->filled('perfume_id')) {
            $perfume = Perfume::find($request->perfume_id);
            if ($perfume) {
                $request->merge([
                    'perfume_name' => $perfume->name,
                    'brand' => $perfume->brand,
                ]);
            }
        }

        $isLayering = $request->boolean('is_layering');

        $validated = $request->validate([
            'perfume_id' => 'nullable|exists:perfumes,id',
            'perfume_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'is_layering' => 'nullable',
            'secondary_perfume_id' => $isLayering ? 'required|exists:perfumes,id|different:perfume_id' : 'nullable|exists:perfumes,id',
            'secondary_sprays' => $isLayering ? 'required|integer|min:1|max:30' : 'nullable|integer|min:1|max:30',
            'date' => 'required|date',
            'sprays' => 'required|integer|min:1|max:30',
            'spray_spots' => 'nullable|string',
            'weather' => 'nullable|string',
            'occasion' => 'nullable|string',
            'mood' => 'nullable|string',
            'compliments_count' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ], [
            'secondary_perfume_id.required' => 'Pilih parfum kedua jika menggunakan mode layering.',
            'secondary_perfume_id.different' => 'Parfum kedua untuk layering harus berbeda dengan parfum pertama.',
        ]);

        $validated['is_layering'] = $isLayering;

        if ($isLayering && ! empty($validated['secondary_perfume_id'])) {
            $secondaryPerfume = Perfume::find($validated['secondary_perfume_id']);
            if ($secondaryPerfume) {
                $validated['secondary_perfume_name'] = $secondaryPerfume->name;
                $validated['secondary_brand'] = $secondaryPerfume->brand;
            }
        } else {
            $validated['secondary_perfume_id'] = null;
            $validated['secondary_perfume_name'] = null;
            $validated['secondary_brand'] = null;
            $validated['secondary_sprays'] = null;
        }

        SotdLog::create($validated);

        if (! empty($validated['perfume_id'])) {
            $perfume = Perfume::find($validated['perfume_id']);
            if ($perfume) {
                $mlDeducted = $validated['sprays'] * 0.1;
                $newRemaining = max(0, $perfume->remaining_ml - $mlDeducted);

                $perfume->update([
                    'remaining_ml' => round($newRemaining, 1),
                ]);
            }
        }

        if ($isLayering && ! empty($validated['secondary_perfume_id'])) {
            $secondaryPerfume = Perfume::find($validated['secondary_perfume_id']);
            if ($secondaryPerfume) {
                $secondarySprays = (int) ($validated['secondary_sprays'] ?? $validated['sprays']);
                $mlDeducted = $secondarySprays * 0.1;
                $newRemaining = max(0, $secondaryPerfume->remaining_ml - $mlDeducted);

                $secondaryPerfume->update([
                    'remaining_ml' => round($newRemaining, 1),
                ]);
            }
        }

        $message = $isLayering
            ? 'Kombo Layering SOTD berhasil dicatat dan volume kedua botol telah diperbarui!'
            : 'Scent of the Day berhasil dicatat dan volume botol telah diperbarui!';

        return redirect()->route('sotd')->with('success', $message);
    }

    /**
     * Dedicated Fragrantica-style perfume page.
     */
    public function show(Perfume $perfume): View
    {
        $accords = FragranceHelper::getAccords($perfume);
        $emotions = FragranceHelper::getEmotions($perfume);
        $seasonality = FragranceHelper::getSeasonality($perfume);

        $recommendedSprays = $this->calculateIdealSprays($perfume, 8);

        $related = Perfume::where('id', '!=', $perfume->id)
            ->where(function ($q) use ($perfume) {
                $q->where('brand', $perfume->brand)
                    ->orWhere('category', $perfume->category);
            })
            ->limit(4)
            ->get();

        return view('perfume-show', compact('perfume', 'accords', 'emotions', 'seasonality', 'recommendedSprays', 'related'));
    }

    /**
     * Note Explorer & Fragrantica Olfactory Pyramid.
     */
    public function notes(Request $request): View
    {
        $perfumes = Perfume::orderBy('name')->get();

        $selectedPerfumeId = $request->input('perfume_id');
        $selectedPerfume = $selectedPerfumeId
            ? Perfume::find($selectedPerfumeId)
            : (Perfume::where('name', 'like', '%Naughty Dates%')->first() ?? $perfumes->first());

        $selectedAccords = $selectedPerfume ? FragranceHelper::getAccords($selectedPerfume) : [];
        $selectedEmotions = $selectedPerfume ? FragranceHelper::getEmotions($selectedPerfume) : [];
        $selectedSeasonality = $selectedPerfume ? FragranceHelper::getSeasonality($selectedPerfume) : [];

        $topNotesMap = [];
        $heartNotesMap = [];
        $baseNotesMap = [];

        foreach ($perfumes as $p) {
            if ($p->top_notes) {
                foreach (array_map('trim', explode(',', $p->top_notes)) as $note) {
                    if ($note !== '') {
                        $topNotesMap[$note][] = $p;
                    }
                }
            }
            if ($p->heart_notes) {
                foreach (array_map('trim', explode(',', $p->heart_notes)) as $note) {
                    if ($note !== '') {
                        $heartNotesMap[$note][] = $p;
                    }
                }
            }
            if ($p->base_notes) {
                foreach (array_map('trim', explode(',', $p->base_notes)) as $note) {
                    if ($note !== '') {
                        $baseNotesMap[$note][] = $p;
                    }
                }
            }
        }

        ksort($topNotesMap);
        ksort($heartNotesMap);
        ksort($baseNotesMap);

        return view('notes', compact(
            'perfumes',
            'selectedPerfume',
            'selectedAccords',
            'selectedEmotions',
            'selectedSeasonality',
            'topNotesMap',
            'heartNotesMap',
            'baseNotesMap'
        ));
    }

    /**
     * Wishlist & Backup Bottle Radar.
     */
    public function wishlist(Request $request): View
    {
        $activeTab = $request->input('tab', 'wishlist');
        if (! array_key_exists($activeTab, Wishlist::TAB_TYPES)) {
            $activeTab = 'wishlist';
        }

        $wishlistCount = Wishlist::where('status', '!=', 'Backup Bottle')->count();
        $backupCount = Wishlist::where('status', 'Backup Bottle')->count();

        $query = Wishlist::query();

        if ($activeTab === 'backup') {
            $query->where('status', 'Backup Bottle');
        } else {
            $query->where('status', '!=', 'Backup Bottle');
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('target_notes', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        // Status Uji Filter (hanya berlaku pada tab wishlist)
        if ($activeTab === 'wishlist' && $request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        // Prioritas Filter
        if ($request->filled('priority') && $request->input('priority') !== 'all') {
            $query->where('priority', $request->input('priority'));
        }

        $wishlists = $query->latest()->get();
        $totalEstimatedPrice = $wishlists->sum('estimated_price');

        $statuses = $activeTab === 'backup'
            ? ['Backup Bottle']
            : ['Wishlist', 'Testing', 'Ordered Sample'];

        $priorities = [
            'Must Have (High)',
            'Medium',
            'Low / Curious',
        ];

        return view('wishlist', compact(
            'wishlists',
            'totalEstimatedPrice',
            'statuses',
            'priorities',
            'activeTab',
            'wishlistCount',
            'backupCount'
        ));
    }

    public function storeWishlist(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'concentration' => 'nullable|string',
            'type' => 'required|string',
            'priority' => 'required|string',
            'status' => 'required|string',
            'estimated_price' => 'nullable|numeric',
            'target_notes' => 'nullable|string',
            'blind_buy_risk' => 'required|string',
            'reason' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_url' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('images/wishlists');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'wishlist_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['image_url'] = '/images/wishlists/'.$filename;
        } elseif (empty($validated['image_url'])) {
            $defaultImages = [
                '/images/hero-perfume.jpg',
                '/images/oud-noir.jpg',
                '/images/aqua-amara.jpg',
                '/images/ambre-etoilee.jpg',
                '/images/rose-rouge.jpg',
            ];
            $validated['image_url'] = $defaultImages[array_rand($defaultImages)];
        }

        Wishlist::create($validated);

        $redirectTab = $validated['status'] === 'Backup Bottle' ? 'backup' : 'wishlist';
        $message = $redirectTab === 'backup'
            ? 'Backup bottle berhasil dicatat ke daftar cadangan!'
            : 'Parfum impian berhasil dicatat ke radar wishlist!';

        return redirect()->route('wishlist', ['tab' => $redirectTab])->with('success', $message);
    }

    public function updateWishlist(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'concentration' => 'nullable|string',
            'type' => 'required|string',
            'priority' => 'required|string',
            'status' => 'required|string',
            'estimated_price' => 'nullable|numeric',
            'target_notes' => 'nullable|string',
            'blind_buy_risk' => 'required|string',
            'reason' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_url' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('images/wishlists');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'wishlist_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['image_url'] = '/images/wishlists/'.$filename;
        }

        $wishlist->update($validated);

        $redirectTab = $validated['status'] === 'Backup Bottle' ? 'backup' : 'wishlist';

        return redirect()->route('wishlist', ['tab' => $redirectTab])->with('success', "Target \"{$wishlist->name}\" berhasil diperbarui!");
    }

    public function moveToWardrobe(Wishlist $wishlist): RedirectResponse
    {
        return redirect()->route('wardrobe', [
            'from_wishlist' => $wishlist->id,
            'prefill_name' => $wishlist->name,
            'prefill_brand' => $wishlist->brand,
            'prefill_concentration' => $wishlist->concentration,
            'prefill_price_paid' => $wishlist->estimated_price,
            'prefill_target_notes' => $wishlist->target_notes,
            'prefill_image_url' => $wishlist->image_url,
            'prefill_reason' => $wishlist->reason,
        ])->with('info', "Data \"{$wishlist->name}\" dari wishlist sudah diisi otomatis. Lengkapi detail lainnya lalu simpan!");
    }

    public function destroyWishlist(Wishlist $wishlist): RedirectResponse
    {
        $name = $wishlist->name;
        $redirectTab = $wishlist->status === 'Backup Bottle' ? 'backup' : 'wishlist';
        $wishlist->delete();

        return redirect()->route('wishlist', ['tab' => $redirectTab])->with('success', "Parfum '{$name}' berhasil dihapus.");
    }

    /**
     * Analytics & Vault Insights.
     */
    public function analytics(): View
    {
        $perfumes = Perfume::all();
        $totalBottles = $perfumes->count();
        $totalMl = $perfumes->sum('remaining_ml');
        $totalCapacityMl = $perfumes->sum('size_ml');
        $totalEstimatedValue = $perfumes->sum('price_paid');

        $concentrations = $perfumes->groupBy('concentration')->map->count();

        // Filter dan hitung kategori spesifik secara fleksibel (mendukung array, JSON, pemisah koma/titik, & case-insensitive)
        $targetCategories = [
            'Signature Scent',
            'Niche Royalty',
            'Daily Driver',
            'Summer Freshies',
            'Warm Gourmands',
            'Evening & Date Night',
            'Decant / Travel',
        ];

        $categoriesCounts = [];
        foreach ($targetCategories as $cat) {
            $categoriesCounts[$cat] = $perfumes->filter(function ($p) use ($cat) {
                $rawCat = $p->category;
                $catString = is_array($rawCat)
                    ? implode(' ', $rawCat)
                    : str_replace(['[', ']', '"', "'"], '', (string) $rawCat);

                return str_contains(strtolower($catString), strtolower($cat));
            })->count();
        }
        $categories = collect($categoriesCounts);

        $seasons = [
            'Panas terik / Cerah' => $perfumes->filter(fn ($p) => str_contains($p->season, 'Summer') || str_contains($p->season, 'Spring') || str_contains($p->season, 'Panas') || str_contains($p->season, 'Cerah'))->count(),
            'Dingin / Hujan' => $perfumes->filter(fn ($p) => str_contains($p->season, 'Winter') || str_contains($p->season, 'Autumn') || str_contains($p->season, 'Dingin') || str_contains($p->season, 'Hujan'))->count(),
            'All Season' => $perfumes->filter(fn ($p) => str_contains($p->season, 'All'))->count(),
        ];

        $longevities = $perfumes->groupBy('longevity')->map->count();
        $sotdCount = SotdLog::count();
        $totalCompliments = SotdLog::sum('compliments_count');

        // Ambil daftar parfum yang mendapatkan pujian (compliments) dari log SOTD
        $complimentedPerfumes = SotdLog::select('perfume_name', 'brand', DB::raw('sum(compliments_count) as total_compliments'))
            ->whereNotNull('perfume_name')
            ->groupBy('perfume_name', 'brand')
            ->having('total_compliments', '>', 0)
            ->orderByDesc('total_compliments')
            ->get();

        return view('analytics', compact(
            'totalBottles',
            'totalMl',
            'totalCapacityMl',
            'totalEstimatedValue',
            'concentrations',
            'categories',
            'seasons',
            'longevities',
            'sotdCount',
            'totalCompliments',
            'complimentedPerfumes'
        ));
    }

    public function uploadHeroVideo(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimes:mp4,webm,mov,ogg|max:102400',
        ]);

        $file = $request->file('video');
        $videoDir = public_path('videos');
        if (! file_exists($videoDir)) {
            mkdir($videoDir, 0755, true);
        }

        $file->move($videoDir, 'hero.mp4');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Video latar belakang berhasil diperbarui!',
                'video_url' => asset('videos/hero.mp4').'?v='.time(),
            ]);
        }

        return redirect()->back()->with('success', 'Video latar belakang beranda berhasil diperbarui!');
    }

    public function saveCombo(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'perfume_a_id' => 'required|exists:perfumes,id',
            'perfume_b_id' => 'required|exists:perfumes,id',
            'compatibility_score' => 'required|integer',
            'spray_ratio' => 'required|string',
            'application_technique' => 'nullable|string',
            'notes_bridge' => 'nullable|string',
            'season' => 'nullable|string',
            'vibe_category' => 'nullable|string', // Pastikan ini ikut disimpan
        ]);

        SavedLayeringCombo::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kombo berhasil disimpan ke arsip!',
        ]);
    }

    public function deleteCombo($id)
    {
        $combo = SavedLayeringCombo::find($id);

        if (! $combo) {
            return response()->json([
                'success' => false,
                'message' => 'Kombo tidak ditemukan di database.',
            ], 404);
        }

        $combo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kombo berhasil dihapus dari arsip!',
        ]);
    }

    /**
     * Top 10 Fragrance Leaderboard.
     */
    public function topTen(Request $request): View
    {
        $listType = $request->input('list', 'universal');
        if (! array_key_exists($listType, TopTenItem::LIST_TYPES)) {
            $listType = 'universal';
        }

        $this->ensureTopTenSlots($listType);

        $existingItems = TopTenItem::with('perfume')
            ->where('list_type', $listType)
            ->orderBy('rank')
            ->get();

        // Filter pilihan parfum dropdown berdasarkan listType
        if ($listType === 'lokal') {
            $availablePerfumes = Perfume::where(function ($q) {
                $q->where('brand', 'like', '%Mykonos%')
                    ->orWhere('brand', 'like', '%HMNS%')
                    ->orWhere('brand', 'like', '%Project 1945%')
                    ->orWhere('brand', 'like', '%Saka%')
                    ->orWhere('brand', 'like', '%OURU%')
                    ->orWhere('brand', 'like', '%Velixir%')
                    ->orWhere('brand', 'like', '%Saudade%')
                    ->orWhere('brand', 'like', '%Burgundy%')
                    ->orWhere('brand', 'like', '%Scarlett%')
                    ->orWhere('brand', 'like', '%Scentco%')
                    ->orWhere('brand', 'like', '%Saff%');
            })->orderBy('brand')->orderBy('name')->get();

            // Fallback: jika terlalu sedikit, tampilkan semua
            if ($availablePerfumes->count() < 3) {
                $availablePerfumes = Perfume::orderBy('brand')->orderBy('name')->get();
            }
        } elseif ($listType === 'siang') {
            $availablePerfumes = Perfume::where(function ($q) {
                $q->where('season', 'like', '%Panas%')
                    ->orWhere('season', 'like', '%Cerah%')
                    ->orWhere('season', 'like', '%All%')
                    ->orWhere('category', 'like', '%Daily Driver%')
                    ->orWhere('category', 'like', '%Summer Freshies%');
            })->orderBy('brand')->orderBy('name')->get();

            if ($availablePerfumes->count() < 5) {
                $availablePerfumes = Perfume::orderBy('brand')->orderBy('name')->get();
            }
        } elseif ($listType === 'versatile') {
            $availablePerfumes = Perfume::where('season', 'like', '%All%')
                ->orderBy('brand')
                ->orderBy('name')
                ->get();

            if ($availablePerfumes->count() < 3) {
                $availablePerfumes = Perfume::orderBy('brand')->orderBy('name')->get();
            }
        } elseif ($listType === 'malam') {
            $availablePerfumes = Perfume::where(function ($q) {
                $q->where('season', 'like', '%Dingin%')
                    ->orWhere('season', 'like', '%Hujan%')
                    ->orWhere('season', 'like', '%All%')
                    ->orWhere('category', 'like', '%Evening%')
                    ->orWhere('category', 'like', '%Date%')
                    ->orWhere('category', 'like', '%Gourmand%')
                    ->orWhere('category', 'like', '%Special%');
            })->orderBy('brand')->orderBy('name')->get();

            if ($availablePerfumes->count() < 5) {
                $availablePerfumes = Perfume::orderBy('brand')->orderBy('name')->get();
            }
        } else {
            $availablePerfumes = Perfume::orderBy('brand')->orderBy('name')->get();
        }

        // Statistik singkat leaderboard
        $filledCount = $existingItems->filter(fn ($item) => $item->perfume_id !== null)->count();
        $filledPerfumes = $existingItems->map(fn ($item) => $item->perfume)->filter();
        $avgRating = $filledPerfumes->count() > 0 ? round($filledPerfumes->avg('rating'), 2) : 0;

        $brands = $filledPerfumes->pluck('brand')->filter();
        $topBrand = $brands->count() > 0 ? $brands->countBy()->sortDesc()->keys()->first() : '-';

        $listTypes = TopTenItem::LIST_TYPES;

        return view('top-10', compact(
            'existingItems',
            'availablePerfumes',
            'filledCount',
            'avgRating',
            'topBrand',
            'listType',
            'listTypes'
        ));
    }

    /**
     * Ensure 10 rank slots exist for the given list_type.
     */
    private function ensureTopTenSlots(string $listType): void
    {
        $existingItems = TopTenItem::where('list_type', $listType)->orderBy('rank')->get();

        if ($existingItems->count() < 10) {
            $usedPerfumeIds = $existingItems->pluck('perfume_id')->filter()->toArray();

            if ($listType === 'lokal') {
                $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                    ->where(function ($q) {
                        $q->where('brand', 'like', '%Mykonos%')
                            ->orWhere('brand', 'like', '%HMNS%')
                            ->orWhere('brand', 'like', '%Project 1945%')
                            ->orWhere('brand', 'like', '%Saka%')
                            ->orWhere('brand', 'like', '%OURU%')
                            ->orWhere('brand', 'like', '%Velixir%')
                            ->orWhere('brand', 'like', '%Saudade%')
                            ->orWhere('brand', 'like', '%Burgundy%')
                            ->orWhere('brand', 'like', '%Scarlett%')
                            ->orWhere('brand', 'like', '%Scentco%')
                            ->orWhere('brand', 'like', '%Saff%');
                    })
                    ->orderByDesc('rating')
                    ->take(10)
                    ->get();

                // Fallback ke semua perfume kalau terlalu sedikit
                if ($topPerfumes->count() < 10 - $existingItems->count()) {
                    $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                        ->orderByDesc('rating')
                        ->take(10)
                        ->get();
                }
            } elseif ($listType === 'siang') {
                $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                    ->where(function ($q) {
                        $q->where('season', 'like', '%Panas%')
                            ->orWhere('season', 'like', '%Cerah%')
                            ->orWhere('season', 'like', '%All%')
                            ->orWhere('category', 'like', '%Daily Driver%')
                            ->orWhere('category', 'like', '%Summer Freshies%');
                    })
                    ->orderByDesc('rating')
                    ->take(10)
                    ->get();

                if ($topPerfumes->count() < 10 - $existingItems->count()) {
                    $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                        ->orderByDesc('rating')
                        ->take(10)
                        ->get();
                }
            } elseif ($listType === 'versatile') {
                $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                    ->where('season', 'like', '%All%')
                    ->orderByDesc('rating')
                    ->take(10)
                    ->get();

                if ($topPerfumes->count() < 10 - $existingItems->count()) {
                    $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                        ->orderByDesc('rating')
                        ->take(10)
                        ->get();
                }
            } elseif ($listType === 'malam') {
                $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                    ->where(function ($q) {
                        $q->where('season', 'like', '%Dingin%')
                            ->orWhere('season', 'like', '%Hujan%')
                            ->orWhere('season', 'like', '%All%')
                            ->orWhere('category', 'like', '%Evening%')
                            ->orWhere('category', 'like', '%Date%')
                            ->orWhere('category', 'like', '%Gourmand%')
                            ->orWhere('category', 'like', '%Special%');
                    })
                    ->orderByDesc('rating')
                    ->take(10)
                    ->get();

                if ($topPerfumes->count() < 10 - $existingItems->count()) {
                    $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                        ->orderByDesc('rating')
                        ->take(10)
                        ->get();
                }
            } else {
                $topPerfumes = Perfume::whereNotIn('id', $usedPerfumeIds)
                    ->orderByDesc('rating')
                    ->take(10)
                    ->get();
            }

            $categoryLabel = match ($listType) {
                'lokal' => 'Parfum Lokal',
                'siang' => 'Parfum Siang Hari',
                'versatile' => 'Parfum Versatile',
                'malam' => 'Parfum Malam Hari',
                default => 'Universal',
            };

            $perfumeIndex = 0;
            for ($r = 1; $r <= 10; $r++) {
                $item = $existingItems->firstWhere('rank', $r);
                if (! $item) {
                    $assignedPerfume = $topPerfumes[$perfumeIndex] ?? null;
                    if ($assignedPerfume) {
                        $perfumeIndex++;
                    }
                    TopTenItem::create([
                        'list_type' => $listType,
                        'rank' => $r,
                        'perfume_id' => $assignedPerfume?->id,
                        'notes' => $assignedPerfume ? "Pilihan peringkat #{$r} dalam kategori {$categoryLabel}." : null,
                    ]);
                }
            }
        }
    }

    /**
     * Update an individual rank slot in Top 10.
     */
    public function updateTopTenRank(Request $request, int $rank): RedirectResponse
    {
        $validListTypes = implode(',', array_keys(TopTenItem::LIST_TYPES));
        $validated = $request->validate([
            'list_type' => 'nullable|string|in:'.$validListTypes,
            'perfume_id' => 'nullable|exists:perfumes,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $listType = $validated['list_type'] ?? 'universal';

        $item = TopTenItem::firstOrCreate(['list_type' => $listType, 'rank' => $rank]);

        $newPerfumeId = ! empty($validated['perfume_id']) ? (int) $validated['perfume_id'] : null;

        // Jika parfum ini sudah ada di slot peringkat lain dalam list yang sama, tukar posisinya (swap)
        if ($newPerfumeId !== null) {
            $conflictItem = TopTenItem::where('list_type', $listType)
                ->where('perfume_id', $newPerfumeId)
                ->where('rank', '!=', $rank)
                ->first();

            if ($conflictItem) {
                $conflictItem->update(['perfume_id' => $item->perfume_id]);
            }
        }

        $item->update([
            'perfume_id' => $newPerfumeId,
            'notes' => $validated['notes'] ?? $item->notes,
        ]);

        $perfumeName = $item->fresh()->perfume?->name ?? 'Kosong';

        return redirect()->route('top10', ['list' => $listType])
            ->with('success', "Peringkat #{$rank} berhasil diperbarui: {$perfumeName}!");
    }

    /**
     * Swap positions (Move Up or Down).
     */
    public function swapTopTen(Request $request): RedirectResponse
    {
        $validListTypes = implode(',', array_keys(TopTenItem::LIST_TYPES));
        $validated = $request->validate([
            'rank' => 'required|integer|min:1|max:10',
            'direction' => 'required|in:up,down',
            'list_type' => 'nullable|string|in:'.$validListTypes,
        ]);

        $listType = $validated['list_type'] ?? 'universal';
        $currentRank = (int) $validated['rank'];
        $targetRank = $validated['direction'] === 'up' ? $currentRank - 1 : $currentRank + 1;

        if ($targetRank < 1 || $targetRank > 10) {
            return redirect()->route('top10', ['list' => $listType])
                ->with('error', 'Peringkat sudah berada di batas posisi.');
        }

        $currentItem = TopTenItem::firstOrCreate(['list_type' => $listType, 'rank' => $currentRank]);
        $targetItem = TopTenItem::firstOrCreate(['list_type' => $listType, 'rank' => $targetRank]);

        // Tukar isi (perfume_id dan notes)
        $tempPerfumeId = $currentItem->perfume_id;
        $tempNotes = $currentItem->notes;

        $currentItem->update(['perfume_id' => $targetItem->perfume_id, 'notes' => $targetItem->notes]);
        $targetItem->update(['perfume_id' => $tempPerfumeId, 'notes' => $tempNotes]);

        return redirect()->route('top10', ['list' => $listType])
            ->with('success', "Posisi peringkat #{$currentRank} dan #{$targetRank} berhasil ditukar!");
    }

    /**
     * Remove a perfume from a rank slot.
     */
    public function removeTopTenRank(Request $request, int $rank): RedirectResponse
    {
        $listType = $request->input('list_type', 'universal');

        $item = TopTenItem::where('list_type', $listType)->where('rank', $rank)->first();
        if ($item) {
            $item->update(['perfume_id' => null, 'notes' => null]);
        }

        return redirect()->route('top10', ['list' => $listType])
            ->with('success', "Peringkat #{$rank} telah dikosongkan.");
    }
}
