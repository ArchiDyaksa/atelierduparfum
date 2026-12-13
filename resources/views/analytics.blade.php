@extends('layouts.app')

@section('title', 'Vault Analytics | Atelier Du Parfum')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="mb-10 pb-6 border-b border-white/[0.08]">
        <div class="text-[11px] font-medium uppercase tracking-[0.2em] text-zinc-400 mb-1.5">
            Analitik Koleksi Pribadi
        </div>
        <h1 class="font-serif text-4xl sm:text-5xl font-light text-white tracking-tight">
            Vault Insights &amp; <span class="italic font-light text-zinc-400">Analytics</span>
        </h1>
        <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-xl font-light leading-relaxed">
            Statistik komposisi botol, keseimbangan musim, konsentrasi, dan total nilai inventaris wewangian Anda.
        </p>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-10">
        
        <div class="glass-panel p-5 rounded-xl border border-white/[0.08]">
            <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium">Total Parfum</span>
            <div class="font-serif text-3xl sm:text-4xl text-white font-light mt-1.5">
                {{ $totalBottles }} <span class="text-xs text-zinc-400 font-sans">Botol</span>
            </div>
            <span class="text-[11px] text-zinc-400 mt-0.5 block">Di dalam rak</span>
        </div>

        <div class="glass-panel p-5 rounded-xl border border-white/[0.08]">
            <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium">Volume Cairan</span>
            <div class="font-serif text-3xl sm:text-4xl text-white font-light mt-1.5">
                {{ number_format($totalMl) }} <span class="text-xs text-zinc-400 font-sans">mL</span>
            </div>
            <span class="text-[11px] text-zinc-400 mt-0.5 block">Kapasitas: {{ number_format($totalCapacityMl) }} mL</span>
        </div>

        <div class="glass-panel p-5 rounded-xl border border-white/[0.08]">
            <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium">Estimasi Nilai</span>
            <div class="font-serif text-2xl sm:text-3xl text-zinc-200 font-light mt-1.5">
                Rp {{ number_format($totalEstimatedValue / 1000000, 1) }} <span class="text-xs text-zinc-400 font-sans">Juta</span>
            </div>
            <span class="text-[11px] text-zinc-400 mt-0.5 block">Total inventaris</span>
        </div>

        <div class="glass-panel p-5 rounded-xl border border-white/[0.08]">
            <span class="text-[10px] text-zinc-400 uppercase tracking-wider font-medium">Pujian (Compliments)</span>
            <div class="font-serif text-3xl sm:text-4xl text-white font-light mt-1.5">
                {{ $totalCompliments }} <span class="text-xs text-zinc-400 font-sans">Pujian</span>
            </div>
            <span class="text-[11px] text-zinc-400 mt-0.5 block">Dari {{ $sotdCount }} hari log SOTD</span>
        </div>

    </div>

    <!-- Charts & Distribution Grids -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Concentration Breakdown -->
        <div class="glass-panel p-5 sm:p-6 rounded-xl border border-white/[0.08]">
            <h3 class="font-serif text-lg text-white font-medium mb-4 pb-2 border-b border-white/[0.06]">
                Distribusi Konsentrasi Minyak
            </h3>
            <div class="space-y-3.5">
                @foreach($concentrations as $name => $count)
                    @php
                        $pct = $totalBottles > 0 ? round(($count / $totalBottles) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-zinc-300">{{ $name }}</span>
                            <span class="text-zinc-400">{{ $count }} Botol ({{ $pct }}%)</span>
                        </div>
                        <div class="w-full bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-zinc-300 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Seasonality Balance -->
        <div class="glass-panel p-5 sm:p-6 rounded-xl border border-white/[0.08]">
            <h3 class="font-serif text-lg text-white font-medium mb-4 pb-2 border-b border-white/[0.06]">
                Keseimbangan Musim
            </h3>
            <div class="space-y-3.5">
                @foreach($seasons as $name => $count)
                    @php
                        $pct = $totalBottles > 0 ? round(($count / $totalBottles) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-zinc-300">{{ $name }}</span>
                            <span class="text-zinc-400">{{ $count }} Parfum ({{ $pct }}%)</span>
                        </div>
                        <div class="w-full bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-zinc-400 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Categories & Longevity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Category Distribution (Filtered Custom Categories) -->
        <div class="glass-panel p-5 sm:p-6 rounded-xl border border-white/[0.08]">
            <h3 class="font-serif text-lg text-white font-medium mb-4 pb-2 border-b border-white/[0.06]">
                Kategori Rak
            </h3>
            <div class="space-y-2.5">
                @php
                    $displayCategories = [
                        'Signature Scent',
                        'Niche Royalty',
                        'Daily Driver',
                        'Summer Freshies',
                        'Warm Gourmands',
                        'Evening & Date Night',
                        'Decant / Travel'
                    ];
                @endphp

                @foreach($displayCategories as $catName)
                    @php
                        $count = $categories[$catName] ?? 0;
                    @endphp
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-black/30 border border-white/[0.04]">
                        <span class="text-xs text-zinc-300">{{ $catName }}</span>
                        <span class="text-xs text-zinc-400 bg-white/[0.04] px-2 py-0.5 rounded border border-white/10">
                            {{ $count }} Botol
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Longevity Performance -->
        <div class="glass-panel p-5 sm:p-6 rounded-xl border border-white/[0.08]">
            <h3 class="font-serif text-lg text-white font-medium mb-4 pb-2 border-b border-white/[0.06]">
                Ketahanan (Longevity)
            </h3>
            <div class="space-y-2.5">
                @foreach($longevities as $name => $count)
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-black/30 border border-white/[0.04]">
                        <span class="text-xs text-zinc-300">{{ $name }}</span>
                        <span class="text-xs text-zinc-400 bg-white/[0.04] px-2 py-0.5 rounded border border-white/10">
                            {{ $count }} Botol
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Fragrance Math Note -->
            <div class="mt-5 p-3.5 rounded-lg bg-white/[0.03] border border-white/[0.06] text-xs text-zinc-400 leading-relaxed">
                Koleksi Anda memiliki sisa volume <strong>{{ number_format($totalMl) }} mL</strong> (~{{ number_format($totalMl * 11) }} semprotan). Dengan 8 semprotan per hari, koleksi ini cukup untuk sekitar <strong>{{ number_format(($totalMl * 11) / (8 * 365), 1) }} tahun</strong> pemakaian.
            </div>
        </div>

    </div>

    <!-- Compliments Section (Parfum Peraih Pujian) -->
    <div class="glass-panel p-5 sm:p-6 rounded-xl border border-white/[0.08]">
        <h3 class="font-serif text-lg text-white font-medium mb-4 pb-2 border-b border-white/[0.06]">
            Daftar Parfum yang Mendapat Pujian
        </h3>
        <div class="space-y-2.5">
            @forelse($complimentedPerfumes ?? [] as $item)
                <div class="flex items-center justify-between p-3 rounded-lg bg-black/30 border border-white/[0.04]">
                    <div class="flex flex-col">
                    <!-- Brand di atas dengan gaya uppercase tipis -->
                    <span class="text-[10px] uppercase tracking-wider text-zinc-400">
                        {{ $item->brand ?? 'Atelier Collection' }}
                    </span>
                    
                    <!-- Nama Parfum di bawah dengan ukuran serif yang proporsional -->
                    <span class="font-serif text-sm sm:text-base text-zinc-100 font-normal mt-0.5">
                        {{ $item->perfume_name }}
                    </span>
                </div>
                    <span class="text-xs text-zinc-400 font-sans">
                        {{ $item->total_compliments }} Pujian
                    </span>
                </div>
            @empty
                <div class="text-xs text-zinc-400 text-center py-6 italic">
                    Belum ada data catatan pujian yang tercatat pada log SOTD Anda.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection