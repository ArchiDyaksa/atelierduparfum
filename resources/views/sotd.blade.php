@extends('layouts.app')

@section('title', 'Jurnal SOTD & Asisten Rekomendasi | Atelier Du Parfum')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 pb-6 border-b border-white/[0.08]">
        <div>
            <div class="flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.25em] text-zinc-400 mb-1.5">
                Jurnal Harian &amp; Kurator Cerdas
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-light text-white tracking-tight">
                Scent of the <span class="italic font-light text-zinc-400">Day (SOTD)</span>
            </h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-xl font-light leading-relaxed">
                Temukan rekomendasi aroma harian yang presisi berdasarkan suhu cuaca, rencana aktivitas, dan vibes yang Anda inginkan, lalu catat rotasi pemakaian Anda.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('layering') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium text-zinc-300 border border-white/10 bg-white/[0.03] hover:bg-white/[0.08] hover:text-white transition-all">
                <svg class="w-3.5 h-3.5 text-amber-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2v20M2 12h20"/></svg>
                Kombo Layering
            </a>
            <a href="#form-sotd" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
                <svg class="w-3.5 h-3.5 text-zinc-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Catat SOTD Manual
            </a>
        </div>
    </div>

    <!-- SOTD Smart AI Concierge (Rekomendasi Cerdas: Suhu, Aktivitas & Vibes) -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-white/[0.12] bg-[#121319] relative overflow-hidden mb-12 shadow-2xl">
        
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-amber-500/[0.05] rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-sky-500/[0.05] rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-5 border-b border-white/[0.06]">
            <div>
                <span class="text-[10px] uppercase tracking-[0.25em] text-amber-300/90 font-medium block mb-1">Algoritma Kurasi Olfaktif</span>
                <h2 class="font-serif text-2xl sm:text-3xl text-white font-light">
                    Asisten Rekomendasi SOTD Hari Ini
                </h2>
                <p class="text-xs text-zinc-400 mt-1">Pilih kondisi Anda untuk mendapatkan botol terbaik dari rak koleksi secara real-time</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <span id="concierge-status-dot" class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Sistem Terkalibrasi: <strong id="clock-wib">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }} WIB</strong></span>
            </div>
        </div>

        <!-- 3 Filter Criteria Selectors -->
        <div class="relative z-10 space-y-5 mb-8">
            
            <!-- 1. Suhu & Cuaca -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-2">
                    1. Suhu &amp; Cuaca Hari Ini:
                </label>
                <div class="flex flex-wrap gap-2" id="temp-pills">
                    @php
                        $temps = [
                            'hot' => ['label' => 'Panas Terik (>30°C)', 'sub' => 'Siang Tropis'],
                            'warm' => ['label' => 'Cerah Hangat (26-29°C)', 'sub' => 'AC Standar / Sore'],
                            'cool' => ['label' => 'Sejuk / Hujan (22-25°C)', 'sub' => 'AC Dingin / Mendung'],
                            'cold' => ['label' => 'Dingin / Malam (<22°C)', 'sub' => 'Malam Berangin'],
                        ];
                    @endphp
                    @foreach($temps as $k => $d)
                        <button type="button" onclick="selectCrit('temp', '{{ $k }}', this)" class="crit-btn crit-temp text-xs px-3.5 py-2 rounded-xl border transition-all text-left {{ $k === ($temperature ?? 'warm') ? 'bg-amber-400/15 border-amber-400/40 text-amber-200 shadow-sm' : 'border-zinc-800 text-zinc-400 hover:border-zinc-700 bg-black/40' }}">
                            <div>
                                <span class="font-medium block leading-tight">{{ $d['label'] }}</span>
                                <span class="text-[10px] opacity-75 font-light block mt-0.5">{{ $d['sub'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 2. Aktivitas -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-2">
                    2. Rencana Aktivitas:
                </label>
                <div class="flex flex-wrap gap-2" id="activity-pills">
                    @php
                        $acts = [
                            'office' => ['label' => 'Office / School', 'sub' => 'Polite & Neat'],
                            'date' => ['label' => 'Date / Romantic', 'sub' => 'Sensual & Intimate'],
                            'casual' => ['label' => 'Hangout / Cafe', 'sub' => 'Effortless Chic'],
                            'party' => ['label' => 'Party', 'sub' => 'Loud & Compliments'],
                            'sport' => ['label' => 'Gym / Sport', 'sub' => 'High Endurance'],
                            'relax' => ['label' => 'Me-Time at Home', 'sub' => 'Calm & Zen'],
                        ];
                    @endphp
                    @foreach($acts as $k => $d)
                        <button type="button" onclick="selectCrit('activity', '{{ $k }}', this)" class="crit-btn crit-act text-xs px-3.5 py-2 rounded-xl border transition-all text-left {{ $k === ($activity ?? 'office') ? 'bg-sky-400/15 border-sky-400/40 text-sky-200 shadow-sm' : 'border-zinc-800 text-zinc-400 hover:border-zinc-700 bg-black/40' }}">
                            <div>
                                <span class="font-medium block leading-tight">{{ $d['label'] }}</span>
                                <span class="text-[10px] opacity-75 font-light block mt-0.5">{{ $d['sub'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 3. Vibes yang Diinginkan -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-2">
                    3. Vibes / Karakter yang Ingin Dipancarkan:
                </label>
                <div class="flex flex-wrap gap-2" id="vibe-pills">
                    @php
                        $vibes = [
                            'clean' => ['label' => 'Clean & Fresh', 'sub' => 'White Tea, Iris, Clean'],
                            'alpha' => ['label' => 'Charismatic & Confident', 'sub' => 'Leather, Saffron, Oud'],
                            'sweet' => ['label' => 'Sweet & Playful', 'sub' => 'Vanilla, Gourmand, Caramel'],
                            'dark' => ['label' => 'Misterius & Dark', 'sub' => 'Smoky, Plum, Booze'],
                            'fresh' => ['label' => 'Fresh & Energetic', 'sub' => 'Zesty Citrus, Ocean'],
                            'cozy' => ['label' => 'Warm & Calming', 'sub' => 'Cashmere, Sandalwood'],
                        ];
                    @endphp
                    @foreach($vibes as $k => $d)
                        <button type="button" onclick="selectCrit('vibe', '{{ $k }}', this)" class="crit-btn crit-vibe text-xs px-3.5 py-2 rounded-xl border transition-all text-left {{ $k === ($vibe ?? 'clean') ? 'bg-purple-400/15 border-purple-400/40 text-purple-200 shadow-sm' : 'border-zinc-800 text-zinc-400 hover:border-zinc-700 bg-black/40' }}">
                            <div>
                                <span class="font-medium block leading-tight">{{ $d['label'] }}</span>
                                <span class="text-[10px] opacity-75 font-light block mt-0.5">{{ $d['sub'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Result Box: Top SOTD Recommendation Card -->
        <div id="recommendation-display" class="relative z-10 pt-6 border-t border-white/[0.08]">
            @php
                $topPerfume = $initialRecommendation['top_pick'] ?? null;
            @endphp

            @if($topPerfume)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    
                    <!-- Top Match Spotlight (7 Cols) -->
                    <div class="lg:col-span-7 p-6 rounded-2xl bg-black/50 border border-white/[0.08] flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <span class="text-[10px] uppercase tracking-wider px-3 py-1 rounded-full bg-amber-400/10 text-amber-300 border border-amber-400/25 font-semibold flex items-center gap-1.5">
                                    Rekomendasi SOTD Teratas
                                </span>
                                <div class="px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-semibold">
                                    <span id="display-score">{{ $initialRecommendation['score'] }}% Match</span>
                                </div>
                            </div>

                            <!-- Perfume Identity -->
                            <div class="flex items-start gap-4 mb-4">
                                <img id="display-img" src="{{ $topPerfume->image_url ?? '/images/hero-perfume.jpg' }}" alt="{{ $topPerfume->name }}" class="w-20 h-24 sm:w-24 sm:h-28 object-cover rounded-xl border border-white/10 shadow-lg flex-shrink-0">
                                <div>
                                    <span id="display-brand" class="text-xs text-zinc-400 uppercase tracking-wider block">{{ $topPerfume->brand }}</span>
                                    <h3 id="display-name" class="font-serif text-2xl sm:text-3xl text-white font-light tracking-wide mt-0.5">
                                        {{ $topPerfume->name }}
                                    </h3>
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        <span id="display-conc" class="text-[10px] px-2 py-0.5 rounded bg-white/[0.06] text-zinc-300 border border-white/10 font-medium">
                                            {{ $topPerfume->concentration }}
                                        </span>
                                        <span id="display-category" class="text-[10px] px-2.5 py-0.5 rounded-full bg-teal-500/10 text-teal-300 border border-teal-500/20 font-medium tracking-wide">
                                            {{ $topPerfume->category }}
                                        </span>
                                        <span id="display-season" class="text-[10px] px-2.5 py-0.5 rounded-full bg-amber-500/10 text-amber-300 border border-amber-500/20 font-medium tracking-wide">
                                            🌤️ {{ $topPerfume->season ?? 'All Season' }}
                                        </span>
                                        <span id="display-remaining" class="text-[10px] px-2 py-0.5 rounded bg-white/[0.04] text-zinc-400">
                                            Sisa: {{ $topPerfume->remaining_ml }}ml / {{ $topPerfume->size_ml }}ml
                                        </span>
                                    </div>
                                    <p id="display-notes" class="text-xs text-zinc-400 mt-2 font-light">
                                        Notes: {{ $topPerfume->top_notes }}
                                    </p>
                                </div>
                            </div>

                            <!-- Narrative Reason -->
                            <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.05] mb-4">
                                <span class="text-[10px] uppercase tracking-wider text-amber-300/80 font-semibold block mb-1">
                                    Kenapa Botol Ini Sempurna Hari Ini?
                                </span>
                                <p id="display-reason" class="text-xs text-zinc-300 font-light leading-relaxed">
                                    {{ $initialRecommendation['reason'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Spray Formula & Spots Display -->
                        <div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4 text-xs">
                                <div class="p-2.5 rounded-lg bg-black/40 border border-white/[0.04]">
                                    <span class="text-[9px] uppercase tracking-wider text-zinc-400 block mb-0.5">Dosis Semprotan</span>
                                    <span id="display-sprays" class="font-semibold text-amber-300">{{ $initialRecommendation['ideal_sprays'] ?? 8 }} Semprotan</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-black/40 border border-white/[0.04]">
                                    <span class="text-[9px] uppercase tracking-wider text-zinc-400 block mb-0.5">Ketahanan &amp; Proyeksi</span>
                                    <span id="display-performance" class="font-medium text-zinc-200 block truncate">
                                        {{ $topPerfume->longevity ?? 'Moderate' }} &bull; {{ $topPerfume->sillage ?? 'Moderate' }}
                                    </span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-black/40 border border-white/[0.04]">
                                    <span class="text-[9px] uppercase tracking-wider text-zinc-400 block mb-0.5">Titik Semprot Disarankan</span>
                                    <span id="display-spots" class="font-medium text-zinc-200 block">{{ $initialRecommendation['spray_spots'] ?? 'Leher, Pergelangan' }}</span>
                                </div>
                            </div>

                            <button type="button" id="btn-apply-sotd" onclick="applyToSotdForm({{ $topPerfume->id }}, {{ $initialRecommendation['ideal_sprays'] ?? 8 }}, '{{ addslashes($initialRecommendation['spray_spots'] ?? '') }}')" class="w-full py-3 rounded-xl text-xs font-semibold uppercase tracking-wider text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-zinc-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                                Terapkan Rekomendasi Ini ke Form Jurnal SOTD
                            </button>
                        </div>
                    </div>

                    <!-- Right Column: Runner-ups & Layering Partner (5 Cols) -->
                    <div class="lg:col-span-5 space-y-4">
                        
                        <!-- Layering Partner Suggestion -->
                        <div id="display-layering-box" class="p-4 rounded-2xl bg-black/40 border border-amber-500/20" style="{{ empty($initialRecommendation['layering_partner']) ? 'display: none;' : '' }}">
                            @if(!empty($initialRecommendation['layering_partner']))
                                @php $partner = $initialRecommendation['layering_partner']; @endphp
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] uppercase tracking-wider text-amber-300 font-semibold flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                        Ingin Kombo Layering Hari Ini?
                                    </span>
                                    <span class="text-[10px] text-zinc-400">{{ $partner['score'] ?? 85 }}% Match</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <img id="partner-img" src="{{ $partner['perfume']->image_url ?? '/images/hero-perfume.jpg' }}" alt="" class="w-10 h-12 object-cover rounded-lg border border-white/10 flex-shrink-0">
                                    <div class="min-w-0">
                                        <span id="partner-role" class="text-[9px] text-zinc-400 block">{{ $partner['role'] ?? 'Base Layer' }}</span>
                                        <h5 id="partner-name" class="font-serif text-sm text-white font-medium truncate">{{ $partner['perfume']->name ?? '' }}</h5>
                                        <span id="partner-spray" class="text-[10px] text-zinc-400 block">{{ $partner['spray_ratio'] ?? '2 Spray' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Runner-up Flacons -->
                        <div class="p-4 rounded-2xl bg-black/40 border border-white/[0.06]">
                            <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-semibold block mb-3">
                                Alternatif Pilihan Lainnya (Runner-Up)
                            </span>
                            <div id="runner-ups-list" class="space-y-2.5">
                                @forelse($initialRecommendation['runner_ups'] ?? [] as $ru)
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04] hover:border-white/10 transition-all">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <img src="{{ $ru['perfume']->image_url ?? '/images/hero-perfume.jpg' }}" alt="" class="w-8 h-10 object-cover rounded border border-white/10 flex-shrink-0">
                                            <div class="min-w-0">
                                                <h5 class="text-xs text-white font-medium truncate">{{ $ru['perfume']->name }}</h5>
                                                <span class="text-[10px] text-zinc-400 block truncate">{{ $ru['perfume']->brand }} &bull; {{ $ru['score'] }}% Match &bull; {{ $ru['perfume']->season ?? 'All Season' }}</span>
                                            </div>
                                        </div>
                                        <button type="button" onclick="applyToSotdForm({{ $ru['perfume']->id }}, 8, 'Leher Kiri/Kanan, Belakang Telinga, Dada, Kerah')" class="text-[10px] px-2.5 py-1 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-zinc-200 border border-white/10 transition-colors flex-shrink-0">
                                            Pilih Ini
                                        </button>
                                    </div>
                                @empty
                                    <p class="text-xs text-zinc-400">Tidak ada alternatif tambahan.</p>
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>
            @endif

        </div>

    </div>

    <!-- Main SOTD Section: Form (Left) & History/Rotations (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" id="form-sotd">
        
        <!-- Left: Form Catat SOTD (7 Cols) -->
        <div class="lg:col-span-7 glass-panel p-6 sm:p-7 rounded-2xl border border-white/[0.08]">
            <div class="mb-6 pb-3 border-b border-white/[0.06]">
                <h2 class="font-serif text-2xl text-white font-light">Catat SOTD Hari Ini</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Pilih botol dari rak dan simpan catatan semprotan harian</p>
            </div>

            <form method="POST" action="{{ route('sotd.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label id="label-primary-perfume" class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Pilih Parfum *</label>
                    <select id="select-perfume" name="perfume_id" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                        <option value="">-- Pilih Parfum dari Koleksi --</option>
                        @foreach($perfumes as $p)
                            <option value="{{ $p->id }}" {{ (old('perfume_id', request('perfume_id')) == $p->id) ? 'selected' : '' }}>
                                {{ $p->name }} &bull; {{ $p->brand }} ({{ $p->concentration }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Tanggal Pakai *</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Jumlah Semprotan *</label>
                        <div class="flex items-center bg-[#101115] border border-zinc-800 rounded-lg px-2 py-1">
                            <button type="button" onclick="adjustSprays(-1)" class="w-7 h-7 rounded bg-white/[0.04] hover:bg-white/[0.08] text-zinc-300 flex items-center justify-center font-medium">-</button>
                            <input type="number" id="input-sprays" name="sprays" value="8" min="1" max="25" class="w-full bg-transparent text-center text-xs font-medium text-white focus:outline-none">
                            <button type="button" onclick="adjustSprays(1)" class="w-7 h-7 rounded bg-white/[0.04] hover:bg-white/[0.08] text-zinc-300 flex items-center justify-center font-medium">+</button>
                        </div>
                    </div>
                </div>

                 <!-- Pilihan Layering (2 Parfum) -->
                <div class="p-3.5 rounded-xl bg-black/30 border border-white/[0.06]">
                    <label for="toggle-sotd-layering" class="flex items-center justify-between cursor-pointer gap-3">
                        <div>
                            <span class="text-xs font-medium text-amber-300 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                Catat sebagai Layering (2 Parfum)
                            </span>
                            <span class="text-[11px] text-zinc-400 block mt-0.5">
                                Aktifkan jika hari ini Anda menggabungkan 2 parfum sekaligus.
                            </span>
                        </div>
                        <input type="checkbox" id="toggle-sotd-layering" name="is_layering" value="1"
                               {{ old('is_layering', request('is_layering')) ? 'checked' : '' }}
                               onchange="toggleSotdLayering(this.checked)"
                               class="rounded border-zinc-700 bg-zinc-900 text-amber-400 focus:ring-0 w-4 h-4 cursor-pointer">
                    </label>

                    <div id="sotd-layering-fields" class="{{ old('is_layering', request('is_layering')) ? '' : 'hidden' }} mt-3.5 pt-3.5 border-t border-white/[0.06] space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">
                                Pilih Parfum Kedua (Layer / Accent) *
                            </label>
                            <select id="select-secondary-perfume" name="secondary_perfume_id" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-amber-400">
                                <option value="">-- Pilih Parfum Kedua dari Koleksi --</option>
                                @foreach($perfumes as $p)
                                    <option value="{{ $p->id }}" {{ (old('secondary_perfume_id', request('secondary_perfume_id')) == $p->id) ? 'selected' : '' }}>
                                        {{ $p->name }} &bull; {{ $p->brand }} ({{ $p->concentration }})
                                    </option>
                                @endforeach
                            </select>
                            @error('secondary_perfume_id')
                                <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">
                                Semprotan Parfum Kedua *
                            </label>
                            <div class="flex items-center bg-[#101115] border border-zinc-800 rounded-lg px-2 py-1 max-w-xs">
                                <button type="button" onclick="adjustSecondarySprays(-1)" class="w-7 h-7 rounded bg-white/[0.04] hover:bg-white/[0.08] text-zinc-300 flex items-center justify-center font-medium">-</button>
                                <input type="number" id="input-secondary-sprays" name="secondary_sprays" value="{{ old('secondary_sprays', 4) }}" min="1" max="25" class="w-full bg-transparent text-center text-xs font-medium text-white focus:outline-none">
                                <button type="button" onclick="adjustSecondarySprays(1)" class="w-7 h-7 rounded bg-white/[0.04] hover:bg-white/[0.08] text-zinc-300 flex items-center justify-center font-medium">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Spots -->
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Titik Semprot</label>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $spots = ['Leher Kiri/Kanan', 'Belakang Leher (Tengkuk)', 'Pergelangan Tangan', 'Dada', 'Kerah Pakaian', 'Belakang Telinga'];
                        @endphp
                        @foreach($spots as $spot)
                            <button type="button" onclick="toggleSpot(this, '{{ $spot }}')" class="spot-btn text-xs px-3 py-1.5 rounded-lg border border-zinc-800 text-zinc-400 hover:border-zinc-600 transition-colors">
                                {{ $spot }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" id="spray-spots-input" name="spray_spots" value="Leher Kiri/Kanan, Belakang Telinga, Dada, Pergelangan Tangan">
                </div>

                <!-- Weather & Occasion -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Kondisi Cuaca</label>
                        <select id="select-weather" name="weather" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                            <option value="Panas Terik (30-35°C)">Panas Terik Siang Hari</option>
                            <option value="Hujan Sejuk (22-25°C)">Hujan / AC Ruangan Dingin</option>
                            <option value="Malam Berangin (20-24°C)">Malam Sejuk</option>
                            <option value="Cerah Hangat (26-28°C)" selected>Cerah Hangat</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Acara / Momen</label>
                        <select id="select-occasion" name="occasion" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                            <option value="Kantor & Rapat Bisnis" selected>Kantor &amp; Pekerjaan</option>
                            <option value="Kencan Malam Romantis">Date</option>
                            <option value="Santai Hangout & Kafe">Santai / Kasual</option>
                            <option value="Pesta Formal & Gala">Acara Formal</option>
                            <option value="Gym & Olahraga">Olahraga</option>
                        </select>
                    </div>
                </div>

                <!-- Mood & Compliments -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Mood / Vibe</label>
                        <input type="text" id="input-mood" name="mood" value="{{ request('mood', '') }}" placeholder="Contoh: Percaya Diri, Tenang" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Pujian Diterima</label>
                        <input type="number" name="compliments_count" value="0" min="0" max="50" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1.5">Catatan Performa / Kombo</label>
                    <textarea id="input-notes" name="notes" rows="2" placeholder="Bagaimana performanya di kulit Anda hari ini?" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">{{ request('notes', '') }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
                        Simpan Jurnal SOTD
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Recent SOTD History & Most Worn (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Most Worn Perfumes -->
            <div class="glass-panel p-5 rounded-2xl border border-white/[0.08]">
                <div class="flex items-center justify-between mb-3.5">
                    <h3 class="font-serif text-lg text-white font-light">Paling Sering Digunakan</h3>
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider">Rotasi</span>
                </div>
                <div class="space-y-2">
                    @forelse($mostWorn as $item)
                        <div class="flex items-center justify-between p-2.5 rounded-lg bg-black/40 border border-white/[0.04]">
                            <span class="text-xs text-zinc-200 font-medium">{{ $item->perfume_name }}</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full bg-white/[0.06] text-zinc-300 border border-white/10 font-medium">
                                {{ $item->count }}x Dipakai
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-400">Belum ada rotasi pemakaian.</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent History Timeline -->
            <div class="glass-panel p-5 rounded-2xl border border-white/[0.08]">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-white/[0.06]">
                    <h3 class="font-serif text-lg text-white font-light">Riwayat Pemakaian</h3>
                </div>

                <div class="space-y-3.5 max-h-[460px] overflow-y-auto pr-1">
                    @forelse($logs as $log)
                        <div class="p-3.5 rounded-lg bg-black/40 border border-white/[0.04]">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium">
                                            {{ \Carbon\Carbon::parse($log->date)->isoFormat('dddd, D MMMM Y') }}
                                        </span>
                                        @if($log->is_layering && $log->secondary_perfume_name)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-semibold uppercase tracking-wider bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                                Layering
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="font-serif text-base text-white font-medium mt-0.5">
                                        @if($log->is_layering && $log->secondary_perfume_name)
                                            {{ $log->perfume_name }} <span class="text-amber-300">+</span> {{ $log->secondary_perfume_name }}
                                        @else
                                            {{ $log->perfume_name }}
                                        @endif
                                    </h4>
                                    @if($log->is_layering && $log->secondary_brand)
                                        <span class="text-[11px] text-zinc-400">{{ $log->brand }} &times; {{ $log->secondary_brand }}</span>
                                    @elseif($log->brand)
                                        <span class="text-[11px] text-zinc-400">{{ $log->brand }}</span>
                                    @endif
                                </div>
                                <span class="text-[11px] px-2 py-0.5 rounded-full bg-white/[0.06] text-zinc-300 border border-white/10 flex-shrink-0">
                                    @if($log->is_layering && $log->secondary_sprays)
                                        {{ $log->sprays + $log->secondary_sprays }} Sprays ({{ $log->sprays }}+{{ $log->secondary_sprays }})
                                    @else
                                        {{ $log->sprays }} Sprays
                                    @endif
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-1.5 text-[10px] text-zinc-400 mt-2.5 pt-2 border-t border-white/[0.04]">
                                @if($log->weather)
                                    <span class="bg-white/[0.04] px-1.5 py-0.5 rounded">{{ $log->weather }}</span>
                                @endif
                                @if($log->occasion)
                                    <span class="bg-white/[0.04] px-1.5 py-0.5 rounded">{{ $log->occasion }}</span>
                                @endif
                                @if($log->compliments_count > 0)
                                    <span class="bg-white/[0.08] text-zinc-200 px-1.5 py-0.5 rounded">
                                        {{ $log->compliments_count }} Pujian
                                    </span>
                                @endif
                            </div>

                            @if($log->notes)
                                <p class="text-xs text-zinc-400 italic mt-2 bg-white/[0.02] p-2 rounded">
                                    &ldquo;{{ $log->notes }}&rdquo;
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-zinc-400 text-center py-6">Belum ada riwayat SOTD yang dicatat.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function adjustSprays(delta) {
        const input = document.getElementById('input-sprays');
        let current = parseInt(input.value) || 8;
        current = Math.max(1, Math.min(25, current + delta));
        input.value = current;
    }

    function adjustSecondarySprays(delta) {
        const input = document.getElementById('input-secondary-sprays');
        let current = parseInt(input.value) || 4;
        current = Math.max(1, Math.min(25, current + delta));
        input.value = current;
    }

    function toggleSotdLayering(isChecked) {
        const fields = document.getElementById('sotd-layering-fields');
        const secondarySelect = document.getElementById('select-secondary-perfume');
        const primaryLabel = document.getElementById('label-primary-perfume');

        if (isChecked) {
            if (fields) fields.classList.remove('hidden');
            if (secondarySelect) secondarySelect.required = true;
            if (primaryLabel) primaryLabel.textContent = 'Pilih Parfum Pertama (Base) *';
        } else {
            if (fields) fields.classList.add('hidden');
            if (secondarySelect) {
                secondarySelect.required = false;
                secondarySelect.value = '';
            }
            if (primaryLabel) primaryLabel.textContent = 'Pilih Parfum *';
        }
    }

    const layeringCheckbox = document.getElementById('toggle-sotd-layering');
    if (layeringCheckbox && layeringCheckbox.checked) {
        toggleSotdLayering(true);
    }

    const selectedSpots = new Set(['Leher Kiri/Kanan', 'Belakang Telinga', 'Dada', 'Pergelangan Tangan']);
    function toggleSpot(btn, spot) {
        if (selectedSpots.has(spot)) {
            selectedSpots.delete(spot);
            btn.classList.remove('bg-white/[0.12]', 'text-white', 'border-white/30');
            btn.classList.add('border-zinc-800', 'text-zinc-400');
        } else {
            selectedSpots.add(spot);
            btn.classList.add('bg-white/[0.12]', 'text-white', 'border-white/30');
            btn.classList.remove('border-zinc-800', 'text-zinc-400');
        }
        document.getElementById('spray-spots-input').value = Array.from(selectedSpots).join(', ');
    }

    document.querySelectorAll('.spot-btn').forEach(btn => {
        const text = btn.innerText.trim();
        if (selectedSpots.has(text)) {
            btn.classList.add('bg-white/[0.12]', 'text-white', 'border-white/30');
            btn.classList.remove('border-zinc-800', 'text-zinc-400');
        }
    });

    // Smart Concierge state
    let currentTemp = '{{ $temperature ?? "warm" }}';
    let currentAct = '{{ $activity ?? "office" }}';
    let currentVibe = '{{ $vibe ?? "clean" }}';

    function selectCrit(type, val, btn) {
        if (type === 'temp') {
            currentTemp = val;
            document.querySelectorAll('.crit-temp').forEach(b => {
                b.classList.remove('bg-amber-400/15', 'border-amber-400/40', 'text-amber-200', 'shadow-sm');
                b.classList.add('border-zinc-800', 'text-zinc-400', 'bg-black/40');
            });
            btn.classList.add('bg-amber-400/15', 'border-amber-400/40', 'text-amber-200', 'shadow-sm');
            btn.classList.remove('border-zinc-800', 'text-zinc-400', 'bg-black/40');
        } else if (type === 'activity') {
            currentAct = val;
            document.querySelectorAll('.crit-act').forEach(b => {
                b.classList.remove('bg-sky-400/15', 'border-sky-400/40', 'text-sky-200', 'shadow-sm');
                b.classList.add('border-zinc-800', 'text-zinc-400', 'bg-black/40');
            });
            btn.classList.add('bg-sky-400/15', 'border-sky-400/40', 'text-sky-200', 'shadow-sm');
            btn.classList.remove('border-zinc-800', 'text-zinc-400', 'bg-black/40');
        } else if (type === 'vibe') {
            currentVibe = val;
            document.querySelectorAll('.crit-vibe').forEach(b => {
                b.classList.remove('bg-purple-400/15', 'border-purple-400/40', 'text-purple-200', 'shadow-sm');
                b.classList.add('border-zinc-800', 'text-zinc-400', 'bg-black/40');
            });
            btn.classList.add('bg-purple-400/15', 'border-purple-400/40', 'text-purple-200', 'shadow-sm');
            btn.classList.remove('border-zinc-800', 'text-zinc-400', 'bg-black/40');
        }

        refreshRecommendation();
    }

    function formatCategoryClean(cat) {
        if (!cat) return '';
        if (Array.isArray(cat)) return cat.join(' • ');
        if (typeof cat === 'string') {
            try {
                const parsed = JSON.parse(cat);
                if (Array.isArray(parsed)) return parsed.join(' • ');
            } catch (e) {}
            return cat.replace(/[\[\]"']/g, '').split(/[,•]/).map(s => s.trim()).filter(Boolean).join(' • ');
        }
        return String(cat);
    }

    async function refreshRecommendation() {
        const dotEl = document.getElementById('concierge-status-dot');
        if (dotEl) {
            dotEl.className = 'w-2 h-2 rounded-full bg-amber-400 animate-spin';
        }

        try {
            const response = await fetch("{{ route('sotd.recommend') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    temperature: currentTemp,
                    activity: currentAct,
                    vibe: currentVibe
                })
            });

            const data = await response.json();
            if (data.success && data.recommendation) {
                const rec = data.recommendation;
                const top = rec.top_pick;

                if (top) {
                    document.getElementById('display-score').innerText = `${rec.score}% Match`;
                    document.getElementById('display-img').src = top.image_url || '/images/hero-perfume.jpg';
                    document.getElementById('display-brand').innerText = top.brand;
                    document.getElementById('display-name').innerText = top.name;
                    document.getElementById('display-conc').innerText = top.concentration;
                    document.getElementById('display-category').innerText = formatCategoryClean(top.category);
                    const seasonEl = document.getElementById('display-season');
                    if (seasonEl) {
                        seasonEl.innerText = `🌤️ ${top.season || 'All Season'}`;
                    }
                    document.getElementById('display-remaining').innerText = `Sisa: ${top.remaining_ml}ml / ${top.size_ml}ml`;
                    document.getElementById('display-notes').innerText = `Notes: ${top.top_notes || 'Segar'}`;
                    document.getElementById('display-reason').innerText = rec.reason;
                    document.getElementById('display-sprays').innerText = `${rec.ideal_sprays} Semprotan`;
                    document.getElementById('display-spots').innerText = rec.spray_spots || 'Leher, Pergelangan';
                    
                    const perfEl = document.getElementById('display-performance');
                    if (perfEl) {
                        perfEl.innerText = `${top.longevity || 'Moderate'} • ${top.sillage || 'Moderate'}`;
                    }

                    const btnApply = document.getElementById('btn-apply-sotd');
                    if (btnApply) {
                        btnApply.onclick = () => applyToSotdForm(top.id, rec.ideal_sprays, rec.spray_spots);
                    }

                    // Update Layering Partner if available
                    const layerBox = document.getElementById('display-layering-box');
                    if (rec.layering_partner && rec.layering_partner.perfume) {
                        const lp = rec.layering_partner;
                        if (layerBox) {
                            layerBox.style.display = 'block';
                            document.getElementById('partner-img').src = lp.perfume.image_url || '/images/hero-perfume.jpg';
                            document.getElementById('partner-role').innerText = lp.role || 'Base Layer';
                            document.getElementById('partner-name').innerText = lp.perfume.name;
                            document.getElementById('partner-spray').innerText = lp.spray_ratio || '2 Spray';
                        }
                    } else if (layerBox) {
                        layerBox.style.display = 'none';
                    }

                    // Update runner-ups
                    const runnerList = document.getElementById('runner-ups-list');
                    if (runnerList && rec.runner_ups) {
                        let html = '';
                        rec.runner_ups.forEach(ru => {
                            const p = ru.perfume;
                            html += `
                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04] hover:border-white/10 transition-all">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img src="${p.image_url || '/images/hero-perfume.jpg'}" alt="" class="w-8 h-10 object-cover rounded border border-white/10 flex-shrink-0">
                                        <div class="min-w-0">
                                            <h5 class="text-xs text-white font-medium truncate">${p.name}</h5>
                                            <span class="text-[10px] text-zinc-400 block truncate">${p.brand} &bull; ${ru.score}% Match &bull; ${p.season || 'All Season'}</span>
                                        </div>
                                    </div>
                                    <button type="button" onclick="applyToSotdForm(${p.id}, 8, 'Leher Kiri/Kanan, Belakang Telinga, Dada, Kerah')" class="text-[10px] px-2.5 py-1 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-zinc-200 border border-white/10 transition-colors flex-shrink-0">
                                        Pilih Ini
                                    </button>
                                </div>
                            `;
                        });
                        runnerList.innerHTML = html;
                    }
                }
            }
        } catch (err) {
            console.error(err);
        } finally {
            if (dotEl) {
                dotEl.className = 'w-2 h-2 rounded-full bg-emerald-400 animate-pulse';
            }
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Deteksi jam secara presisi berdasarkan zona waktu Asia/Jakarta (WIB / UTC+7)
        const options = { timeZone: 'Asia/Jakarta', hour: 'numeric', hour12: false };
        const formatter = new Intl.DateTimeFormat([], options);
        const hour = parseInt(formatter.format(new Date()), 10);

        // Tentukan vibe & temp otomatis berdasarkan jam WIB
        if (hour >= 5 && hour < 11) {
            currentVibe = 'clean';
            currentTemp = 'warm';
        } else if (hour >= 11 && hour < 16) {
            currentVibe = 'fresh';
            currentTemp = 'hot';
        } else if (hour >= 16 && hour < 19) {
            currentVibe = 'cozy';
            currentTemp = 'warm';
        } else {
            currentVibe = 'dark';
            currentTemp = 'cool';
        }

        refreshRecommendation();
    }); 

    // Function to apply recommendation directly into the form
    function applyToSotdForm(perfumeId, sprays, spots) {
        const select = document.getElementById('select-perfume');
        if (select) {
            select.value = perfumeId;
        }

        const inputSprays = document.getElementById('input-sprays');
        if (inputSprays) {
            inputSprays.value = sprays;
        }

        // Map weather
        const selectWeather = document.getElementById('select-weather');
        if (selectWeather) {
            if (currentTemp === 'hot') selectWeather.value = 'Panas Terik (30-35°C)';
            else if (currentTemp === 'cool') selectWeather.value = 'Hujan Sejuk (22-25°C)';
            else if (currentTemp === 'cold') selectWeather.value = 'Malam Berangin (20-24°C)';
            else selectWeather.value = 'Cerah Hangat (26-28°C)';
        }

        // Map occasion
        const selectOccasion = document.getElementById('select-occasion');
        if (selectOccasion) {
            if (currentAct === 'office') selectOccasion.value = 'Kantor & Rapat Bisnis';
            else if (currentAct === 'date') selectOccasion.value = 'Kencan Malam Romantis';
            else if (currentAct === 'casual') selectOccasion.value = 'Santai Hangout & Kafe';
            else if (currentAct === 'party') selectOccasion.value = 'Pesta Formal & Gala';
            else if (currentAct === 'sport') selectOccasion.value = 'Gym & Olahraga';
        }

        // Map mood
        const inputMood = document.getElementById('input-mood');
        if (inputMood && !inputMood.value) {
            const moodMap = {
                'alpha': 'Karismatik & Percaya Diri',
                'sweet': 'Playful & Ceria',
                'clean': 'Tenang, Bersih & Profesional',
                'dark': 'Misterius & Sensual',
                'fresh': 'Segar & Penuh Energi',
                'cozy': 'Hangat & Rileks'
            };
            inputMood.value = moodMap[currentVibe] || 'Percaya Diri';
        }

        // Smooth scroll to form
        const formEl = document.getElementById('form-sotd');
        if (formEl) {
            formEl.scrollIntoView({ behavior: 'smooth' });
            formEl.classList.add('ring-2', 'ring-white/20');
            setTimeout(() => formEl.classList.remove('ring-2', 'ring-white/20'), 1500);
        }
    }
</script>
@endpush