@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 pb-8 border-b border-white/[0.08]">
        <div>
            <div class="flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.25em] text-zinc-400 mb-2">
                Lab Olfaktif Kolektor
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-white tracking-tight">
                Kombo <span class="italic font-light text-zinc-400">Layering Parfum</span>
            </h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-3 max-w-2xl font-light leading-relaxed">
                Eksplorasi seni padu padan parfum dari koleksi pribadi Anda. Temukan sinergi aroma unik yang melipatgandakan karakter, menyempurnakan ketahanan, dan menciptakan <span class="text-zinc-200">signature scent</span> eksklusif yang hanya milik Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="#custom-mixer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-lg hover:shadow-white/10">
                <svg class="w-4 h-4 text-zinc-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="3"/></svg>
                Eksperimen Mixer Kustom
            </a>
            <a href="{{ route('sotd') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-medium text-zinc-300 border border-white/10 bg-white/[0.03] hover:bg-white/[0.08] hover:text-white transition-all">
                <svg class="w-3.5 h-3.5 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                Jurnal SOTD
            </a>
        </div>
    </div>

    <!-- Haute Parfumerie: 3 Golden Rules of Layering -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-14">
        <div class="glass-panel p-5 rounded-2xl border border-white/[0.08] relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-500/[0.04] rounded-full blur-xl group-hover:bg-amber-500/[0.08] transition-all"></div>
            <div class="w-8 h-8 rounded-lg bg-white/[0.05] border border-white/10 flex items-center justify-center text-xs font-serif text-amber-200 mb-3.5">
                01
            </div>
            <h3 class="font-serif text-lg text-white font-medium mb-1">Heavier Base First</h3>
            <p class="text-xs text-zinc-400 font-light leading-relaxed">
                Selalu semprotkan botol yang lebih pekat (Oud, Vanilla, Kulit, Kayu, Amber) terlebih dahulu di titik hangat tubuh seperti dada atau tengkuk leher.
            </p>
        </div>

        <div class="glass-panel p-5 rounded-2xl border border-white/[0.08] relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-sky-500/[0.04] rounded-full blur-xl group-hover:bg-sky-500/[0.08] transition-all"></div>
            <div class="w-8 h-8 rounded-lg bg-white/[0.05] border border-white/10 flex items-center justify-center text-xs font-serif text-sky-200 mb-3.5">
                02
            </div>
            <h3 class="font-serif text-lg text-white font-medium mb-1">Light Accent on Top</h3>
            <p class="text-xs text-zinc-400 font-light leading-relaxed">
                Tumpuk dengan parfum segar (Citrus, Teh, Bunga, Spearmint, Aquatic) di kerah baju atau pergelangan tangan untuk memberi semerbak hembusan udara.
            </p>
        </div>

        <div class="glass-panel p-5 rounded-2xl border border-white/[0.08] relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-500/[0.04] rounded-full blur-xl group-hover:bg-emerald-500/[0.08] transition-all"></div>
            <div class="w-8 h-8 rounded-lg bg-white/[0.05] border border-white/10 flex items-center justify-center text-xs font-serif text-emerald-200 mb-3.5">
                03
            </div>
            <h3 class="font-serif text-lg text-white font-medium mb-1">Balanced Spray Ratio</h3>
            <p class="text-xs text-zinc-400 font-light leading-relaxed">
                Kombinasi konsentrasi tinggi (Extrait Beast Mode) hanya butuh 1-2 semprotan, diimbangi 3 semprotan Eau de Parfum segar agar tidak cloying.
            </p>
        </div>
    </div>


    <!-- Section: Interactive Custom Layering Studio / Mixer -->
    <div id="custom-mixer" class="glass-panel p-6 sm:p-10 rounded-3xl border border-white/[0.12] bg-[#121319] relative overflow-hidden mb-16 scroll-mt-24">
        <div class="relative z-10 max-w-3xl mb-8">
            <h2 class="font-serif text-3xl sm:text-4xl text-white font-light tracking-tight">
                Studio Mixer: Pasangkan 2 Botol Parfum
            </h2>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2 font-light leading-relaxed">
                Pilih 2 Parfum dari koleksi untuk menguji kecocokan aroma, menghitung skor harmoni secara real-time, dan mendapatkan panduan urutan semprot dari algoritma.
            </p>
        </div>

        <!-- Mixer Form -->
        <form id="mixer-form" class="relative z-10 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                
                <!-- Bottle A Picker -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/[0.08]">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-semibold text-zinc-200 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            Pilih Botol #1 (Base)
                        </label>
                        <span id="preview-badge-a" class="text-[10px] text-zinc-400">Pilih parfum</span>
                    </div>

                    <select id="select-perfume-a" name="perfume_a_id" required class="w-full bg-[#16171f] border border-zinc-700/80 rounded-xl px-4 py-3 text-xs text-zinc-200 focus:outline-none focus:border-amber-400/80 transition-colors [&>option]:bg-[#14151a] [&>option]:text-white">
                        <option value="">-- Pilih Parfum Pertama --</option>
                        @foreach($perfumes as $p)
                            <option value="{{ $p->id }}" data-brand="{{ $p->brand }}" data-img="{{ asset($p->image_url ?? '/images/hero-perfume.jpg') }}" data-notes="{{ $p->top_notes }}" data-conc="{{ $p->concentration }}">
                                {{ $p->brand }} — {{ $p->name }} ({{ $p->concentration }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Bottle A Preview Card -->
                    <div id="preview-card-a" class="mt-4 flex items-center gap-3 p-2.5 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                        <img id="preview-img-a" src="{{ asset('/images/hero-perfume.jpg') }}" alt="Preview A" class="w-12 h-14 object-cover rounded-md border border-white/10 flex-shrink-0">
                        <div class="min-w-0">
                            <h5 id="preview-name-a" class="font-serif text-sm text-white font-medium truncate">Pilih botol di atas</h5>
                            <p id="preview-notes-a" class="text-[11px] text-zinc-400 truncate mt-0.5">Notes aroma akan tampil di sini</p>
                        </div>
                    </div>
                </div>

                <!-- Bottle B Picker -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/[0.08]">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-semibold text-zinc-200 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            Pilih Botol #2 (Accent)
                        </label>
                        <span id="preview-badge-b" class="text-[10px] text-zinc-400">Pilih parfum</span>
                    </div>

                    <select id="select-perfume-b" name="perfume_b_id" required class="w-full bg-[#16171f] border border-zinc-700/80 rounded-xl px-4 py-3 text-xs text-zinc-200 focus:outline-none focus:border-sky-400/80 transition-colors [&>option]:bg-[#14151a] [&>option]:text-white">
                        <option value="">-- Pilih Parfum Kedua --</option>
                        @foreach($perfumes as $p)
                            <option value="{{ $p->id }}" data-brand="{{ $p->brand }}" data-img="{{ asset($p->image_url ?? '/images/hero-perfume.jpg') }}" data-notes="{{ $p->top_notes }}" data-conc="{{ $p->concentration }}">
                                {{ $p->brand }} — {{ $p->name }} ({{ $p->concentration }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Bottle B Preview Card -->
                    <div id="preview-card-b" class="mt-4 flex items-center gap-3 p-2.5 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                        <img id="preview-img-b" src="{{ asset('/images/hero-perfume.jpg') }}" alt="Preview B" class="w-12 h-14 object-cover rounded-md border border-white/10 flex-shrink-0">
                        <div class="min-w-0">
                            <h5 id="preview-name-b" class="font-serif text-sm text-white font-medium truncate">Pilih botol di atas</h5>
                            <p id="preview-notes-b" class="text-[11px] text-zinc-400 truncate mt-0.5">Notes aroma akan tampil di sini</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Submit Button -->
            <div class="text-center pt-2">
                <button type="submit" id="btn-analyze" class="inline-flex items-center gap-2 px-8 py-3 rounded-full text-xs font-semibold uppercase tracking-wider text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md">
                    <svg class="w-4 h-4 text-zinc-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Hitung Sinergi &amp; Formula Layering
                </button>
            </div>
        </form>

        <!-- Live Analysis Results Panel -->
        <div id="mixer-result" class="hidden mt-10 pt-8 border-t border-white/[0.1] relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Score Gauge (4 Cols) -->
                <div class="lg:col-span-4 p-6 rounded-2xl bg-black/50 border border-white/[0.08] text-center">
                    <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400 font-semibold block mb-2">Tingkat Harmoni</span>
                    <div class="relative w-32 h-32 mx-auto flex items-center justify-center my-3">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-zinc-800" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path id="gauge-circle" class="text-amber-400 transition-all duration-1000 ease-out" stroke-dasharray="90, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute flex flex-col items-center">
                            <span id="result-score" class="font-serif text-3xl font-light text-white">94%</span>
                            <span class="text-[9px] uppercase tracking-wider text-emerald-400 font-medium">Harmonis</span>
                        </div>
                    </div>
                    <p id="result-summary" class="text-xs text-zinc-400 font-light mt-2"></p>
                </div>

                <!-- Analysis Breakdown (8 Cols) -->
                <div class="lg:col-span-8 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-black/40 border border-amber-500/20">
                            <div class="flex items-center gap-2 text-xs font-semibold text-amber-300 mb-1">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                1. Botol Dasar (Semprot Pertama)
                            </div>
                            <h4 id="result-base-name" class="font-serif text-base text-white font-medium"></h4>
                            <p id="result-base-reason" class="text-xs text-zinc-400 mt-1"></p>
                        </div>
                        <div class="p-4 rounded-xl bg-black/40 border border-sky-500/20">
                            <div class="flex items-center gap-2 text-xs font-semibold text-sky-300 mb-1">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>
                                2. Botol Aksen (Semprot Kedua)
                            </div>
                            <h4 id="result-accent-name" class="font-serif text-base text-white font-medium"></h4>
                            <p id="result-accent-reason" class="text-xs text-zinc-400 mt-1"></p>
                        </div>
                    </div>

                    <!-- Spray Ratio & Technique -->
                    <div class="p-4 rounded-xl bg-black/40 border border-white/[0.06]">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-medium block mb-1">Formula &amp; Panduan Aplikasi Ahli</span>
                        <div id="result-spray-ratio" class="text-sm font-medium text-zinc-200 mb-1"></div>
                        <p id="result-technique" class="text-xs text-zinc-400 font-light leading-relaxed"></p>
                    </div>

                    <!-- Bridge Notes -->
                    <div class="p-4 rounded-xl bg-black/40 border border-white/[0.06]">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-medium block mb-1">Jembatan Aroma (Harmoni Notes)</span>
                        <p id="result-bridge" class="text-xs text-zinc-300 font-light leading-relaxed"></p>
                    </div>

                    <!-- Weather & Vibe Compatibility -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-black/40">
                            <span class="text-[9px] uppercase tracking-wider text-amber-300 font-semibold block mb-1">Cuaca Paling Cocok</span>
                            <p id="result-weather" class="text-xs text-zinc-200 font-medium"></p>
                        </div>
                        <div class="p-4 rounded-xl bg-black/40">
                            <span class="text-[9px] uppercase tracking-wider text-purple-300 font-semibold block mb-1">Karakter / Vibe</span>
                            <p id="result-vibe" class="text-xs text-zinc-200 font-medium"></p>
                        </div>
                    </div>
                    
                    <!-- Kategori Vibe Dropdown untuk Filter & Tombol Simpan -->
                    <div class="p-4 rounded-xl bg-black/50 space-y-3">
                        <span class="text-[10px] uppercase tracking-wider text-amber-300 font-semibold block">Simpan Hasil Eksperimen Ini</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" id="custom-combo-title" placeholder="Beri nama kombo, misal: Signature Date Night" class="bg-black/60 border border-zinc-700 rounded-xl px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-amber-400">
                            <select id="custom-combo-category" class="bg-black/60 border border-zinc-700 rounded-xl px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-amber-400 [&>option]:bg-[#14151a] [&>option]:text-white">
                                <option value="evening">Malam / Formal</option>
                                <option value="fresh">Fresh & Energetic</option>
                                <option value="date">Kencan Romantis</option>
                                <option value="office">Kantor / Kuliah</option>
                                <option value="casual">Kasual Harian</option>
                                <option value="exotic">Eksotis & Misterius</option>
                                <option value="gourmand">Gourmand / Manis</option>
                                <option value="clean">Old Money & Clean</option>
                                <option value="saved">Arsip Kustom</option>
                                <option value="all">Semua Kombo</option>
                            </select>
                        </div>
                        <button type="button" id="btn-save-combo" onclick="saveCurrentCombo()" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl text-xs font-semibold text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md">
                            Simpan ke Koleksi Kombo
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- BAGIAN KOLEKSI RESEP TERKURASI & DENGAN FILTER VIBE -->
    <div class="mb-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400 font-medium">Koleksi Terkurasi & Arsip</span>
                <h2 class="font-serif text-2xl sm:text-3xl text-white font-light mt-0.5">
                    Resep Kombo Terbaik dari Lemari Anda
                </h2>
                <p class="text-xs text-zinc-400 mt-1">Ditemukan {{ isset($combos) ? count($combos) : 0 }} kombinasi harmonis dari {{ $perfumes->count() }} flacon Anda</p>
            </div>

            <!-- Vibe Filter Pills -->
            <div class="flex flex-wrap gap-1.5" id="vibe-filter-tabs">
                @php
                    $vibeFilters = [
                        'evening' => 'Malam / Formal',
                        'fresh' => 'Fresh & Energetic',
                        'date' => 'Kencan Romantis',
                        'office' => 'Kantor / Kuliah',
                        'casual' => 'Kasual Harian',
                        'exotic'  => 'Eksotis & Misterius',
                        'gourmand' => 'Gourmand / Manis',
                        'clean' => 'Old Money / Clean',
                        'saved' => 'Arsip Kustom',
                        'all' => 'Semua Kombo',
                    ];
                @endphp
                @foreach($vibeFilters as $key => $label)
                    <button type="button" onclick="filterCombos('{{ $key }}', this)" class="vibe-btn text-xs px-3 py-1.5 rounded-full border transition-all {{ $key === 'all' ? 'bg-white/15 text-white border-white/30 shadow-sm' : 'border-zinc-800 text-zinc-400 hover:text-zinc-200 hover:border-zinc-700 bg-white/[0.02]' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Combos Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="combos-container">
            @if(isset($combos) && count($combos) > 0)
                @foreach($combos as $combo)
                    <div class="combo-card glass-panel p-6 sm:p-7 rounded-2xl border {{ isset($combo['is_saved']) && $combo['is_saved'] ? 'border-amber-500/40 bg-[#161412]/80' : 'border-white/[0.08]' }} hover:border-white/20 transition-all duration-300 flex flex-col justify-between" data-vibe="{{ $combo['vibe_category'] ?? 'all' }}" data-saved="{{ isset($combo['is_saved']) && $combo['is_saved'] ? 'true' : 'false' }}">
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ isset($combo['is_saved']) && $combo['is_saved'] ? 'bg-white/[0.06] text-zinc-300 border border-white/10' : 'bg-white/[0.06] text-zinc-300 border border-white/10' }} font-medium inline-block mb-1.5">
                                        {{ $combo['vibe'] }}
                                    </span>
                                    <h3 class="font-serif text-2xl text-white font-light tracking-wide">
                                        {{ $combo['title'] }}
                                    </h3>
                                    <p class="text-xs text-zinc-400 mt-1 leading-relaxed font-light">
                                        {{ $combo['tagline'] }}
                                    </p>
                                </div>
                                <div class="flex flex-col items-end flex-shrink-0">
                                    <div class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-300 text-xs font-semibold">
                                        {{ $combo['score'] }}% Match
                                    </div>
                                    <span class="text-[9px] text-zinc-400 mt-1 tracking-wider uppercase">Sinergi Harmoni</span>
                                </div>
                            </div>

                            <!-- Twin Bottles Showcase -->
                            <div class="grid grid-cols-11 items-center gap-2 p-3.5 rounded-xl bg-black/40 border border-white/[0.04] mb-5">
                                <div class="col-span-5 flex items-center gap-3">
                                    <img src="{{ asset($combo['base_perfume']->image_url ?? '/images/hero-perfume.jpg') }}" alt="Base" class="w-12 h-14 object-cover rounded-lg border border-white/10 flex-shrink-0">
                                    <div class="min-w-0">
                                        <span class="text-[9px] uppercase tracking-wider font-semibold text-amber-300/90 block">1. Base Anchor</span>
                                        <h4 class="font-serif text-sm text-white font-medium truncate mt-0.5">{{ $combo['base_perfume']->name ?? 'N/A' }}</h4>
                                        <span class="text-[11px] text-zinc-400 truncate block">{{ $combo['base_perfume']->brand ?? '' }}</span>
                                    </div>
                                </div>
                                <div class="col-span-1 flex justify-center">
                                    <div class="w-7 h-7 rounded-full bg-white/[0.06] border border-white/15 flex items-center justify-center text-zinc-300 text-xs font-semibold">+</div>
                                </div>
                                <div class="col-span-5 flex items-center gap-3">
                                    <img src="{{ asset($combo['accent_perfume']->image_url ?? '/images/hero-perfume.jpg') }}" alt="Accent" class="w-12 h-14 object-cover rounded-lg border border-white/10 flex-shrink-0">
                                    <div class="min-w-0">
                                        <span class="text-[9px] uppercase tracking-wider font-semibold text-sky-300/90 block">2. Top Accent</span>
                                        <h4 class="font-serif text-sm text-white font-medium truncate mt-0.5">{{ $combo['accent_perfume']->name ?? 'N/A' }}</h4>
                                        <span class="text-[11px] text-zinc-400 truncate block">{{ $combo['accent_perfume']->brand ?? '' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5 p-3 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                <span class="text-[11px] font-medium text-zinc-300 block mb-1">Rahasia Sinergi Olfaktif:</span>
                                <p class="text-xs text-zinc-400 font-light leading-relaxed">{{ $combo['why_it_works'] }}</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/[0.06] flex items-center justify-between gap-3">
                            <span class="text-[10px] text-zinc-400 tracking-wider">Musim: {{ $combo['season'] ?? 'All Season' }}</span>
                            
                            <div class="flex items-center gap-2">
                                @php
                                    // Mengambil ID secara aman dari berbagai kemungkinan format (array key / object property)
                                    $comboId = $combo['id'] ?? ($combo->id ?? null);
                                    $vibeText = $combo['vibe'] ?? '';
                                    $isSavedFlag = $combo['is_saved'] ?? false;
                                @endphp

                                {{-- Jika ini arsip kustom dan memiliki ID, tampilkan tombol Hapus --}}
                                @if(($isSavedFlag || $vibeText === 'Arsip Kustom') && !empty($comboId))
                                    <button type="button" onclick="deleteCombo('{{ $comboId }}')" class="px-3 py-1.5 rounded-full text-xs font-medium text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition-all">
                                        Hapus
                                    </button>
                                @endif
                                
                                <a href="{{ route('sotd', ['perfume_id' => $combo['base_perfume']->id ?? ($combo['base_perfume_id'] ?? 1)]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                                    Pakai SOTD
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-2 text-center py-12 glass-panel rounded-2xl border border-white/[0.08]">
                    <p class="text-zinc-400 text-sm">Belum ada kombo tersimpan atau resep terkurasi.</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let lastAnalyzedResult = null;

    // Tab Filter for Combos
    function filterCombos(vibe, btn) {
        document.querySelectorAll('.vibe-btn').forEach(b => {
            b.classList.remove('bg-white/15', 'text-white', 'border-white/30', 'shadow-sm');
            b.classList.add('border-zinc-800', 'text-zinc-400', 'bg-white/[0.02]');
        });
        btn.classList.add('bg-white/15', 'text-white', 'border-white/30', 'shadow-sm');
        btn.classList.remove('border-zinc-800', 'text-zinc-400', 'bg-white/[0.02]');

        const cards = document.querySelectorAll('.combo-card');
        cards.forEach(card => {
            const cardVibe = card.getAttribute('data-vibe');
            const isSaved = card.getAttribute('data-saved') === 'true';

            if (vibe === 'all') {
                card.style.display = 'flex';
            } else if (vibe === 'saved') {
                card.style.display = isSaved ? 'flex' : 'none';
            } else {
                card.style.display = (cardVibe === vibe) ? 'flex' : 'none';
            }
        });
    }

    // Function to Save Combo
    async function saveCurrentCombo() {
        if (!lastAnalyzedResult) {
            alert('Belum ada hasil analisis kombo yang dapat disimpan.');
            return;
        }

        const titleInput = document.getElementById('custom-combo-title').value.trim();
        const categoryInput = document.getElementById('custom-combo-category').value;
        const weatherEl = document.getElementById('result-weather');
        const weatherCalculated = weatherEl ? weatherEl.innerText : 'All Season';

        if (!titleInput) {
            alert('Silakan berikan nama untuk kombo layering ini terlebih dahulu.');
            return;
        }

        try {
            const response = await fetch("{{ route('layering.save') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: titleInput,
                    perfume_a_id: lastAnalyzedResult.base.id,
                    perfume_b_id: lastAnalyzedResult.accent.id,
                    compatibility_score: lastAnalyzedResult.compatibility_score,
                    spray_ratio: lastAnalyzedResult.spray_ratio,
                    application_technique: lastAnalyzedResult.application_technique,
                    notes_bridge: lastAnalyzedResult.notes_bridge,
                    season: weatherCalculated,
                    vibe_category: categoryInput
                })
            });

            const data = await response.json();
            if (data.success) {
                alert(data.message);
                location.reload(); 
            } else {
                alert('Gagal menyimpan kombo.');
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
        }
    }

    // Mixer Form AJAX Submit & Live Preview
    const selectA = document.getElementById('select-perfume-a');
    const selectB = document.getElementById('select-perfume-b');
    const mixerForm = document.getElementById('mixer-form');
    const mixerResult = document.getElementById('mixer-result');
    const btnAnalyze = document.getElementById('btn-analyze');

    if (selectA) {
        selectA.addEventListener('change', (e) => {
            const opt = e.target.options[e.target.selectedIndex];
            if (opt && opt.value) {
                document.getElementById('preview-name-a').innerText = opt.text;
                document.getElementById('preview-notes-a').innerText = opt.getAttribute('data-notes') || 'Top Notes';
                const img = opt.getAttribute('data-img');
                if (img) document.getElementById('preview-img-a').src = img;
            }
        });
    }

    if (selectB) {
        selectB.addEventListener('change', (e) => {
            const opt = e.target.options[e.target.selectedIndex];
            if (opt && opt.value) {
                document.getElementById('preview-name-b').innerText = opt.text;
                document.getElementById('preview-notes-b').innerText = opt.getAttribute('data-notes') || 'Top Notes';
                const img = opt.getAttribute('data-img');
                if (img) document.getElementById('preview-img-b').src = img;
            }
        });
    }

    if (mixerForm) {
        mixerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const perfumeAId = selectA.value;
            const perfumeBId = selectB.value;

            if (!perfumeAId || !perfumeBId || perfumeAId === perfumeBId) {
                alert('Silakan pilih dua botol parfum yang berbeda.');
                return;
            }

            btnAnalyze.disabled = true;

            try {
                const response = await fetch("{{ route('layering.analyze') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        perfume_a_id: perfumeAId,
                        perfume_b_id: perfumeBId
                    })
                });

                const data = await response.json();

                if (data.success && data.analysis) {
                    const res = data.analysis;
                    lastAnalyzedResult = res;

                    // Mengisi elemen hasil analisis dengan aman
                    const scoreEl = document.getElementById('result-score');
                    if (scoreEl) scoreEl.innerText = `${res.compatibility_score}%`;

                    const summaryEl = document.getElementById('result-summary');
                    if (summaryEl) summaryEl.innerText = res.synergy_summary;

                    const baseNameEl = document.getElementById('result-base-name');
                    if (baseNameEl) baseNameEl.innerText = res.base?.name || '';

                    const baseReasonEl = document.getElementById('result-base-reason');
                    if (baseReasonEl) baseReasonEl.innerText = res.base?.reason || '';

                    const accentNameEl = document.getElementById('result-accent-name');
                    if (accentNameEl) accentNameEl.innerText = res.accent?.name || '';

                    const accentReasonEl = document.getElementById('result-accent-reason');
                    if (accentReasonEl) accentReasonEl.innerText = res.accent?.reason || '';

                    const ratioEl = document.getElementById('result-spray-ratio');
                    if (ratioEl) ratioEl.innerText = res.spray_ratio || '';

                    const techEl = document.getElementById('result-technique');
                    if (techEl) techEl.innerText = res.application_technique || '';

                    const bridgeEl = document.getElementById('result-bridge');
                    if (bridgeEl) bridgeEl.innerText = res.notes_bridge || '';

                    const weatherEl = document.getElementById('result-weather');
                    if (weatherEl) weatherEl.innerText = res.suitable_weather || 'All Season';

                    const vibeEl = document.getElementById('result-vibe');
                    if (vibeEl) vibeEl.innerText = res.suitable_vibe || 'Custom Mix';

                    const sotdLink = document.getElementById('result-sotd-link');
                    if (sotdLink && res.base?.id) {
                        sotdLink.href = `/sotd?perfume_id=${res.base.id}`;
                    }

                    mixerResult.classList.remove('hidden');
                    mixerResult.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat menghubungi server.');
            } finally {
                btnAnalyze.disabled = false;
            }
        });
    }

    // Force Dark-mode Background Styling for Options
    document.addEventListener('DOMContentLoaded', () => {
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            select.style.backgroundColor = '#16171f';
            select.style.color = '#ffffff';
            
            Array.from(select.options).forEach(option => {
                option.style.backgroundColor = '#14151a';
                option.style.color = '#ffffff';
            });

            select.addEventListener('focus', () => {
                Array.from(select.options).forEach(option => {
                    option.style.backgroundColor = '#14151a';
                    option.style.color = '#ffffff';
                });
            });
        });
    });

    // Function to Delete Saved Combo
    async function deleteCombo(comboId) {
        if (!comboId) {
            alert('ID Kombo tidak valid atau kosong.');
            return;
        }

        if (!confirm('Apakah Anda yakin ingin menghapus kombo tersimpan ini?')) {
            return;
        }

        try {
            const response = await fetch(`/layering/delete/${comboId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || 'Gagal menghapus kombo.');
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan jaringan saat menghapus kombo.');
        }
    }
</script>
@endpush