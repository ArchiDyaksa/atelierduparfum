@extends('layouts.app')

@section('title', 'Piramida Aroma & Fragrance Composition | Atelier Du Parfum')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Top Navigation & Flacon Selector -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 pb-4 border-b border-white/[0.08]">
        <div>
            <div class="text-[11px] font-medium uppercase tracking-[0.2em] text-teal-400 mb-1">
                Fragrantica Olfactory Studio
            </div>
            <h1 class="font-serif text-3xl sm:text-4xl font-light text-white tracking-tight">
                Fragrance Composition &amp; <span class="italic font-light text-zinc-400">Perfume Pyramid</span>
            </h1>
        </div>

        <!-- Flacon Selector Dropdown -->
        <div class="flex items-center gap-2">
            <label for="perfume-picker" class="text-xs text-zinc-400 whitespace-nowrap hidden sm:inline">Pilih Flacon:</label>
            <div class="relative min-w-[260px] sm:min-w-[320px]">
                <select id="perfume-picker" onchange="window.location.href='{{ route('notes') }}?perfume_id=' + this.value" class="w-full bg-[#121318] border border-white/15 rounded-xl px-4 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-teal-500 shadow-lg cursor-pointer">
                    @foreach($perfumes as $p)
                        <option value="{{ $p->id }}" {{ $selectedPerfume && $selectedPerfume->id === $p->id ? 'selected' : '' }}>
                            {{ $p->brand }} — {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    @if($selectedPerfume)
        @php
            $topNotesList = array_filter(array_map('trim', explode(',', $selectedPerfume->top_notes ?? '')));
            $heartNotesList = array_filter(array_map('trim', explode(',', $selectedPerfume->heart_notes ?? '')));
            $baseNotesList = array_filter(array_map('trim', explode(',', $selectedPerfume->base_notes ?? '')));
        @endphp

        <!-- Fragrantica Profile Showcase -->
        <div class="bg-[#101115] rounded-2xl border border-white/[0.08] p-6 sm:p-8 shadow-2xl mb-12">
            
            <!-- 1. Header Title -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                <div>
                    <h2 class="font-serif text-2xl sm:text-4xl text-white font-light tracking-tight">
                        {{ $selectedPerfume->name }} <span class="text-zinc-400">{{ $selectedPerfume->brand }}</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-teal-400 font-medium mt-1">
                        for women and men
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('wardrobe.show', $selectedPerfume) }}" class="text-xs text-zinc-400 hover:text-white px-3 py-1 rounded-full bg-white/[0.05] border border-white/10 transition-colors">
                        Buka Halaman Flacon &rarr;
                    </a>
                </div>
            </div>

            <!-- 2. Two-Column Showcase (Bottle Flacon Left + Main Accords Right) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start mb-8">
                
                <!-- Bottle Showcase (Left) -->
                <div class="md:col-span-6 flex flex-col items-center justify-center">
                    @php $notesEmpty = $selectedPerfume->remaining_ml <= 0; @endphp
                    <div class="relative w-full max-w-sm h-80 sm:h-96 rounded-2xl overflow-hidden bg-gradient-to-b from-[#181920] to-[#0c0d10] border border-white/[0.08] p-6 flex items-center justify-center shadow-2xl group">
                        <img src="{{ asset($selectedPerfume->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $selectedPerfume->name }}" class="max-h-full max-w-full object-contain filter drop-shadow-[0_15px_30px_rgba(0,0,0,0.85)] {{ $notesEmpty ? 'blur-[1.5px] opacity-65 grayscale-[60%]' : '' }}">

                        @if($notesEmpty)
                            <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none">
                                <span class="px-5 py-1.5 rounded-full bg-black/80 border border-rose-500/50 text-rose-300 text-xs sm:text-sm font-semibold uppercase tracking-[0.25em] shadow-xl backdrop-blur-md">
                                    HABIS
                                </span>
                            </div>
                        @endif
                        
                        @if($selectedPerfume->is_favorite)
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-medium bg-white/15 text-white backdrop-blur-md border border-white/20">
                                ★ Favorit
                            </div>
                        @endif

                        <div class="absolute bottom-3 right-3 px-2 py-0.5 rounded-full text-[10px] font-medium bg-black/70 text-zinc-300 border border-white/10">
                            {{ $selectedPerfume->concentration }}
                        </div>
                    </div>

                    <!-- Quick SOTD CTA -->
                    <div class="w-full max-w-sm mt-3">
                        <a href="{{ route('sotd') }}?perfume_id={{ $selectedPerfume->id }}" class="w-full block py-2 px-3 rounded-lg text-center text-xs font-medium text-zinc-900 bg-zinc-200 hover:bg-white transition-all shadow-sm">
                            Jadikan SOTD Hari Ini
                        </a>
                    </div>
                </div>

                <!-- Brand & Main Accords Horizontal Stack (Right) -->
                <div class="md:col-span-6 flex flex-col items-center md:items-start">
                    
                    <!-- Brand Card Header -->
                    <div class="w-full max-w-sm p-4 rounded-xl bg-[#14151a] border border-white/[0.08] text-center mb-5">
                        <span class="text-[10px] text-zinc-400 uppercase tracking-[0.25em] font-semibold block">Rumah Parfum</span>
                        <h3 class="font-serif text-xl sm:text-2xl font-light text-white tracking-wider uppercase mt-0.5">{{ $selectedPerfume->brand }}</h3>
                        <span class="text-[11px] text-zinc-500 font-mono">{{ $selectedPerfume->category }} &bull; Rilis {{ $selectedPerfume->year_released ?? '2024' }}</span>
                    </div>

                    <!-- Main Accords Stacked Colored Bars (Fragrantica Signature) -->
                    <div class="w-full max-w-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] uppercase tracking-widest text-zinc-400 font-semibold">main accords</span>
                            <span class="text-[10px] text-zinc-500">Intensitas aroma</span>
                        </div>

                        <div class="space-y-1.5">
                            @foreach($selectedAccords as $accord)
                                <div class="flex items-center text-xs">
                                    <div class="h-6 sm:h-7 rounded flex items-center justify-center font-medium text-[11px] sm:text-xs px-3 shadow-sm transition-all duration-300 hover:brightness-110"
                                         style="width: {{ $accord['width'] }}%; background-color: {{ $accord['color'] }}; color: {{ $accord['textColor'] }};">
                                        <span class="tracking-wide">{{ $accord['name'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 text-right">
                            <button type="button" onclick="document.getElementById('all-notes-section').scrollIntoView({ behavior: 'smooth' })" class="text-[11px] text-teal-400 hover:text-teal-300 underline font-medium">
                                Search by accords &darr;
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 3. Community Reaction & Seasonality Meters -->
            <div class="p-4 sm:p-5 rounded-xl border border-white/[0.08] mb-8 bg-[#13141a]">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
                    
                    <!-- Emotions (Love, Like, Ok, Dislike, Hate) -->
                    <div class="lg:col-span-6 border-b lg:border-b-0 lg:border-r border-white/[0.08] pb-4 lg:pb-0 lg:pr-5">
                        <div class="text-[10px] text-zinc-400 uppercase tracking-wider font-semibold mb-2">Rating Emosi Komunitas</div>
                        <div class="grid grid-cols-5 gap-2 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-lg">😍</span>
                                <span class="text-[10px] text-zinc-300 font-medium">love</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-rose-500 h-1" style="width: {{ $selectedEmotions['love']['pct'] }}%"></div>
                                </div>
                                <span class="text-[9px] text-zinc-400 mt-0.5 font-mono">{{ $selectedEmotions['love']['count'] }}</span>
                            </div>

                            <div class="flex flex-col items-center">
                                <span class="text-lg">😊</span>
                                <span class="text-[10px] text-zinc-300 font-medium">like</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-blue-400 h-1" style="width: {{ $selectedEmotions['like']['pct'] }}%"></div>
                                </div>
                                <span class="text-[9px] text-zinc-400 mt-0.5 font-mono">{{ $selectedEmotions['like']['count'] }}</span>
                            </div>

                            <div class="flex flex-col items-center">
                                <span class="text-lg">😐</span>
                                <span class="text-[10px] text-zinc-300 font-medium">ok</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-zinc-400 h-1" style="width: {{ $selectedEmotions['ok']['pct'] }}%"></div>
                                </div>
                                <span class="text-[9px] text-zinc-400 mt-0.5 font-mono">{{ $selectedEmotions['ok']['count'] }}</span>
                            </div>

                            <div class="flex flex-col items-center">
                                <span class="text-lg">😕</span>
                                <span class="text-[10px] text-zinc-300 font-medium">dislike</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-amber-600 h-1" style="width: {{ $selectedEmotions['dislike']['pct'] }}%"></div>
                                </div>
                                <span class="text-[9px] text-zinc-400 mt-0.5 font-mono">{{ $selectedEmotions['dislike']['count'] }}</span>
                            </div>

                            <div class="flex flex-col items-center">
                                <span class="text-lg">😡</span>
                                <span class="text-[10px] text-zinc-300 font-medium">hate</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-red-700 h-1" style="width: {{ $selectedEmotions['hate']['pct'] }}%"></div>
                                </div>
                                <span class="text-[9px] text-zinc-400 mt-0.5 font-mono">{{ $selectedEmotions['hate']['count'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Seasonality & Time of Day -->
                    <div class="lg:col-span-6">
                        <div class="text-[10px] text-zinc-400 uppercase tracking-wider font-semibold mb-2">Kondisi Cuaca &amp; Waktu Pakai</div>
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-sm">🔥</span>
                                <span class="text-[9px] text-zinc-300 mt-0.5">Panas Terik</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-red-400 h-1" style="width: {{ $selectedSeasonality['panas_terik'] ?? 50 }}%; background-color: #ef4444;"></div>
                                </div>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-sm">🌧️</span>
                                <span class="text-[9px] text-zinc-300 mt-0.5">Dingin/Hujan</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-sky-400 h-1" style="width: {{ $selectedSeasonality['dingin'] ?? 50 }}%; background-color: #38bdf8;"></div>
                                </div>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-sm">☀️</span>
                                <span class="text-[9px] text-zinc-300 mt-0.5">Siang</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-yellow-400 h-1" style="width: {{ $selectedSeasonality['day'] ?? 50 }}%; background-color: #facc15;"></div>
                                </div>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-sm">🌙</span>
                                <span class="text-[9px] text-zinc-300 mt-0.5">Malam</span>
                                <div class="w-full bg-zinc-800 rounded-full h-1 mt-1 overflow-hidden">
                                    <div class="bg-indigo-400 h-1" style="width: {{ $selectedSeasonality['night'] ?? 50 }}%; background-color: #818cf8;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="text-center text-[11px] text-zinc-400 mt-4 pt-2.5 border-t border-white/[0.06]">
                    Perfume rating <strong class="text-teal-400 font-semibold">{{ number_format($selectedPerfume->rating, 2) }}</strong> out of 5 with <span class="text-zinc-300">{{ $selectedEmotions['total'] }} votes</span> &bull; Ketahanan: <span class="text-zinc-200">{{ $selectedPerfume->longevity }}</span> &bull; Sillage: <span class="text-zinc-200">{{ $selectedPerfume->sillage }}</span>
                </div>
            </div>

            <!-- 4. Editorial Description & Perfumer Badge -->
            @php
                $rawNotesPerfumer = $selectedPerfume->perfumer ? trim($selectedPerfume->perfumer) : '';
                $notesPerfumerList = $rawNotesPerfumer !== '' ? array_values(array_filter(array_map('trim', explode(',', $rawNotesPerfumer)))) : [];
            @endphp
            <div class="p-5 rounded-xl border border-white/[0.08] mb-8 bg-[#14151a]">
                <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed font-light mb-4">
                    <strong>{{ $selectedPerfume->name }}</strong> by <strong>{{ $selectedPerfume->brand }}</strong> is a {{ $selectedPerfume->category }} fragrance for women and men. {{ $selectedPerfume->name }} was launched in {{ $selectedPerfume->year_released ?? '2024' }}.
                    @if(count($notesPerfumerList) > 1)
                        The noses behind this fragrance are <strong>{{ implode(', ', array_slice($notesPerfumerList, 0, -1)) }}</strong> and <strong>{{ end($notesPerfumerList) }}</strong>.
                    @elseif(count($notesPerfumerList) === 1)
                        The nose behind this fragrance is <strong>{{ $notesPerfumerList[0] }}</strong>.
                    @else
                        The nose behind this fragrance is <strong>{{ $selectedPerfume->brand . ' Master Perfumer' }}</strong>.
                    @endif
                    @if($selectedPerfume->top_notes) Top notes are {{ $selectedPerfume->top_notes }}; @endif
                    @if($selectedPerfume->heart_notes) middle notes are {{ $selectedPerfume->heart_notes }}; @endif
                    @if($selectedPerfume->base_notes) base notes are {{ $selectedPerfume->base_notes }}. @endif
                </p>

                <!-- Perfumer Badge / Rows -->
                <div class="pt-3 border-t border-white/[0.06]">
                    @if(count($notesPerfumerList) > 1)
                        <span class="text-[9px] text-zinc-500 uppercase tracking-widest block font-medium mb-2.5">
                            Perfumers / Noses ({{ count($notesPerfumerList) }})
                        </span>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @foreach($notesPerfumerList as $pName)
                                <div class="flex items-center gap-2.5 py-1.5 px-3 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                    <div class="w-7 h-7 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-[11px] font-serif text-white flex-shrink-0">
                                        {{ strtoupper(substr($pName, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-xs text-zinc-200 font-medium block whitespace-nowrap">{{ $pName }}</span>
                                        <span class="text-[8px] text-zinc-500 block uppercase tracking-wider">Perfumer</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif(count($notesPerfumerList) === 1)
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-xs font-serif text-white flex-shrink-0">
                                {{ strtoupper(substr($notesPerfumerList[0], 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-[9px] text-zinc-500 uppercase tracking-widest block font-medium">Perfumer</span>
                                <span class="text-xs text-zinc-200 font-medium">{{ $notesPerfumerList[0] }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center text-xs font-serif text-white flex-shrink-0">
                                {{ strtoupper(substr($selectedPerfume->brand, 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-[9px] text-zinc-500 uppercase tracking-widest block font-medium">Perfumer</span>
                                <span class="text-xs text-zinc-200 font-medium">{{ $selectedPerfume->brand . ' Atelier' }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 5. FRAGRANCE COMPOSITION / PERFUME PYRAMID (Exact Fragrantica Layout) -->
            <div class="p-6 sm:p-8 rounded-2xl border border-white/[0.08] bg-[#0e0f14] shadow-inner">
                
                <div class="text-center mb-6">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-[0.25em] font-medium block">FRAGRANCE COMPOSITION</span>
                    <div class="w-full flex items-center justify-between border-b border-white/[0.08] pb-3 mt-1">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 2 22 22 22"/></svg>
                            <h3 class="font-serif text-xl sm:text-2xl text-white font-normal uppercase tracking-wide">PERFUME PYRAMID</h3>
                        </div>

                        <!-- Action Toggles matching screenshot -->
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
                </div>

                <!-- Three Tiers: TOP NOTES, MIDDLE NOTES, BASE NOTES -->
                <div class="space-y-8">
                    
                    <!-- TOP NOTES TIER -->
                    <div class="text-center">
                        <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">
                            TOP NOTES
                        </div>
                        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5">
                            @forelse($topNotesList as $note)
                                @php
                                    $allMatching = $topNotesMap[$note] ?? [];
                                @endphp
                                <div onclick="filterByNote('{{ $note }}', {{ json_encode($allMatching) }})" class="flex flex-col items-center group cursor-pointer" title="Klik untuk melihat semua flacon dengan note {{ $note }}">
                                    <!-- Rounded Square Photo Card -->
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                        <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                        <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                            {{ count($allMatching) }}
                                        </span>
                                    </div>
                                    <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[85px] truncate text-center">
                                        {{ $note }}
                                    </span>
                                </div>
                            @empty
                                <span class="text-xs text-zinc-500 italic">Top notes tidak terinci</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- MIDDLE NOTES TIER -->
                    <div class="text-center pt-6 border-t border-white/[0.04]">
                        <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">
                            MIDDLE NOTES
                        </div>
                        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5">
                            @forelse($heartNotesList as $note)
                                @php
                                    $allMatching = $heartNotesMap[$note] ?? [];
                                @endphp
                                <div onclick="filterByNote('{{ $note }}', {{ json_encode($allMatching) }})" class="flex flex-col items-center group cursor-pointer" title="Klik untuk melihat semua flacon dengan note {{ $note }}">
                                    <!-- Rounded Square Photo Card -->
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                        <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                        <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                            {{ count($allMatching) }}
                                        </span>
                                    </div>
                                    <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[85px] truncate text-center">
                                        {{ $note }}
                                    </span>
                                </div>
                            @empty
                                <span class="text-xs text-zinc-500 italic">Middle notes tidak terinci</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- BASE NOTES TIER -->
                    <div class="text-center pt-6 border-t border-white/[0.04]">
                        <div class="text-[11px] text-zinc-400 uppercase tracking-widest font-semibold mb-3">
                            BASE NOTES
                        </div>
                        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5">
                            @forelse($baseNotesList as $note)
                                @php
                                    $allMatching = $baseNotesMap[$note] ?? [];
                                @endphp
                                <div onclick="filterByNote('{{ $note }}', {{ json_encode($allMatching) }})" class="flex flex-col items-center group cursor-pointer" title="Klik untuk melihat semua flacon dengan note {{ $note }}">
                                    <!-- Rounded Square Photo Card -->
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md relative">
                                        <img src="{{ \App\Support\FragranceHelper::getNoteThumbnail($note) }}" alt="{{ $note }}" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                                        <span class="vote-badge hidden absolute -top-1.5 -right-1.5 bg-teal-600 text-white text-[9px] font-bold px-1.5 py-0.2 rounded-full shadow">
                                            {{ count($allMatching) }}
                                        </span>
                                    </div>
                                    <span class="note-label text-[11px] text-zinc-300 font-light mt-1.5 group-hover:text-white transition-colors max-w-[85px] truncate text-center">
                                        {{ $note }}
                                    </span>
                                </div>
                            @empty
                                <span class="text-xs text-zinc-500 italic">Base notes tidak terinci</span>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Fragrantica Green "Vote for ingredients" CTA -->
                <div class="mt-8 text-center pt-6 border-t border-white/[0.06]">
                    <button type="button" onclick="alert('Terima kasih atas voting ingredient Anda! Catatan ini telah diperbarui di database aroma koleksi Anda.')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-xs font-medium text-white bg-[#00897b] hover:bg-[#00796b] shadow-lg transition-all border border-teal-500/30">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>Vote for ingredients</span>
                    </button>
                </div>

            </div>

        </div>
    @endif

    <!-- 6. Cross-Reference Note Explorer Container (Interactive Wardrobe Search) -->
    <div id="all-notes-section" class="mb-12">
        
        <div id="matching-container" class="glass-panel p-6 sm:p-7 rounded-xl border border-white/[0.08] mb-8 bg-[#121318]">
            <div class="flex items-center justify-between pb-3 mb-6 border-b border-white/[0.06]">
                <div>
                    <span class="text-[10px] text-teal-400 uppercase tracking-widest font-semibold">Hasil Eksplorasi Note:</span>
                    <h3 id="selected-note-title" class="font-serif text-xl sm:text-2xl text-white font-light">
                        Klik salah satu ingredient foto di atas
                    </h3>
                </div>
                <span id="matching-count" class="text-xs px-2.5 py-0.5 rounded-full bg-white/[0.06] text-zinc-300 border border-white/10">
                    Pilih Note
                </span>
            </div>

            <div id="matching-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <p class="text-xs text-zinc-500 col-span-full py-6 text-center">
                    Klik salah satu gambar thumbnail note (Cardamom, Dates, Coffee, Honey, Vanilla, dll.) untuk melihat semua flacon di wardrobe Anda yang mengandung aroma tersebut.
                </p>
            </div>
        </div>

        <!-- Comprehensive Note Directory (All 80+ Notes in Collection) -->
        <div class="glass-panel p-6 sm:p-8 rounded-2xl border border-white/[0.08] bg-[#101115]">
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-white/[0.08]">
                <div>
                    <h3 class="font-serif text-xl sm:text-2xl text-white font-light">Koleksi Indeks Seluruh Note Aroma</h3>
                    <p class="text-xs text-zinc-400 mt-0.5">Daftar lengkap molekul wewangian dari seluruh 59+ botol di wardrobe Anda</p>
                </div>
                <span class="text-xs text-zinc-400 bg-white/[0.04] px-3 py-1 rounded-full border border-white/10">
                    {{ count($topNotesMap) + count($heartNotesMap) + count($baseNotesMap) }} Notes Total
                </span>
            </div>

            <div class="space-y-6">
                <!-- Top Notes Directory -->
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-teal-400 font-semibold mb-2.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
                        Top Notes (Opening &bull; 15-30m)
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($topNotesMap as $noteName => $perfumeList)
                            <button type="button" onclick="filterByNote('{{ $noteName }}', {{ json_encode($perfumeList) }})" class="note-chip text-xs px-2.5 py-1 rounded-lg bg-white/[0.03] border border-white/[0.08] text-zinc-300 hover:bg-teal-900/30 hover:border-teal-500/50 hover:text-white transition-all flex items-center gap-1.5">
                                <span>{{ $noteName }}</span>
                                <span class="text-zinc-500 text-[10px]">({{ count($perfumeList) }})</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Heart Notes Directory -->
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-amber-400 font-semibold mb-2.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Heart / Middle Notes (Inti Karakter &bull; 2-4 Jam)
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($heartNotesMap as $noteName => $perfumeList)
                            <button type="button" onclick="filterByNote('{{ $noteName }}', {{ json_encode($perfumeList) }})" class="note-chip text-xs px-2.5 py-1 rounded-lg bg-white/[0.03] border border-white/[0.08] text-zinc-300 hover:bg-amber-900/30 hover:border-amber-500/50 hover:text-white transition-all flex items-center gap-1.5">
                                <span>{{ $noteName }}</span>
                                <span class="text-zinc-500 text-[10px]">({{ count($perfumeList) }})</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Base Notes Directory -->
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-rose-400 font-semibold mb-2.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                        Base Notes (Drydown &bull; 6-12+ Jam)
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($baseNotesMap as $noteName => $perfumeList)
                            <button type="button" onclick="filterByNote('{{ $noteName }}', {{ json_encode($perfumeList) }})" class="note-chip text-xs px-2.5 py-1 rounded-lg bg-white/[0.03] border border-white/[0.08] text-zinc-300 hover:bg-rose-900/30 hover:border-rose-500/50 hover:text-white transition-all flex items-center gap-1.5">
                                <span>{{ $noteName }}</span>
                                <span class="text-zinc-500 text-[10px]">({{ count($perfumeList) }})</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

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

    function filterByNote(noteName, perfumes) {
        document.getElementById('selected-note-title').innerHTML = `Note: <span class="text-teal-400 font-medium">${noteName}</span>`;
        document.getElementById('matching-count').innerText = `${perfumes.length} Flacon Cocok`;

        const grid = document.getElementById('matching-grid');
        grid.innerHTML = '';

        if (!perfumes || perfumes.length === 0) {
            grid.innerHTML = `<p class="text-xs text-zinc-500 col-span-full py-4 text-center">Tidak ada flacon lain dengan note ini di rak Anda.</p>`;
            document.getElementById('matching-container').scrollIntoView({ behavior: 'smooth' });
            return;
        }

        perfumes.forEach(p => {
            const card = document.createElement('a');
            card.href = `/wardrobe/${p.id}`;
            card.className = 'glass-panel p-3.5 rounded-xl border border-white/[0.08] hover:border-teal-500/40 transition-all flex items-center gap-3.5 group';
            card.innerHTML = `
                <div class="w-14 h-14 rounded-lg overflow-hidden bg-black/60 flex-shrink-0 p-1 flex items-center justify-center border border-white/10">
                    <img src="${p.image_url || '/images/hero-perfume.jpg'}" alt="${p.name}" class="max-h-full max-w-full object-contain">
                </div>
                <div class="flex-grow min-w-0">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium block truncate">${p.brand}</span>
                    <h4 class="font-serif text-sm text-white font-medium truncate group-hover:text-teal-300 transition-colors">${p.name}</h4>
                    <span class="text-[11px] text-zinc-400">${p.concentration} &bull; ★ ${parseFloat(p.rating || 4.5).toFixed(1)}</span>
                </div>
            `;
            grid.appendChild(card);
        });

        document.getElementById('matching-container').scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endpush
