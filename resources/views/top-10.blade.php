@extends('layouts.app')

@section('title', 'Top 10 Parfum Favorit | Leaderboard Flacon Koleksi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- Tab Navigation -->
    <div class="flex gap-2 flex-wrap">
        @foreach($listTypes as $key => $label)
            <a href="{{ route('top10', ['list' => $key]) }}"
               class="px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 {{ $listType === $key ? 'bg-amber-400 text-zinc-900 shadow-md shadow-amber-500/20' : 'bg-white/[0.04] border border-white/[0.1] text-zinc-400 hover:text-white hover:bg-white/[0.08]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-white/[0.08]">
        <div>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-white tracking-tight">
                Top 10 <span class="italic font-light text-zinc-400">Parfum Favorit</span>
            </h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-3 max-w-2xl font-light leading-relaxed">
                @if($listType === 'lokal')
                    Peringkat 10 parfum lokal Indonesia terbaik dalam koleksi pribadi Anda — dari brand lokal pilihan.
                @elseif($listType === 'siang')
                    Peringkat 10 parfum terbaik untuk siang hari, cuaca panas/cerah, aktivitas harian, & kesegaran tahan lama.
                @elseif($listType === 'malam')
                    Peringkat 10 parfum terbaik untuk malam hari, cuaca dingin/hujan, kencan romantis, & acara formal memikat.
                @elseif($listType === 'versatile')
                    Peringkat 10 parfum versatile (All Season) terbaik dalam koleksi pribadi Anda — serbaguna dan pas untuk segala cuaca, suasana, dan acara.
                @else
                    Peringkat 10 parfum terbaik dalam koleksi pribadi Anda secara keseluruhan.
                @endif
                Anda dapat menentukan, mengubah, menukar posisi peringkat, dan menyertakan alasan personal untuk tiap flacon juara.
            </p>
        </div>

        <!-- Quick Info Badge -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
            <div class="px-4 py-2.5 rounded-2xl bg-white/[0.03] border border-white/[0.08] backdrop-blur-md">
                <div class="text-[10px] uppercase tracking-wider text-zinc-400">Status Leaderboard</div>
                <div class="text-xs text-zinc-200 font-medium mt-0.5 flex items-center gap-1.5">
                    <span>{{ $filledCount }} dari 10 Peringkat Terisi</span>
                </div>
            </div>
            <a href="{{ route('wardrobe') }}" class="px-4 py-2.5 rounded-full text-xs font-medium text-zinc-300 border border-white/10 bg-white/[0.03] hover:bg-white/[0.08] hover:text-white transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Kembali ke Wardrobe
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards Bar -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Champion #1 -->
        @php
            $rank1 = $existingItems->firstWhere('rank', 1);
            $rank1Perfume = $rank1?->perfume;
        @endphp
        <div class="glass-panel p-4 rounded-2xl border border-amber-500/20 bg-gradient-to-br from-amber-500/[0.05] to-transparent">
            <span class="text-[10px] uppercase tracking-wider text-amber-400/90 font-medium block">Parfum Favorit #1</span>
            <div class="text-sm sm:text-base font-serif text-white font-medium mt-1 truncate">
                {{ $rank1Perfume ? $rank1Perfume->name : 'Belum Ditentukan' }}
            </div>
            <span class="text-[11px] text-zinc-400 truncate block mt-0.5">
                {{ $rank1Perfume ? $rank1Perfume->brand : 'Slot Kosong' }}
            </span>
        </div>

        <!-- Slot Terisi -->
        <div class="glass-panel p-4 rounded-2xl border border-white/[0.08]">
            <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-medium block">Kelengkapan Top 10</span>
            <div class="text-sm sm:text-base font-serif text-white font-medium mt-1">
                {{ $filledCount }} / 10 <span class="text-xs font-sans text-zinc-400">Peringkat</span>
            </div>
            <span class="text-[11px] text-zinc-400 truncate block mt-0.5">
                {{ 10 - $filledCount }} slot masih kosong
            </span>
        </div>

        <!-- Rata-rata Rating -->
        <div class="glass-panel p-4 rounded-2xl border border-white/[0.08]">
            <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-medium block">Rata-rata Rating Top 10</span>
            <div class="text-sm sm:text-base font-serif text-white font-medium mt-1 flex items-center gap-1.5">
                <span class="text-amber-400 text-sm">★</span>
                <span>{{ $avgRating > 0 ? number_format($avgRating, 2) : '-' }}</span>
                <span class="text-xs font-sans text-zinc-500">/ 5.0</span>
            </div>
            <span class="text-[11px] text-zinc-400 truncate block mt-0.5">
                Standar tertinggi koleksi
            </span>
        </div>

        <!-- Brand Paling Mendominasi -->
        <div class="glass-panel p-4 rounded-2xl border border-white/[0.08]">
            <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-medium block">House / Brand Dominan</span>
            <div class="text-sm sm:text-base font-serif text-white font-medium mt-1 truncate">
                {{ $topBrand }}
            </div>
            <span class="text-[11px] text-zinc-400 truncate block mt-0.5">
                Paling sering masuk Top 10
            </span>
        </div>
    </div>

    <!-- PODIUM TOP 3 (Gold, Silver, Bronze) -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400 font-semibold block">Podium Utama</span>
                <h2 class="font-serif text-2xl sm:text-3xl text-white font-light mt-0.5">The Top 3 Fragrances</h2>
            </div>
            <span class="text-xs text-zinc-500 hidden sm:inline">Peringkat #1, #2, dan #3 Fragrance Terfavorit</span>
        </div>

        @php
            $topThree = $existingItems->whereIn('rank', [1, 2, 3])->sortBy('rank');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach($topThree as $item)
                @php
                    $rank = $item->rank;
                    $perfume = $item->perfume;

                    // Style tema per podium
                    if ($rank === 1) {
                        $badgeBg = 'bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500 text-zinc-950 font-bold shadow-lg shadow-amber-500/20';
                        $cardBorder = 'border-amber-400/40 hover:border-amber-400/70 shadow-amber-500/5';
                        $crownText = '#1 THE CROWN CHAMPION';
                        $medalIcon = '🥇';
                    } elseif ($rank === 2) {
                        $badgeBg = 'bg-gradient-to-r from-slate-200 via-zinc-300 to-slate-400 text-zinc-950 font-bold shadow-lg shadow-zinc-300/20';
                        $cardBorder = 'border-slate-300/30 hover:border-slate-300/60';
                        $crownText = '#2 THE FIRST RUNNER-UP';
                        $medalIcon = '🥈';
                    } else {
                        $badgeBg = 'bg-gradient-to-r from-amber-700 via-orange-600 to-amber-800 text-white font-bold shadow-lg shadow-orange-700/20';
                        $cardBorder = 'border-amber-700/30 hover:border-amber-700/60';
                        $crownText = '#3 THE SECOND RUNNER-UP';
                        $medalIcon = '🥉';
                    }
                @endphp

                <div class="glass-panel rounded-3xl border {{ $cardBorder }} p-6 flex flex-col justify-between transition-all duration-300 relative group overflow-hidden {{ $rank === 1 ? 'md:-translate-y-2' : '' }}">
                    
                    <!-- Ambient Glow -->
                    @if($rank === 1)
                        <div class="absolute -top-16 -right-16 w-44 h-44 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
                    @endif

                    <div>
                        <!-- Header Card Podium -->
                        <div class="flex items-center justify-between pb-4 border-b border-white/[0.06]">
                            <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-wider {{ $badgeBg }}">
                                {{ $crownText }}
                            </span>
                            <div class="flex items-center gap-1">
                                <!-- Tombol Tukar Posisi Naik / Turun -->
                                @if($rank > 1)
                                    <form method="POST" action="{{ route('top10.swap') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="rank" value="{{ $rank }}">
                                        <input type="hidden" name="direction" value="up">
                                        <input type="hidden" name="list_type" value="{{ $listType }}">
                                        <button type="submit" title="Naikkan Peringkat" class="w-7 h-7 rounded-lg bg-white/[0.04] hover:bg-white/[0.1] border border-white/[0.08] flex items-center justify-center text-zinc-400 hover:text-white transition-colors">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
                                        </button>
                                    </form>
                                @endif
                                @if($rank < 10)
                                    <form method="POST" action="{{ route('top10.swap') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="rank" value="{{ $rank }}">
                                        <input type="hidden" name="direction" value="down">
                                        <input type="hidden" name="list_type" value="{{ $listType }}">
                                        <button type="submit" title="Turunkan Peringkat" class="w-7 h-7 rounded-lg bg-white/[0.04] hover:bg-white/[0.1] border border-white/[0.08] flex items-center justify-center text-zinc-400 hover:text-white transition-colors">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <!-- Bottle Presentation or Empty State -->
                        @if($perfume)
                            @php $isEmpty = $perfume->remaining_ml <= 0; @endphp
                            <div class="py-6 flex flex-col items-center text-center">
                                <a href="{{ route('wardrobe.show', $perfume) }}" class="relative w-40 h-48 sm:h-52 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden rounded-xl">
                                    <img src="{{ asset($perfume->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $perfume->name }}" class="max-h-full max-w-full object-contain filter drop-shadow-[0_12px_24px_rgba(0,0,0,0.7)] {{ $isEmpty ? 'blur-[1.5px] opacity-65 grayscale-[60%]' : '' }}">
                                    @if($isEmpty)
                                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                            <span class="px-3.5 py-1 rounded-full bg-black/80 border border-rose-500/50 text-rose-300 text-[10px] font-semibold uppercase tracking-[0.22em] shadow-lg backdrop-blur-md">
                                                HABIS
                                            </span>
                                        </div>
                                    @endif
                                </a>

                                <div class="mt-4">
                                    <span class="text-[10px] uppercase tracking-widest text-zinc-400 font-medium block">
                                        {{ $perfume->brand }} &bull; {{ $perfume->concentration }}
                                    </span>
                                    <a href="{{ route('wardrobe.show', $perfume) }}" class="font-serif text-xl sm:text-2xl text-white font-medium hover:text-amber-300 transition-colors mt-0.5 block">
                                        {{ $perfume->name }}
                                    </a>
                                </div>

                                <!-- Rating & Notes Snippet -->
                                <div class="flex items-center gap-3 mt-3 text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-black/60 border border-white/10 text-amber-400 flex items-center gap-1 font-medium">
                                        ★ {{ number_format($perfume->rating, 1) }}
                                    </span>
                                    <span class="text-zinc-400 text-[11px]">
                                        Sisa: {{ $perfume->remaining_ml }} / {{ $perfume->size_ml }} mL
                                    </span>
                                </div>

                                <!-- User Reason / Personal Notes -->
                                <div class="mt-4 w-full text-left p-3.5 rounded-xl bg-black/40 border border-white/[0.06]">
                                    <div class="text-[10px] uppercase tracking-wider text-amber-400/80 font-medium mb-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        Alasan Masuk Top 10:
                                    </div>
                                    <p class="text-xs text-zinc-300 italic font-light leading-relaxed">
                                        {{ $item->notes ? "“{$item->notes}”" : 'Belum ada catatan khusus untuk peringkat ini.' }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <!-- Empty Slot State -->
                            <div class="py-12 flex flex-col items-center justify-center text-center">
                                <div class="w-20 h-20 rounded-2xl border-2 border-dashed border-white/10 flex items-center justify-center text-zinc-600 mb-4">
                                    <span class="text-2xl font-serif">{{ $rank }}</span>
                                </div>
                                <h3 class="text-sm font-medium text-zinc-300">Peringkat #{{ $rank }} Kosong</h3>
                                <p class="text-[11px] text-zinc-500 mt-1 max-w-xs">Pilih salah satu botol dari koleksi Anda untuk dinobatkan di posisi ini.</p>
                                <button type="button" onclick="openEditRankModal({{ $rank }}, null, '', '{{ $listType }}')" class="mt-4 px-4 py-2 rounded-xl text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-md">
                                    + Pilih Parfum
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="pt-4 border-t border-white/[0.06] flex items-center justify-between gap-2">
                        <button type="button" onclick="openEditRankModal({{ $rank }}, {{ $perfume ? $perfume->id : 'null' }}, @js($item->notes ?? ''), '{{ $listType }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium text-zinc-300 hover:text-white bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] transition-colors flex items-center gap-1.5">
                            <svg class="w-3 h-3 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            <span>{{ $perfume ? 'Edit Peringkat' : 'Tetapkan Parfum' }}</span>
                        </button>

                        @if($perfume)
                            <form method="POST" action="{{ route('top10.remove', $rank) }}" onsubmit="return confirm('Kosongkan peringkat #{{ $rank }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="list_type" value="{{ $listType }}">
                                <button type="submit" title="Kosongkan Peringkat" class="p-1.5 rounded-xl text-zinc-500 hover:text-rose-400 hover:bg-rose-500/10 transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- RANKS #4 THROUGH #10: Editorial Leaderboard Table / Cards -->
    <div class="glass-panel rounded-3xl border border-white/[0.08] p-6 sm:p-8 bg-[#121319]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 mb-6 border-b border-white/[0.08] gap-4">
            <div>
                <span class="text-[10px] uppercase tracking-[0.2em] text-zinc-400 font-semibold block">Posisi #4 Hingga #10</span>
                <h3 class="font-serif text-2xl text-white font-light mt-0.5">The Contenders &bull; Honourable Mentions</h3>
            </div>
            <div class="text-xs text-zinc-400">
                Gunakan tombol panah <span class="text-zinc-200 px-2"> ▲ </span> dan <span class="text-zinc-200 px-2"> ▼ </span> untuk menukar peringkat dengan cepat.
            </div>
        </div>

        @php
            $ranksRest = $existingItems->whereIn('rank', range(4, 10))->sortBy('rank');
        @endphp

        <div class="space-y-3">
            @foreach($ranksRest as $item)
                @php
                    $rank = $item->rank;
                    $perfume = $item->perfume;
                @endphp

                <div class="flex flex-col md:flex-row md:items-center justify-between p-4 rounded-2xl border border-white/[0.05] bg-white/[0.02] hover:bg-white/[0.04] hover:border-white/[0.1] transition-all gap-4">
                    
                    <!-- Left: Rank Number + Bottle + Details -->
                    <div class="flex items-center gap-4 min-w-0">
                        <!-- Rank Number Badge -->
                        <div class="w-10 h-10 rounded-xl bg-white/[0.05] border border-white/10 flex items-center justify-center font-serif text-base text-zinc-300 font-medium flex-shrink-0">
                            #{{ $rank }}
                        </div>

                        <!-- Bottle Thumbnail -->
                        <div class="relative w-14 h-16 rounded-xl bg-[#101115] border border-white/10 p-1 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            @if($perfume)
                                @php $thumbEmpty = $perfume->remaining_ml <= 0; @endphp
                                <img src="{{ asset($perfume->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $perfume->name }}" class="max-h-full max-w-full object-contain filter drop-shadow {{ $thumbEmpty ? 'blur-[1px] opacity-65 grayscale-[60%]' : '' }}">
                                @if($thumbEmpty)
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <span class="px-1 py-0.5 rounded bg-black/85 border border-rose-500/50 text-rose-300 text-[8px] font-semibold uppercase tracking-wider">
                                            Habis
                                        </span>
                                    </div>
                                @endif
                            @else
                                <span class="text-xs text-zinc-600">—</span>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="min-w-0">
                            @if($perfume)
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('wardrobe.show', $perfume) }}" class="font-serif text-base text-white hover:text-amber-300 transition-colors font-medium truncate">
                                        {{ $perfume->name }}
                                    </a>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-white/[0.06] text-zinc-300 border border-white/10">
                                        {{ $perfume->concentration }}
                                    </span>
                                    <span class="text-amber-400 text-xs flex items-center gap-0.5 font-medium">
                                        ★ {{ number_format($perfume->rating, 1) }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-zinc-400 truncate mt-0.5">
                                    {{ $perfume->brand }} &bull; Sisa: {{ $perfume->remaining_ml }} / {{ $perfume->size_ml }} mL
                                </div>
                                @if($item->notes)
                                    <p class="text-xs text-zinc-300 italic font-light mt-1 truncate max-w-xl">
                                        “{{ $item->notes }}”
                                    </p>
                                @endif
                            @else
                                <span class="text-sm text-zinc-500 font-light italic">Slot peringkat #{{ $rank }} masih kosong</span>
                                <p class="text-[11px] text-zinc-600 mt-0.5">Klik tombol di samping untuk menetapkan parfum.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Quick Actions & Reorder -->
                    <div class="flex items-center justify-end gap-2 flex-shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-white/[0.05]">
                        
                        <!-- Move Up Button -->
                        <form method="POST" action="{{ route('top10.swap') }}" class="inline">
                            @csrf
                            <input type="hidden" name="rank" value="{{ $rank }}">
                            <input type="hidden" name="direction" value="up">
                            <input type="hidden" name="list_type" value="{{ $listType }}">
                            <button type="submit" title="Pindah Naik" class="p-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.1] border border-white/[0.08] text-zinc-400 hover:text-white transition-colors">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
                            </button>
                        </form>

                        <!-- Move Down Button -->
                        @if($rank < 10)
                            <form method="POST" action="{{ route('top10.swap') }}" class="inline">
                                @csrf
                                <input type="hidden" name="rank" value="{{ $rank }}">
                                <input type="hidden" name="direction" value="down">
                                <input type="hidden" name="list_type" value="{{ $listType }}">
                                <button type="submit" title="Pindah Turun" class="p-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.1] border border-white/[0.08] text-zinc-400 hover:text-white transition-colors">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                </button>
                            </form>
                        @endif

                        <!-- Edit Button -->
                        <button type="button" onclick="openEditRankModal({{ $rank }}, {{ $perfume ? $perfume->id : 'null' }}, @js($item->notes ?? ''), '{{ $listType }}')" class="px-3 py-1.5 rounded-xl text-xs font-medium text-zinc-300 hover:text-white bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] transition-colors flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            <span>{{ $perfume ? 'Edit' : '+ Pilih' }}</span>
                        </button>

                        <!-- Delete / Empty Button -->
                        @if($perfume)
                            <form method="POST" action="{{ route('top10.remove', $rank) }}" onsubmit="return confirm('Kosongkan peringkat #{{ $rank }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="list_type" value="{{ $listType }}">
                                <button type="submit" title="Kosongkan Peringkat" class="p-2 rounded-xl text-zinc-500 hover:text-rose-400 hover:bg-rose-500/10 transition-colors">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- MODAL: Edit Peringkat Flacon -->
<div id="modal-edit-rank" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm hidden overflow-y-auto">
    <div class="glass-panel w-full max-w-lg rounded-2xl border border-white/15 p-6 sm:p-8 shadow-2xl bg-[#14151a]">
        
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-white/[0.08]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 font-serif font-bold text-sm" id="modal-rank-badge">
                    #1
                </div>
                <div>
                    <h2 class="font-serif text-2xl text-white font-light" id="modal-rank-title">Edit Peringkat #1</h2>
                    <p class="text-xs text-zinc-400">Pilih parfum dari wardrobe Anda dan sertakan alasan posisi</p>
                </div>
            </div>
            <button onclick="closeEditRankModal()" class="text-zinc-400 hover:text-white text-2xl">&times;</button>
        </div>

        <!-- Form Edit Peringkat -->
        <form id="form-edit-rank" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" id="modal-list-type" name="list_type" value="{{ $listType }}">

            <!-- Pilih Parfum -->
            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">
                    Pilih Parfum ({{ $listTypes[$listType] ?? 'Top 10' }}) *
                </label>
                @if($listType === 'lokal')
                    <span class="text-[11px] text-amber-400/80 block mb-1">Menampilkan koleksi parfum dari brand lokal Indonesia (diurutkan berdasarkan brand).</span>
                @elseif($listType === 'siang')
                    <span class="text-[11px] text-amber-400/80 block mb-1">Menampilkan parfum yang cocok untuk siang hari & cuaca cerah (diurutkan berdasarkan brand).</span>
                @elseif($listType === 'malam')
                    <span class="text-[11px] text-amber-400/80 block mb-1">Menampilkan parfum yang cocok untuk malam hari & suasana sejuk/dingin (diurutkan berdasarkan brand).</span>
                @elseif($listType === 'versatile')
                    <span class="text-[11px] text-amber-400/80 block mb-1">Menampilkan parfum khusus musim All Season yang serbaguna (diurutkan berdasarkan brand).</span>
                @endif
                <select id="modal-perfume-select" name="perfume_id" onchange="updateModalPerfumePreview()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-amber-400 transition-colors [&>option]:bg-[#14151a]">
                    <option value="">-- Kosongkan Peringkat Ini --</option>
                    @foreach($availablePerfumes as $p)
                        <option value="{{ $p->id }}" 
                            data-brand="{{ $p->brand }}" 
                            data-rating="{{ number_format($p->rating, 1) }}" 
                            data-img="{{ asset($p->image_url ?? '/images/hero-perfume.jpg') }}" 
                            data-conc="{{ $p->concentration }}">
                            {{ $p->brand }} — {{ $p->name }} (★ {{ number_format($p->rating, 1) }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-zinc-500 mt-1">Jika parfum yang dipilih sudah ada di peringkat lain, posisinya akan otomatis ditukar secara cerdas.</p>
            </div>

            <!-- Preview Selected Perfume -->
            <div id="modal-preview-box" class="hidden p-3.5 rounded-xl bg-black/40 border border-white/[0.06] flex items-center gap-3">
                <div class="w-12 h-14 rounded-lg bg-[#101115] border border-white/10 p-1 flex items-center justify-center flex-shrink-0">
                    <img id="modal-preview-img" src="" alt="Preview" class="max-h-full max-w-full object-contain">
                </div>
                <div>
                    <div id="modal-preview-brand" class="text-[10px] uppercase tracking-wider text-zinc-400"></div>
                    <div id="modal-preview-name" class="text-xs font-medium text-white"></div>
                    <div id="modal-preview-meta" class="text-[10px] text-amber-400 mt-0.5"></div>
                </div>
            </div>

            <!-- Alasan / Catatan Personal -->
            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">
                    Alasan / Catatan Peringkat (Opsional)
                </label>
                <textarea id="modal-rank-notes" name="notes" rows="3" placeholder="Ceritakan kenapa parfum ini layak menduduki peringkat ini (karakter aroma, pujian yang didapat, atau momen berkesan)..." class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-amber-400 transition-colors"></textarea>
            </div>

            <!-- Footer Buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-white/[0.08]">
                <button type="button" onclick="closeEditRankModal()" class="px-4 py-2 rounded-lg text-xs text-zinc-400 hover:text-white">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg text-xs font-medium text-zinc-900 bg-amber-400 hover:bg-amber-300 transition-all shadow-md">
                    Simpan Peringkat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditRankModal(rank, currentPerfumeId, currentNotes, listType) {
        const form = document.getElementById('form-edit-rank');
        form.action = `/top-10/${rank}`;

        document.getElementById('modal-rank-badge').textContent = `#${rank}`;
        document.getElementById('modal-rank-title').textContent = `Edit Peringkat #${rank}`;

        document.getElementById('modal-list-type').value = listType || '{{ $listType }}';
        
        const select = document.getElementById('modal-perfume-select');
        select.value = currentPerfumeId ? String(currentPerfumeId) : '';

        const notesEl = document.getElementById('modal-rank-notes');
        notesEl.value = currentNotes || '';

        updateModalPerfumePreview();

        document.getElementById('modal-edit-rank').classList.remove('hidden');
    }

    function closeEditRankModal() {
        document.getElementById('modal-edit-rank').classList.add('hidden');
    }

    function updateModalPerfumePreview() {
        const select = document.getElementById('modal-perfume-select');
        const previewBox = document.getElementById('modal-preview-box');
        
        if (!select.value) {
            previewBox.classList.add('hidden');
            return;
        }

        const selectedOption = select.options[select.selectedIndex];
        if (selectedOption) {
            document.getElementById('modal-preview-img').src = selectedOption.dataset.img || '';
            document.getElementById('modal-preview-brand').textContent = selectedOption.dataset.brand || '';
            document.getElementById('modal-preview-name').textContent = selectedOption.text.split('(')[0].trim();
            document.getElementById('modal-preview-meta').textContent = `★ ${selectedOption.dataset.rating} • ${selectedOption.dataset.conc}`;
            previewBox.classList.remove('hidden');
        }
    }

    // Close modal on click backdrop
    document.getElementById('modal-edit-rank').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditRankModal();
        }
    });
</script>
@endsection
