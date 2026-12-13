@extends('layouts.app')

@section('title', $perfume->name . ' by ' . $perfume->brand . ' | Atelier Du Parfum')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between text-xs text-zinc-400 mb-6 pb-3 border-b border-white/[0.06]">
        <div class="flex items-center gap-2">
            <a href="{{ route('wardrobe') }}" class="hover:text-white transition-colors">&larr; Koleksi Wardrobe</a>
            <span>/</span>
            <span class="text-zinc-200">{{ $perfume->brand }}</span>
            <span>/</span>
            <span class="text-white font-medium">{{ $perfume->name }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-white/[0.06] text-zinc-300 text-[11px] border border-white/10">
                {{ $perfume->concentration }}
            </span>
            <span class="text-[11px] text-zinc-400">Sisa: <strong class="text-zinc-200">{{ $perfume->remaining_ml }}/{{ $perfume->size_ml }} mL</strong></span>

            <button type="button" onclick="openEditPerfumeModal(CURRENT_PERFUME)" class="ml-2 px-3 py-1 rounded-full text-xs font-medium text-white bg-white/[0.08] hover:bg-white/15 border border-white/15 transition-all flex items-center gap-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span>Edit Detail</span>
            </button>
        </div>
    </div>

    <!-- 1. Header Title (Fragrantica Style) -->
    <div class="mb-6">
        <h1 class="font-serif text-3xl sm:text-5xl font-light text-white tracking-tight">
            {{ $perfume->name }} <span class="italic text-zinc-400 font-light">{{ $perfume->brand }}</span>
        </h1>
        <p class="text-xs sm:text-sm text-teal-400 font-medium mt-1">
            for women and men <span class="text-zinc-600">&bull;</span> <span class="text-zinc-400 font-normal">{{ $perfume->category }} &bull; Rilis {{ $perfume->year_released ?? '2024' }}</span>
        </p>
    </div>

    <!-- 2. Top Showcase: Big Bottle Left + Main Accords Right -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start mb-10">
        
        <!-- Left: Bottle Presentation (6 Cols) -->
        <div class="md:col-span-6 flex flex-col items-center">
            @php $isEmpty = $perfume->remaining_ml <= 0; @endphp
            <div class="relative w-full max-w-sm h-96 sm:h-[440px] rounded-2xl overflow-hidden bg-gradient-to-b from-[#181920] to-[#0c0d10] border border-white/[0.08] p-6 flex items-center justify-center shadow-2xl group">
                <img src="{{ asset($perfume->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $perfume->name }}" class="max-h-full max-w-full object-contain filter drop-shadow-[0_15px_30px_rgba(0,0,0,0.85)] {{ $isEmpty ? 'blur-[1.5px] opacity-65 grayscale-[60%]' : '' }}">

                @if($isEmpty)
                    <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none">
                        <span class="px-6 py-2 rounded-full bg-black/80 border border-rose-500/50 text-rose-300 text-sm font-semibold uppercase tracking-[0.28em] shadow-xl backdrop-blur-md">
                            HABIS
                        </span>
                    </div>
                @endif
                
                @if($perfume->is_favorite)
                    <div class="absolute top-4 left-4 px-2.5 py-1 rounded-full text-[10px] font-medium bg-white/15 text-white backdrop-blur-md border border-white/20">
                        ★ Favorit
                    </div>
                @endif
            </div>

            <!-- Quick Action: Log SOTD Button -->
            <div class="w-full max-w-sm mt-4 flex items-center gap-3">
                <a href="{{ route('sotd') }}?perfume_id={{ $perfume->id }}" class="flex-1 py-2.5 px-4 rounded-xl text-center text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md">
                    Jadikan SOTD Hari Ini
                </a>
            </div>
        </div>

        <!-- Right: Brand Emblem + Fragrantica Main Accords (6 Cols) -->
        <div class="md:col-span-6 flex flex-col items-center md:items-start">
            
            <!-- Brand Badge Box -->
            <div class="w-full max-w-sm p-4 rounded-xl bg-[#14151a] border border-white/[0.08] text-center mb-6">
                <span class="text-[10px] text-zinc-400 tracking-[0.25em] uppercase font-semibold block">Brand House</span>
                <h3 class="font-serif text-2xl font-light text-white mt-0.5 tracking-wider uppercase">{{ $perfume->brand }}</h3>
                <span class="text-[11px] text-zinc-400">{{ $perfume->concentration }}</span>
            </div>

            <!-- Main Accords Horizontal Stacked Bar Chart (Fragrantica Core Style) -->
            <div class="w-full max-w-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs uppercase tracking-widest text-zinc-400 font-medium">Main Accords</span>
                    <span class="text-[10px] text-zinc-400">Relative dominance</span>
                </div>

                <div class="space-y-1.5">
                    @foreach($accords as $accord)
                        <div class="flex items-center text-xs">
                            <div class="h-7 rounded flex items-center justify-center font-medium text-xs px-3 shadow-sm transition-all duration-300 hover:brightness-110"
                                 style="width: {{ $accord['width'] }}%; background-color: {{ $accord['color'] }}; color: {{ $accord['textColor'] }};">
                                <span class="tracking-wide">{{ $accord['name'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

    <!-- 3. Seasons (1 Baris Lurus 6 Kolom) -->
    <div class="glass-panel p-5 sm:p-6 rounded-2xl border border-white/[0.08] mb-10 bg-[#121318]">
        <div class="flex flex-col items-center justify-center text-center">
            
            <div class="text-[11px] text-zinc-400 uppercase tracking-wider font-medium mb-4">
                Kondisi Cuaca &amp; Waktu Penggunaan
            </div>

            <!-- w-full max-w-none agar melebar penuh dan grid-cols-6 agar dipaksa 1 baris ke samping -->
            <div class="w-full max-w-none grid grid-cols-6 gap-2.5 text-center">
                
                <!-- Panas Terik -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">🔥</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Panas Terik</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-red-400 h-1" style="width: {{ $seasonality['panas_terik'] ?? 50 }}%; background-color: #ef4444;"></div>
                    </div>
                </div>

                <!-- Cerah -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">☀️</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Cerah</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-amber-400 h-1" style="width: {{ $seasonality['cerah'] ?? 50 }}%; background-color: #fbbf24;"></div>
                    </div>
                </div>

                <!-- Dingin -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">❄️</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Dingin</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-sky-400 h-1" style="width: {{ $seasonality['dingin'] ?? 50 }}%; background-color: #38bdf8;"></div>
                    </div>
                </div>

                <!-- Hujan -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">🌧️</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Hujan</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-blue-500 h-1" style="width: {{ $seasonality['hujan'] ?? 50 }}%; background-color: #3b82f6;"></div>
                    </div>
                </div>

                <!-- Siang (Day) -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">🌤️</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Siang (Day)</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-yellow-400 h-1" style="width: {{ $seasonality['day'] ?? 50 }}%; background-color: #facc15;"></div>
                    </div>
                </div>

                <!-- Malam (Night) -->
                <div class="flex flex-col items-center p-2.5 sm:p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                    <span class="text-lg sm:text-xl">🌙</span>
                    <span class="text-[9px] sm:text-[10px] text-zinc-200 font-medium mt-1 truncate w-full">Malam (Night)</span>
                    <div class="w-full bg-zinc-800 rounded-full h-1 mt-2 overflow-hidden">
                        <div class="bg-indigo-400 h-1" style="width: {{ $seasonality['night'] ?? 50 }}%; background-color: #818cf8;"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- 4. Editorial Description & Perfumer -->
    @php
        $rawPerfumer = $perfume->perfumer ? trim($perfume->perfumer) : '';
        $perfumerList = $rawPerfumer !== '' ? array_values(array_filter(array_map('trim', explode(',', $rawPerfumer)))) : [];
    @endphp
    <div class="glass-panel p-6 sm:p-8 rounded-2xl border border-white/[0.08] mb-10 bg-[#14151a]">
        <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed font-light mb-6">
            <strong>{{ $perfume->name }}</strong> by <strong>{{ $perfume->brand }}</strong> is a {{ $perfume->category }} fragrance for women and men. {{ $perfume->name }} was launched in {{ $perfume->year_released ?? '2023' }}.
            @if(count($perfumerList) > 1)
                The noses behind this fragrance are <strong>{{ implode(', ', array_slice($perfumerList, 0, -1)) }}</strong> and <strong>{{ end($perfumerList) }}</strong>.
            @elseif(count($perfumerList) === 1)
                The nose behind this fragrance is <strong>{{ $perfumerList[0] }}</strong>.
            @else
                The nose behind this fragrance is <strong>{{ $perfume->brand . ' Master Perfumer' }}</strong>.
            @endif
            @if($perfume->top_notes) Top notes are {{ $perfume->top_notes }}; @endif
            @if($perfume->heart_notes) middle notes are {{ $perfume->heart_notes }}; @endif
            @if($perfume->base_notes) base notes are {{ $perfume->base_notes }}. @endif
        </p>

        @if($perfume->description)
            <p class="text-xs text-zinc-400 italic mb-6 bg-black/30 p-3 rounded-lg border border-white/[0.04]">
                &ldquo;{{ $perfume->description }}&rdquo;
            </p>
        @endif

        <!-- Perfumer Badge / Horizontal Cards -->
        <div class="pt-4 border-t border-white/[0.06]">
            @if(count($perfumerList) > 1)
                <span class="text-[10px] text-zinc-400 uppercase tracking-widest block font-medium mb-3">
                    Perfumer
                </span>
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    @foreach($perfumerList as $perfumerName)
                        <div class="flex items-center gap-3 py-2 px-3.5 rounded-xl bg-white/[0.03] border border-white/[0.06] hover:bg-white/[0.06] transition-colors">
                            <div class="w-9 h-9 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-xs font-serif text-white flex-shrink-0 shadow-sm">
                                {{ strtoupper(substr($perfumerName, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-xs text-zinc-200 font-medium block whitespace-nowrap">{{ $perfumerName }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif(count($perfumerList) === 1)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-sm font-serif text-white flex-shrink-0">
                        {{ strtoupper(substr($perfumerList[0], 0, 1)) }}
                    </div>
                    <div>
                        <span class="text-[10px] text-zinc-400 uppercase tracking-widest block font-medium">Perfumer / Nose</span>
                        <span class="text-xs text-zinc-200 font-medium">{{ $perfumerList[0] }}</span>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-sm font-serif text-white flex-shrink-0">
                        {{ strtoupper(substr($perfume->brand, 0, 1)) }}
                    </div>
                    <div>
                        <span class="text-[10px] text-zinc-400 uppercase tracking-widest block font-medium">Perfumer / Nose</span>
                        <span class="text-xs text-zinc-200 font-medium">{{ $perfume->brand }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- 5. FRAGRANCE COMPOSITION / PERFUME PYRAMID (Exact Fragrantica Layout) -->
    <div class="glass-panel p-6 sm:p-8 rounded-2xl border border-white/[0.08] mb-12 bg-[#121318]">
        
        <div class="flex items-center justify-between pb-4 mb-8 border-b border-white/[0.06]">
            <div>
                <div class="text-[10px] text-zinc-400 uppercase tracking-[0.2em] font-semibold">Fragrance Composition</div>
                <h3 class="font-serif text-2xl text-white font-light mt-0.5">PERFUME PYRAMID</h3>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleVotes()" id="btn-toggle-votes" class="text-[11px] px-2.5 py-1 rounded bg-white/[0.05] hover:bg-white/[0.1] text-zinc-300 border border-white/[0.08] transition-colors flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Show votes</span>
                </button>
                <button type="button" onclick="toggleLabels()" id="btn-toggle-labels" class="text-[11px] px-2.5 py-1 rounded bg-white/[0.05] hover:bg-white/[0.1] text-zinc-300 border border-white/[0.08] transition-colors flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>
                    <span id="label-toggle-text">Hide labels</span>
                </button>
            </div>
        </div>

        @php
            $topNotes = array_filter(array_map('trim', explode(',', $perfume->top_notes ?? '')));
            $heartNotes = array_filter(array_map('trim', explode(',', $perfume->heart_notes ?? '')));
            $baseNotes = array_filter(array_map('trim', explode(',', $perfume->base_notes ?? '')));
        @endphp

        <div class="space-y-8">
            
            <!-- Top Notes -->
            <div class="text-center">
                <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">Top Notes</div>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                    @forelse($topNotes as $note)
                        <div class="flex flex-col items-center group cursor-pointer">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/60 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                    ★
                                </span>
                            </div>
                            <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[80px] truncate text-center">
                                {{ $note }}
                            </span>
                        </div>
                    @empty
                        <span class="text-xs text-zinc-500 italic">Top notes tidak terinci</span>
                    @endforelse
                </div>
            </div>

            <!-- Heart / Middle Notes -->
            <div class="text-center pt-6 border-t border-white/[0.04]">
                <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">Middle Notes</div>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                    @forelse($heartNotes as $note)
                        <div class="flex flex-col items-center group cursor-pointer">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/60 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                    ★
                                </span>
                            </div>
                            <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[80px] truncate text-center">
                                {{ $note }}
                            </span>
                        </div>
                    @empty
                        <span class="text-xs text-zinc-500 italic">Middle notes tidak terinci</span>
                    @endforelse
                </div>
            </div>

            <!-- Base Notes -->
            <div class="text-center pt-6 border-t border-white/[0.04]">
                <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">Base Notes</div>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                    @forelse($baseNotes as $note)
                        <div class="flex flex-col items-center group cursor-pointer">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/60 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                    ★
                                </span>
                            </div>
                            <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[80px] truncate text-center">
                                {{ $note }}
                            </span>
                        </div>
                    @empty
                        <span class="text-xs text-zinc-500 italic">Base notes tidak terinci</span>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- Performa, Panduan Semprotan & CATATAN PUJIAN DITERIMA -->
    <div class="space-y-6 md:space-y-0 md:grid md:grid-cols-12 gap-6 mb-10">
        
        <!-- Karakter Performa (8 Cols) -->
        <div class="md:col-span-8 glass-panel p-5 sm:p-6 rounded-2xl border border-white/[0.08] bg-[#121318]">
            <h3 class="text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-4 flex items-center gap-2">
                Karakter Performa &amp; Dosis Semprotan
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                <!-- Ketahanan / Longevity -->
                <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.05] flex flex-col justify-center">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider block mb-1">Longevity</span>
                    <span class="text-sm font-medium text-white">{{ $perfume->longevity ?? 'Moderate (5-7 Jam)' }}</span>
                </div>

                <!-- Jejak Aroma / Sillage -->
                <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.05] flex flex-col justify-center">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider block mb-1">Sillage</span>
                    <span class="text-sm font-medium text-white">{{ $perfume->sillage ?? 'Moderate' }}</span>
                </div>

                <!-- Rekomendasi Spray Ideal -->
                <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.05] flex flex-col justify-center">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider block mb-1">Semprotan Disarankan</span>
                    <span class="text-sm font-medium text-white">{{ $recommendedSprays }} Sprays</span>
                </div>
            </div>
        </div>

        <!-- PUJIAN DITERIMA TRACKER (4 Cols) -->
        @php
            $complimentLogs = \App\Models\SotdLog::where(function($q) use ($perfume) {
                $q->where('perfume_id', $perfume->id)
                  ->orWhere('perfume_name', 'like', "%{$perfume->name}%");
            })->where('compliments_count', '>', 0)->latest('date')->get();

            $totalCompliments = $complimentLogs->sum('compliments_count');
            $latestCompliment = $complimentLogs->first();
        @endphp

        <div class="md:col-span-4 glass-panel p-5 rounded-2xl border border-amber-500/20 bg-[#14151a] flex flex-col justify-between mt-6 md:mt-0">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-4 flex items-center gap-2">
                        Pujian yang Didapatkan
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-400/10 text-amber-200 border border-amber-400/25 font-bold flex-shrink-0">
                        {{ $totalCompliments }} Pujian
                    </span>
                </div>

                @if($latestCompliment)
                    <div class="mt-3 p-3 rounded-xl bg-black/40 border border-white/[0.04]">
                        <span class="text-[9px] uppercase tracking-wider text-zinc-400 block mb-1">
                            Catatan Pujian Terakhir ({{ \Carbon\Carbon::parse($latestCompliment->date)->isoFormat('D MMM Y') }}):
                        </span>
                        <p class="text-xs text-zinc-200 italic leading-relaxed">
                            &ldquo;{{ $latestCompliment->notes ?: 'Mendapatkan ' . $latestCompliment->compliments_count . ' pujian saat dipakai di acara ' . ($latestCompliment->occasion ?: 'harian') }}&rdquo;
                        </p>
                    </div>
                @else
                    <p class="text-xs text-zinc-400 font-light mt-3 leading-relaxed">
                        Belum ada catatan pujian khusus untuk botol ini di jurnal SOTD. Catat setiap kali seseorang memuji aroma Anda!
                    </p>
                @endif
            </div>
        </div>

    </div>

    <!-- 6. Related Perfumes from Wardrobe -->
    @if($related->isNotEmpty())
        <div class="border-t border-white/[0.08] pt-8">
            <h4 class="font-serif text-xl text-white font-light mb-4">Koleksi Terkait di Wardrobe Anda</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($related as $rel)
                    @php $relEmpty = $rel->remaining_ml <= 0; @endphp
                    <a href="{{ route('wardrobe.show', $rel) }}" class="glass-panel p-3.5 rounded-xl border border-white/[0.08] hover:border-white/20 transition-all group flex flex-col items-center text-center">
                        <div class="relative w-20 h-20 rounded-lg overflow-hidden bg-black/50 mb-2 p-1 flex items-center justify-center">
                            <img src="{{ asset($rel->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $rel->name }}" class="max-h-full max-w-full object-contain {{ $relEmpty ? 'blur-[1px] opacity-65 grayscale-[60%]' : '' }}">
                            @if($relEmpty)
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="px-1.5 py-0.5 rounded bg-black/80 border border-rose-500/50 text-rose-300 text-[8px] font-semibold uppercase tracking-widest">
                                        HABIS
                                    </span>
                                </div>
                            @endif
                        </div>
                        <span class="text-[10px] text-zinc-400 uppercase tracking-wider">{{ $rel->brand }}</span>
                        <h5 class="font-serif text-sm text-white font-medium truncate w-full mt-0.5">{{ $rel->name }}</h5>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Hidden Delete Form -->
    <form id="form-delete-perfume" method="POST" action="{{ route('wardrobe.destroy', $perfume) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Modal: Edit Perfume Details -->
    <div id="modal-edit-perfume" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm hidden overflow-y-auto">
    <div class="glass-panel w-full max-w-2xl rounded-2xl border border-white/15 p-6 sm:p-8 max-h-[92vh] overflow-y-auto shadow-2xl bg-[#14151a]">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-white/[0.08]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-500/15 border border-teal-500/30 flex items-center justify-center text-teal-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div>
                    <h2 class="font-serif text-2xl text-white font-light">Edit Detail Parfum</h2>
                    <p class="text-xs text-zinc-400">Perbarui catatan botol, volume sisa, piramida notes, dan penilaian</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-edit-perfume').classList.add('hidden')" class="text-zinc-400 hover:text-white text-2xl">&times;</button>
        </div>

        <form id="form-edit-perfume" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Nama Parfum *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Rumah Parfum (Brand) *</label>
                    <input type="text" id="edit_brand" name="brand" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Konsentrasi *</label>
                    <select id="edit_concentration" name="concentration" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="Extrait de Parfum">Extrait de Parfum</option>
                        <option value="Eau de Parfum">Eau de Parfum</option>
                        <option value="Eau de Toilette">Eau de Toilette</option>
                        <option value="Parfum Cologne">Parfum Cologne</option>
                        <option value="Elixir">Elixir</option>
                    </select>
                </div>
                <!-- Multi-Category Selection Chips -->
                <div class="col-span-full">
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-2">
                        Kategori Rak (Pilih Satu atau Lebih) *
                    </label>
                    
                    @php
                        $availableCategories = [
                            'Signature Scent',
                            'Niche Royalty',
                            'Daily Driver',
                            'Summer Freshies',
                            'Warm Gourmands',
                            'Evening & Date Night',
                            'Special Occasion'
                        ];
                    @endphp

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 p-3.5 rounded-xl bg-[#101115] border border-zinc-800">
                        @foreach($availableCategories as $catOption)
                            <label class="relative flex items-center p-2 rounded-lg border border-white/[0.05] bg-white/[0.02] hover:bg-white/[0.06] hover:border-teal-500/30 cursor-pointer transition-all group">
                                <input type="checkbox" 
                                    name="category[]" 
                                    value="{{ $catOption }}" 
                                    class="edit-category-checkbox rounded border-zinc-700 bg-zinc-900 text-teal-500 focus:ring-0 focus:ring-offset-0 w-3.5 h-3.5 mr-2">
                                <span class="text-xs text-zinc-300 group-hover:text-white transition-colors">
                                    {{ $catOption }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Musim *</label>
                    <select id="edit_season" name="season" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="All Season">Sepanjang Musim (All Season)</option>
                        <option value="Panas terik / Cerah">Panas terik / Cerah</option>
                        <option value="Dingin / Hujan">Dingin / Hujan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ukuran (mL) *</label>
                    <input type="number" id="edit_size_ml" name="size_ml" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sisa (mL) *</label>
                    <input type="number" id="edit_remaining_ml" name="remaining_ml" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Rating (1-5) *</label>
                    <input type="number" step="0.01" min="1" max="5" id="edit_rating" name="rating" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Harga Beli (Rp)</label>
                    <input type="number" id="edit_price_paid" name="price_paid" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <!-- Notes Pyramid Editing -->
            <div class="p-4 rounded-xl bg-black/40 border border-white/[0.06] space-y-3">
                <div class="text-xs font-medium text-teal-400 uppercase tracking-wider flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 22 22 22"/></svg>
                    Piramida Notes Wewangian (Fragrance Composition)
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Top Notes (Pisahkan dengan koma)</label>
                    <input type="text" id="edit_top_notes" name="top_notes" placeholder="Contoh: Cardamom, Mandarin, Bergamot" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Heart / Middle Notes</label>
                    <input type="text" id="edit_heart_notes" name="heart_notes" placeholder="Contoh: Coffee, Dates, Honey, Hazelnut, Cinnamon" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Base Notes</label>
                    <input type="text" id="edit_base_notes" name="base_notes" placeholder="Contoh: Caramel, Vanilla, Amber, Sandalwood" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div class="pt-2 border-t border-white/[0.06]">
                    <label class="block text-[11px] text-zinc-400 mb-1">
                        Main Accords (Urutan dari paling dominan - Contoh: <span class="text-teal-400 font-mono">sweet, vanilla, fruity, amber</span>)
                    </label>
                    <input type="text" id="edit_main_accords" name="main_accords" placeholder="Contoh: citrus, aromatic, marine, woody, fresh spicy" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                    <p class="text-[10px] text-zinc-500 mt-1">Kosongkan jika ingin sistem menghitung main accords otomatis dari notes & kategori.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ketahanan (Longevity) *</label>
                    <select id="edit_longevity" name="longevity" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="Eternal (12h+)">Eternal (12 jam+)</option>
                        <option value="Long Lasting (8-10h)">Long Lasting (8-10 jam)</option>
                        <option value="Moderate (5-7h)">Moderate (5-7 jam)</option>
                        <option value="Intimate (3-4h)">Intimate (3-4 jam)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sillage / Proyeksi *</label>
                    <select id="edit_sillage" name="sillage" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="Intense">Intense (Kuat / Mengisi ruangan)</option>
                        <option value="Heavy">Heavy (Radius 2+ meter)</option>
                        <option value="Strong">Strong (Radius 1-2 meter)</option>
                        <option value="Moderate">Moderate (Radius setengah meter)</option>
                        <option value="Intimate">Intimate (Skin scent)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Perfumer (Nose)</label>
                    <input type="text" id="edit_perfumer" name="perfumer" placeholder="Contoh: Quentin Bisch, Christophe Raynaud (pisahkan koma jika > 1)" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Tahun Rilis</label>
                    <input type="number" id="edit_year_released" name="year_released" placeholder="2024" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Batch Code</label>
                    <input type="text" id="edit_batch_code" name="batch_code" placeholder="FAX-ND-01" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <!-- Image Upload & Preview for Edit -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.06] space-y-2.5">
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider">Foto Flacon Parfum</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-20 rounded-xl bg-[#101115] border border-white/10 p-1.5 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <img id="edit_image_preview" src="/images/hero-perfume.jpg" alt="Preview" class="max-h-full max-w-full object-contain filter drop-shadow-md">
                    </div>
                    <div class="flex-grow space-y-2">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="document.getElementById('edit_image_file').click()" class="cursor-pointer relative z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <span>Ganti / Upload Foto Baru</span>
                            </button>
                            <span id="edit_image_filename" class="text-[11px] text-zinc-400 truncate max-w-[200px]">Foto saat ini tersimpan</span>
                        </div>
                        <input type="file" id="edit_image_file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp,image/gif" class="sr-only">
                        <input type="text" id="edit_image_url" name="image_url" placeholder="Atau ketik URL/Path gambar (Opsional)" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Catatan / Deskripsi Editorial</label>
                <textarea id="edit_description" name="description" rows="2" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500"></textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_favorite" id="edit_is_favorite" value="1" class="rounded border-zinc-700 bg-zinc-900 text-teal-500 focus:ring-0">
                <label for="edit_is_favorite" class="text-xs text-zinc-300 font-medium cursor-pointer">Tandai sebagai Koleksi Favorit</label>
            </div>

            <!-- Footer: Delete + Cancel + Save -->
            <div class="flex items-center justify-between pt-4 border-t border-white/[0.08]">
                <button type="button" onclick="confirmDeletePerfume()" class="px-3.5 py-2 rounded-lg text-xs font-medium text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-rose-500/20 transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    Hapus Botol
                </button>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="document.getElementById('modal-edit-perfume').classList.add('hidden')" class="px-4 py-2 rounded-lg text-xs text-zinc-400 hover:text-white">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
    let showVotesState = false;
    let hideLabelsState = false;

    function toggleVotes() {
        showVotesState = !showVotesState;
        const badges = document.querySelectorAll('.vote-badge');
        badges.forEach(b => {
            if (showVotesState) {
                b.classList.remove('hidden');
            } else {
                b.classList.add('hidden');
            }
        });
        const btn = document.getElementById('btn-toggle-votes');
        if (showVotesState) {
            btn.classList.add('bg-teal-900/40', 'border-teal-500');
        } else {
            btn.classList.remove('bg-teal-900/40', 'border-teal-500');
        }
    }

    function toggleLabels() {
        hideLabelsState = !hideLabelsState;
        const labels = document.querySelectorAll('.note-label');
        labels.forEach(l => {
            if (hideLabelsState) {
                l.classList.add('hidden');
            } else {
                l.classList.remove('hidden');
            }
        });
        document.getElementById('label-toggle-text').innerText = hideLabelsState ? 'Show labels' : 'Hide labels';
    }

    function confirmDeletePerfume() {
        if (confirm('Apakah Anda yakin ingin menghapus flacon ini dari koleksi wardrobe Anda? Tindakan ini tidak dapat dibatalkan.')) {
            document.getElementById('form-delete-perfume').submit();
        }
    }

    const CURRENT_PERFUME = @json($perfume);

    function setSelectValue(elementId, value) {
        const el = document.getElementById(elementId);
        if (!el || value === undefined || value === null || value === '') return;
        const cleanVal = String(value).trim().toLowerCase();
        
        for (let i = 0; i < el.options.length; i++) {
            if (el.options[i].value.trim().toLowerCase() === cleanVal) {
                el.selectedIndex = i;
                return;
            }
        }
        
        for (let i = 0; i < el.options.length; i++) {
            const optVal = el.options[i].value.trim().toLowerCase();
            if (optVal && cleanVal && (optVal.includes(cleanVal) || cleanVal.includes(optVal))) {
                el.selectedIndex = i;
                return;
            }
        }

        const newOpt = new Option(value, value, true, true);
        el.add(newOpt);
    }

    function openEditPerfumeModal(perfume) {
        const form = document.getElementById('form-edit-perfume');
        form.action = `{{ url('wardrobe') }}/${perfume.id}`;

        document.getElementById('edit_name').value = perfume.name || '';
        document.getElementById('edit_brand').value = perfume.brand || '';
        setSelectValue('edit_concentration', perfume.concentration || 'Eau de Parfum');
        
        setSelectValue('edit_season', perfume.season || 'All Season');

        document.getElementById('edit_size_ml').value = (perfume.size_ml !== null && perfume.size_ml !== undefined) ? perfume.size_ml : '';
        document.getElementById('edit_remaining_ml').value = (perfume.remaining_ml !== null && perfume.remaining_ml !== undefined) ? perfume.remaining_ml : '';
        document.getElementById('edit_rating').value = (perfume.rating !== null && perfume.rating !== undefined) ? perfume.rating : '';
        document.getElementById('edit_price_paid').value = (perfume.price_paid !== null && perfume.price_paid !== undefined) ? perfume.price_paid : '';
        
        document.getElementById('edit_top_notes').value = perfume.top_notes || '';
        document.getElementById('edit_heart_notes').value = perfume.heart_notes || '';
        document.getElementById('edit_base_notes').value = perfume.base_notes || '';

        setSelectValue('edit_longevity', perfume.longevity || 'Long Lasting (8-10h)');
        setSelectValue('edit_sillage', perfume.sillage || 'Moderate');
        document.getElementById('edit_perfumer').value = perfume.perfumer || '';
        document.getElementById('edit_year_released').value = (perfume.year_released !== null && perfume.year_released !== undefined) ? perfume.year_released : '';
        document.getElementById('edit_batch_code').value = perfume.batch_code || '';
        document.getElementById('edit_description').value = perfume.description || '';
        document.getElementById('edit_main_accords').value = perfume.main_accords || '';
        document.getElementById('edit_image_url').value = perfume.image_url || '';

        const fileInput = document.getElementById('edit_image_file');
        if (fileInput) fileInput.value = '';

        const filenameEl = document.getElementById('edit_image_filename');
        if (filenameEl) filenameEl.textContent = 'Foto saat ini tersimpan';

        let selectedCategories = [];
        if (Array.isArray(perfume.categories_list) && perfume.categories_list.length > 0) {
            selectedCategories = perfume.categories_list;
        } else if (typeof perfume.category === 'string') {
            selectedCategories = perfume.category.split(/[•,]/).map(c => c.trim()).filter(Boolean);
        } else if (Array.isArray(perfume.category)) {
            selectedCategories = perfume.category;
        }

        document.querySelectorAll('.edit-category-checkbox').forEach(cb => {
            cb.checked = selectedCategories.some(cat => cat.trim().toLowerCase() === cb.value.trim().toLowerCase());
        });

        const isFav = perfume.is_favorite === true || perfume.is_favorite === 1 || perfume.is_favorite === '1' || perfume.is_favorite === 'true';
        document.getElementById('edit_is_favorite').checked = isFav;

        const previewImg = document.getElementById('edit_image_preview');
        if (previewImg) {
            const imgUrl = perfume.image_url || '';
            if (imgUrl) {
                previewImg.src = (imgUrl.startsWith('http') || imgUrl.startsWith('/')) ? imgUrl : '/' + imgUrl;
            } else {
                previewImg.src = '/images/hero-perfume.jpg';
            }
        }

        document.getElementById('modal-edit-perfume').classList.remove('hidden');
    }

    const editImageFile = document.getElementById('edit_image_file');
    const editImagePreview = document.getElementById('edit_image_preview');
    const editImageFilename = document.getElementById('edit_image_filename');
    if (editImageFile) {
        editImageFile.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (editImagePreview) editImagePreview.src = URL.createObjectURL(file);
                if (editImageFilename) editImageFilename.textContent = file.name;
            }
        });
    }
</script>
@endpush