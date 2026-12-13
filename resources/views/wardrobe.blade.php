@extends('layouts.app')

@section('title', 'Koleksi Wardrobe | Atelier Du Parfum')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 pb-6 border-b border-white/[0.08]">
        <div>
            <div class="text-[11px] font-medium uppercase tracking-[0.2em] text-zinc-400 mb-1.5">
                Inventaris Parfum Pribadi
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-light text-white tracking-tight">
                My Fragrance <span class="italic font-light text-zinc-400">Wardrobe</span>
            </h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-xl font-light leading-relaxed">
                Koleksi parfum Anda. Pantau sisa volume, klasifikasi musim, dan catatan piramida aroma.
            </p>
        </div>

        <!-- Add Perfume CTA Button -->
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('modal-add-perfume').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Tambah Botol Baru
            </button>
        </div>
    </div>

    <!-- Filter & Search Controls Bar -->
    <div class="glass-panel p-4 sm:p-5 rounded-xl mb-6">
        <form method="GET" action="{{ route('wardrobe') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5">
            
            <!-- Search -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Cari Koleksi</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama parfum, brand, notes, accords..." class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-500">
                    @if(request('search'))
                        <a href="{{ route('wardrobe', request()->except('search')) }}" class="absolute right-3 top-2 text-zinc-500 hover:text-zinc-300 text-xs" title="Hapus pencarian">&times;</a>
                    @endif
                </div>
            </div>

           <!-- Category Filter -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Kategori</label>
                <select name="category" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                    <option value="all">Semua Kategori</option>
                    
                    <!-- Menampilkan semua kategori termasuk Signature Scent secara normal -->
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach

                    <!-- Opsi khusus untuk Koleksi Utama / Favorit -->
                    <option value="is_favorite" {{ request('category') == 'is_favorite' ? 'selected' : '' }}>
                        ★ Koleksi Favorit
                    </option>
                </select>
            </div>

            <!-- Season -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Musim / Cuaca</label>
                <select name="season" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                    <option value="all">Semua Musim</option>
                    <option value="All Season" {{ request('season') == 'All Season' ? 'selected' : '' }}>Sepanjang Musim (All Season)</option>
                    <option value="Panas terik / Cerah" {{ request('season') == 'Panas terik / Cerah' ? 'selected' : '' }}>Panas terik / Cerah</option>
                    <option value="Dingin / Hujan" {{ request('season') == 'Dingin / Hujan' ? 'selected' : '' }}>Dingin / Hujan</option>
                </select>
            </div>

            <!-- Concentration -->
            <div>
                <label class="block text-xs font-medium text-zinc-400 uppercase tracking-wider mb-1">Konsentrasi</label>
                <select name="concentration" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                    <option value="all">Semua Konsentrasi</option>
                    @foreach($concentrations as $con)
                        <option value="{{ $con }}" {{ request('concentration') == $con ? 'selected' : '' }}>
                            {{ $con }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sorting -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Urutkan</label>
                <select name="sort" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                    <option value="brand_asc" {{ request('sort', 'brand_asc') == 'brand_asc' ? 'selected' : '' }}>Brand (A – Z)</option>
                    <option value="brand_desc" {{ request('sort') == 'brand_desc' ? 'selected' : '' }}>Brand (Z – A)</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama Parfum (A – Z)</option>
                    <option value="rating_desc" {{ request('sort') == 'rating_desc' ? 'selected' : '' }}>Rating Tertinggi (★)</option>
                    <option value="remaining_asc" {{ request('sort') == 'remaining_asc' ? 'selected' : '' }}>Sisa Terendah (Hampir Habis)</option>
                    <option value="remaining_desc" {{ request('sort') == 'remaining_desc' ? 'selected' : '' }}>Sisa Terbanyak (Penuh)</option>
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Active Filters Pill Bar -->
    @php
        $hasActiveFilter = request()->filled('search') 
            || (request()->filled('category') && request('category') !== 'all') 
            || (request()->filled('season') && request('season') !== 'all') 
            || (request()->filled('concentration') && request('concentration') !== 'all')
            || (request()->filled('sort') && request('sort') !== 'brand_asc');
    @endphp

    @if($hasActiveFilter)
        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-6 p-3 rounded-xl bg-black/40 border border-white/[0.06] text-xs">
            <div class="flex flex-wrap items-center gap-1.5 text-zinc-400">
                <span class="text-[10px] uppercase tracking-wider font-medium text-zinc-500">Filter Aktif:</span>

                @if(request()->filled('search'))
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700 text-[11px]">
                        Cari: "{{ request('search') }}"
                        <a href="{{ route('wardrobe', request()->except('search')) }}" class="hover:text-white text-zinc-400">&times;</a>
                    </span>
                @endif

                @if(request()->filled('category') && request('category') !== 'all')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-500/20 text-teal-300 border border-teal-500/30 text-[11px] font-medium">
                        Kategori: {{ request('category') === 'is_favorite' ? '★ Koleksi Favorit' : request('category') }}
                        <a href="{{ route('wardrobe', request()->except('category')) }}" class="hover:text-white text-teal-200">&times;</a>
                    </span>
                @endif

                @if(request()->filled('season') && request('season') !== 'all')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700 text-[11px]">
                        Musim: {{ request('season') }}
                        <a href="{{ route('wardrobe', request()->except('season')) }}" class="hover:text-white text-zinc-400">&times;</a>
                    </span>
                @endif

                @if(request()->filled('concentration') && request('concentration') !== 'all')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700 text-[11px]">
                        {{ request('concentration') }}
                        <a href="{{ route('wardrobe', request()->except('concentration')) }}" class="hover:text-white text-zinc-400">&times;</a>
                    </span>
                @endif

                @if(request()->filled('sort') && request('sort') !== 'brand_asc')
                    @php
                        $sortLabels = [
                            'brand_desc' => 'Brand (Z-A)',
                            'name_asc' => 'Nama (A-Z)',
                            'rating_desc' => 'Rating Tertinggi',
                            'remaining_asc' => 'Sisa Terendah',
                            'remaining_desc' => 'Sisa Terbanyak',
                            'latest' => 'Terbaru',
                        ];
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700 text-[11px]">
                        Urutan: {{ $sortLabels[request('sort')] ?? request('sort') }}
                        <a href="{{ route('wardrobe', request()->except('sort')) }}" class="hover:text-white text-zinc-400">&times;</a>
                    </span>
                @endif

                <span class="text-zinc-500 text-[11px] ml-1">({{ $perfumes->count() }} flacon ditemukan)</span>
            </div>

            <a href="{{ route('wardrobe') }}" class="text-zinc-400 hover:text-white underline text-[11px] transition-colors">
                Reset Semua Filter
            </a>
        </div>
    @endif

    <!-- Perfumes Grid -->
    @if($perfumes->isEmpty())
        <div class="glass-panel p-12 text-center rounded-xl border border-dashed border-zinc-800">
            <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-white/[0.04] flex items-center justify-center text-zinc-400">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <h3 class="font-serif text-xl text-zinc-200 font-light">Tidak ada flacon yang cocok</h3>
            <p class="text-xs text-zinc-400 mt-1 max-w-sm mx-auto">
                Sesuaikan kata kunci pencarian atau reset filter untuk menampilkan kembali seluruh koleksi.
            </p>
            <a href="{{ route('wardrobe') }}" class="inline-block mt-3 text-xs text-zinc-300 underline font-medium">Reset Filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($perfumes as $perfume)
                @php
                    $isEmpty = $perfume->remaining_ml <= 0;
                    $fillPercent = $perfume->size_ml > 0 ? round(($perfume->remaining_ml / $perfume->size_ml) * 100) : ($isEmpty ? 0 : 100);
                @endphp
                <div class="glass-panel glass-panel-hover rounded-xl overflow-hidden flex flex-col group border border-white/[0.08]">
                        
                    <!-- Flacon Image Presentation -->
                    <a href="{{ route('wardrobe.show', $perfume) }}" class="relative h-64 sm:h-72 w-full flex items-center justify-center overflow-hidden bg-[#101115] block">
                        <div class="w-full h-full p-4 pb-12 flex items-center justify-center">
                            <img src="{{ asset($perfume->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $perfume->name }}" class="max-h-full max-w-full object-contain filter drop-shadow-md transition-all {{ $isEmpty ? 'blur-[1.5px] opacity-65 grayscale-[60%]' : '' }}">
                        </div>

                        @if($isEmpty)
                            <div class="absolute inset-0 flex items-center justify-center pb-8 z-20 pointer-events-none">
                                <span class="px-5 py-1.5 rounded-full bg-black/80 border border-rose-500/50 text-rose-300 text-xs sm:text-sm font-semibold uppercase tracking-[0.25em] shadow-xl backdrop-blur-md">
                                    HABIS
                                </span>
                            </div>
                        @endif
                        
                        <!-- Top Badges -->
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium uppercase tracking-wider bg-black/75 backdrop-blur-md text-zinc-300 border border-white/10">
                                {{ $perfume->concentration }}
                            </span>
                            @if($perfume->is_favorite)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-white/15 text-white font-medium border border-white/20">
                                    ★ Favorit
                                </span>
                            @endif
                        </div>

                        <!-- Rating Badge -->
                        <div class="absolute top-3 right-3 px-2 py-0.5 rounded-full text-[11px] font-medium bg-black/75 backdrop-blur-md text-zinc-200 border border-white/10 flex items-center gap-1 z-10">
                            <span class="text-teal-400 text-xs">★</span>
                            <span>{{ number_format($perfume->rating, 1) }}</span>
                        </div>

                        <!-- Remaining ML Bar Overlay -->
                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/95 via-black/70 to-transparent p-3 pt-5 z-10">
                            <div class="flex items-center justify-between text-[11px] mb-1 font-light {{ $isEmpty ? 'text-rose-300' : 'text-zinc-300' }}">
                                <span>Volume Sisa:</span>
                                <span>
                                    {{ $perfume->remaining_ml }} / {{ $perfume->size_ml }} mL
                                    <span class="{{ $isEmpty ? 'text-rose-400 font-medium' : 'text-zinc-400' }}">({{ $isEmpty ? 'Habis' : $fillPercent.'%' }})</span>
                                </span>
                            </div>
                            <div class="w-full bg-zinc-800/80 rounded-full h-1 overflow-hidden">
                                <div class="{{ $isEmpty ? 'bg-rose-500' : 'bg-zinc-300' }} h-1 rounded-full transition-all duration-500" style="width: {{ max(0, $fillPercent) }}%"></div>
                            </div>
                        </div>
                    </a>

                    <!-- Card Body -->
                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <!-- Brand & Year -->
                            <div class="flex items-center justify-between text-[11px] text-zinc-400 uppercase tracking-widest font-medium mb-1">
                                <span>{{ $perfume->brand }}</span>
                                @if($perfume->year_released)
                                    <span class="text-zinc-500 font-mono text-[10px]">{{ $perfume->year_released }}</span>
                                @endif
                            </div>

                            <!-- Name (Clickable) -->
                            <h3 class="font-serif text-xl sm:text-2xl font-light text-white group-hover:text-teal-300 transition-colors">
                                <a href="{{ route('wardrobe.show', $perfume) }}">
                                    {{ $perfume->name }}
                                </a>
                            </h3>

                            <!-- Tampilan Badge Kategori Rapi (Bisa Diklik untuk Filter Cepat) -->
                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                @php
                                    $cats = $perfume->category;
                                    if (is_string($cats)) {
                                        $decoded = json_decode($cats, true);
                                        $cats = is_array($decoded) ? $decoded : explode(',', $cats);
                                    }
                                    $cats = is_array($cats) ? array_filter($cats) : [];
                                @endphp

                                @forelse($cats as $c)
                                    @php
                                        $catName = trim($c);
                                        $isActiveCat = request('category') === $catName;
                                        $catUrl = $isActiveCat 
                                            ? route('wardrobe', request()->except('category'))
                                            : route('wardrobe', array_merge(request()->query(), ['category' => $catName]));
                                    @endphp
                                    <a href="{{ $catUrl }}" 
                                       title="{{ $isActiveCat ? 'Hapus filter kategori ' . $catName : 'Filter koleksi: ' . $catName }}"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-medium transition-all shadow-sm {{ $isActiveCat ? 'bg-teal-400 text-zinc-950 font-semibold ring-1 ring-teal-300 shadow-teal-500/20' : 'bg-teal-500/10 text-teal-300 hover:bg-teal-500/20 hover:text-teal-100 border border-teal-500/20 hover:border-teal-500/40' }}">
                                        <span>{{ $catName }}</span>
                                        @if($isActiveCat)
                                            <span class="text-[9px] leading-none opacity-70">&times;</span>
                                        @endif
                                    </a>
                                @empty
                                    <span class="text-[10px] text-zinc-500 italic">Tanpa Kategori</span>
                                @endforelse

                                <span class="text-[10px] text-zinc-500 ml-0.5">&bull; {{ $perfume->season }}</span>
                            </div>

                            <!-- Fragrantica Main Accords Bar Preview -->
                            @php
                                $cardAccords = array_slice(\App\Support\FragranceHelper::getAccords($perfume), 0, 4);
                            @endphp
                            <div class="mt-3.5 space-y-1">
                                <div class="flex items-center justify-between text-[9px] uppercase tracking-wider text-zinc-400 font-semibold">
                                    <span>Main Accords</span>
                                </div>
                                <div class="space-y-1">
                                    @foreach($cardAccords as $acc)
                                        <div class="h-4 rounded flex items-center px-2 text-[9px] font-medium shadow-xs"
                                             style="width: {{ max($acc['width'], 45) }}%; background-color: {{ $acc['color'] }}; color: {{ $acc['textColor'] }};">
                                            <span class="truncate">{{ $acc['name'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Longevity & Sillage -->
                            <div class="grid grid-cols-2 gap-2 mt-4 text-[11px] bg-black/30 p-2.5 rounded-lg border border-white/[0.04]">
                                <div>
                                    <span class="text-zinc-400 block text-[9px] uppercase tracking-wider">Ketahanan:</span>
                                    <span class="text-zinc-300 font-medium">{{ $perfume->longevity }}</span>
                                </div>
                                <div>
                                    <span class="text-zinc-400 block text-[9px] uppercase tracking-wider">Sillage:</span>
                                    <span class="text-zinc-300 font-medium">{{ $perfume->sillage }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions (Diperbaiki: Mengirim Objek ID Aman) -->
                        <div class="flex items-center gap-1.5 mt-5 pt-3 border-t border-white/[0.06]">
                            <button type="button" 
                                    onclick="openEditPerfumeById({{ $perfume->id }})"
                                    class="py-2 px-3 rounded-lg text-xs font-medium text-zinc-300 hover:text-white bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] transition-colors flex items-center gap-1.5" 
                                    title="Edit Detail Parfum">
                                <svg class="w-3.5 h-3.5 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                <span>Edit</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

<!-- Modal: Add New Perfume -->
<div id="modal-add-perfume" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden overflow-y-auto">
    <div class="glass-panel w-full max-w-2xl rounded-2xl border border-white/15 p-6 sm:p-8 max-h-[90vh] overflow-y-auto shadow-2xl bg-[#14151a]">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-white/[0.08]">
            <div>
                <h2 class="font-serif text-2xl text-white font-light">Tambah Parfum Baru</h2>
                <p class="text-xs text-zinc-400">Catat parfum baru ke dalam wardrobe Anda</p>
            </div>
            <button onclick="document.getElementById('modal-add-perfume').classList.add('hidden')" class="text-zinc-400 hover:text-white text-2xl">&times;</button>
        </div>

        <form method="POST" action="{{ route('wardrobe.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if(request('from_wishlist'))
                <input type="hidden" name="from_wishlist" value="{{ request('from_wishlist') }}">
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Nama Parfum *</label>
                    <input type="text" name="name" required placeholder="Contoh: Layton Exclusif" value="{{ request('prefill_name', old('name')) }}" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Perfume House (Brand) *</label>
                    <input type="text" name="brand" required placeholder="Contoh: Parfums de Marly" value="{{ request('prefill_brand', old('brand')) }}" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Konsentrasi *</label>
                    <select name="concentration" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                        <option value="Extrait de Parfum">Extrait de Parfum</option>
                        <option value="Eau de Parfum" selected>Eau de Parfum</option>
                        <option value="Eau de Toilette">Eau de Toilette</option>
                        <option value="Parfum Cologne">Parfum Cologne</option>
                    </select>
                </div>
                <!-- Pilihan Multi-Kategori -->
                <div class="col-span-full">
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-2">
                        Kategori (Pilih Satu atau Lebih) *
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
                                    class="add-category-checkbox rounded border-zinc-700 bg-zinc-900 text-teal-500 focus:ring-0 focus:ring-offset-0 w-3.5 h-3.5 mr-2">
                                <span class="text-xs text-zinc-300 group-hover:text-white transition-colors">
                                    {{ $catOption }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Musim *</label>
                    <select id="add-season" name="season" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="All Season">Sepanjang Tahun (All Season)</option>
                        <option value="Panas terik / Cerah">Panas terik / Cerah</option>
                        <option value="Dingin / Hujan">Dingin / Hujan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ukuran (mL) *</label>
                    <input type="number" name="size_ml" value="100" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sisa (mL) *</label>
                    <input type="number" name="remaining_ml" value="95" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Rating (1-5) *</label>
                    <input type="number" step="0.01" name="rating" value="{{ old('rating', '4.8') }}" min="1" max="5" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Harga Beli (Rp)</label>
                    <input type="number" name="price_paid" placeholder="2500000" value="{{ request('prefill_price_paid', old('price_paid')) }}" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                </div>
            </div>

            <!-- Notes Pyramid -->
            <div class="p-4 rounded-xl bg-black/40 border border-white/[0.06] space-y-3">
                <div class="text-xs font-medium text-zinc-200 uppercase tracking-wider">Piramida Notes</div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Top Notes (Pisahkan dengan koma)</label>
                    <input type="text" name="top_notes" placeholder="Bergamot, Lemon, Pink Pepper" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Heart / Middle Notes</label>
                    <input type="text" name="heart_notes" placeholder="Cardamom, Lavender, Iris" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Base Notes</label>
                    <input type="text" name="base_notes" placeholder="Vanilla Bourbon, Amber, Sandalwood, Oud" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div class="pt-2 border-t border-white/[0.06]">
                    <label class="block text-[11px] text-zinc-400 mb-1">
                        Main Accords (Opsional, pisahkan koma urut dari paling dominan - Contoh: <span class="text-teal-400 font-mono">sweet, vanilla, fruity, amber</span>)
                    </label>
                    <input type="text" name="main_accords" placeholder="Contoh: citrus, aromatic, marine, woody, fresh spicy" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                    <p class="text-[10px] text-zinc-500 mt-1">Kosongkan jika ingin sistem menghitung main accords otomatis dari notes & kategori.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ketahanan *</label>
                    <select name="longevity" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                        <option value="Beast Mode (12h+)">Beast Mode (12 jam+)</option>
                        <option value="Long Lasting (8-10h)" selected>Long Lasting (8-10 jam)</option>
                        <option value="Moderate (5-7h)">Moderate (5-7 jam)</option>
                        <option value="Intimate (3-4h)">Intimate (3-4 jam)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sillage *</label>
                    <select name="sillage" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                        <option value="Heavy">Heavy (Radius 2+ meter)</option>
                        <option value="Strong" selected>Strong (Radius 1-2 meter)</option>
                        <option value="Moderate">Moderate (Radius setengah meter)</option>
                        <option value="Intimate">Intimate (Skin scent)</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Perfumer (Nose)</label>
                    <input type="text" id="add_perfumer" name="perfumer" placeholder="Contoh: Nhimchim Obo" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Tahun Rilis</label>
                    <input type="number" id="add_year_released" name="year_released" placeholder="2024" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Batch Code</label>
                    <input type="text" id="add_batch_code" name="batch_code" placeholder="FAX-ND-01" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <!-- Image Upload for Tambah -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.06] space-y-2.5">
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider">Foto Parfum</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-20 rounded-xl bg-[#101115] border border-white/10 p-1.5 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <img id="add_image_preview" src="/images/hero-perfume.jpg" alt="Preview" class="max-h-full max-w-full object-contain filter drop-shadow-md">
                    </div>
                    <div class="flex-grow space-y-2">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="document.getElementById('add_image_file').click()" class="cursor-pointer relative z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <span>Upload Foto Parfum</span>
                            </button>
                            <span id="add_image_filename" class="text-[11px] text-zinc-400 truncate max-w-[200px]">Opsional (Bisa pakai default)</span>
                        </div>
                        <input type="file" id="add_image_file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp,image/gif" class="sr-only">
                        <input type="text" name="image_url" placeholder="Atau ketik URL/Path gambar (Opsional)" value="{{ request('prefill_image_url', old('image_url')) }}" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Catatan / Kesan</label>
                <textarea name="description" rows="2" placeholder="Catatan karakter aroma di kulit Anda..." class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">{{ request('prefill_reason', old('description')) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_favorite" id="is_favorite" value="1" class="rounded border-zinc-700 bg-zinc-900 text-zinc-100 focus:ring-0">
                <label for="is_favorite" class="text-xs text-zinc-300 font-medium">Tandai sebagai Koleksi Favorit</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/[0.08]">
                <button type="button" onclick="document.getElementById('modal-add-perfume').classList.add('hidden')" class="px-4 py-2 rounded-lg text-xs text-zinc-400 hover:text-white">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
                    Simpan Flacon
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Perfume Detail & Fragrantica Olfactory Pyramid Visualizer -->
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
                    <input type="text" id="edit-name" name="name" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Perfume House (Brand) *</label>
                    <input type="text" id="edit-brand" name="brand" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Konsentrasi *</label>
                    <select id="edit-concentration" name="concentration" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="Extrait de Parfum">Extrait de Parfum</option>
                        <option value="Pure Parfum">Pure Parfum</option>
                        <option value="Eau de Parfum">Eau de Parfum</option>
                        <option value="Eau de Toilette">Eau de Toilette</option>
                        <option value="Parfum Cologne">Parfum Cologne</option>
                        <option value="Elixir">Elixir</option>
                    </select>
                </div>
                <!-- Multi-Category Selection Chips -->
                <div class="col-span-full">
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-2">
                        Kategori (Pilih Satu atau Lebih) *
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
                    <select id="edit-season" name="season" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="All Season">Sepanjang Tahun (All Season)</option>
                        <option value="Panas terik / Cerah">Panas terik / Cerah</option>
                        <option value="Dingin / Hujan">Dingin / Hujan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ukuran (mL) *</label>
                    <input type="number" id="edit-size_ml" name="size_ml" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sisa (mL) *</label>
                    <input type="number" id="edit-remaining_ml" name="remaining_ml" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Rating (1-5) *</label>
                    <input type="number" step="0.01" min="1" max="5" id="edit-rating" name="rating" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Harga Beli (Rp)</label>
                    <input type="number" id="edit-price_paid" name="price_paid" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <!-- Notes Pyramid Editing -->
            <div class="p-4 rounded-xl bg-black/40 border border-white/[0.06] space-y-3">
                <div class="text-xs font-medium text-teal-400 uppercase tracking-wider flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 22 22 22"/></svg>
                    Piramida Notes (Fragrance Composition)
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Top Notes (Pisahkan dengan koma)</label>
                    <input type="text" id="edit-top_notes" name="top_notes" placeholder="Contoh: Cardamom, Mandarin, Bergamot" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Heart / Middle Notes</label>
                    <input type="text" id="edit-heart_notes" name="heart_notes" placeholder="Contoh: Coffee, Dates, Honey, Hazelnut, Cinnamon" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] text-zinc-400 mb-1">Base Notes</label>
                    <input type="text" id="edit-base_notes" name="base_notes" placeholder="Contoh: Caramel, Vanilla, Amber, Sandalwood" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
                <div class="pt-2 border-t border-white/[0.06]">
                    <label class="block text-[11px] text-zinc-400 mb-1">
                        Main Accords (Urutan dari paling dominan - Contoh: <span class="text-teal-400 font-mono">sweet, vanilla, fruity, amber</span>)
                    </label>
                    <input type="text" id="edit-main_accords" name="main_accords" placeholder="Contoh: citrus, aromatic, marine, woody, fresh spicy" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Ketahanan (Longevity) *</label>
                    <select id="edit-longevity" name="longevity" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                        <option value="Eternal (12h+)">Eternal (12 jam+)</option>
                        <option value="Long Lasting (8-10h)">Long Lasting (8-10 jam)</option>
                        <option value="Moderate (5-7h)">Moderate (5-7 jam)</option>
                        <option value="Intimate (3-4h)">Intimate (3-4 jam)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Sillage / Proyeksi *</label>
                    <select id="edit-sillage" name="sillage" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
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
                    <input type="text" id="edit-perfumer" name="perfumer" placeholder="Contoh: Nhimchim Obo" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Tahun Rilis</label>
                    <input type="number" id="edit-year_released" name="year_released" placeholder="2024" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Batch Code</label>
                    <input type="text" id="edit-batch_code" name="batch_code" placeholder="FAX-ND-01" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <!-- Image Upload & Preview for Edit -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.06] space-y-2.5">
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider">Foto Parfum</label>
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
                <textarea id="edit-description" name="description" rows="2" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 focus:outline-none focus:border-teal-500"></textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_favorite" id="edit-is_favorite" value="1" class="rounded border-zinc-700 bg-zinc-900 text-teal-500 focus:ring-0">
                <label for="edit-is_favorite" class="text-xs text-zinc-300 font-medium cursor-pointer">Tandai sebagai Koleksi Favorit</label>
            </div>

            <!-- Footer: Delete + Cancel + Save -->
            <div class="flex items-center justify-between pt-4 border-t border-white/[0.08]">
                <button type="button" onclick="confirmDeletePerfume()" class="px-3.5 py-2 rounded-lg text-xs font-medium text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-rose-500/20 transition-all flex items-center gap-1.5">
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
@endsection

@push('scripts')
<script>
    const NOTE_THUMBNAILS = {
        cardamom: 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=120&auto=format&fit=crop&q=80',
        bergamot: 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80',
        mandarin: 'https://images.unsplash.com/photo-1557800636-894a64c1696f?w=120&auto=format&fit=crop&q=80',
        lemon: 'https://images.unsplash.com/photo-1533038590840-1cde6e668a91?w=120&auto=format&fit=crop&q=80',
        coffee: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=120&auto=format&fit=crop&q=80',
        dates: 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=120&auto=format&fit=crop&q=80',
        honey: 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=120&auto=format&fit=crop&q=80',
        hazelnut: 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=120&auto=format&fit=crop&q=80',
        cinnamon: 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=120&auto=format&fit=crop&q=80',
        caramel: 'https://images.unsplash.com/photo-1582293041079-7814c2f12063?w=120&auto=format&fit=crop&q=80',
        vanilla: 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=120&auto=format&fit=crop&q=80',
        amber: 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80',
        sandalwood: 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
        wood: 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
        ebony: 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
        tea: 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?w=120&auto=format&fit=crop&q=80',
        marine: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=120&auto=format&fit=crop&q=80',
        rose: 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=120&auto=format&fit=crop&q=80',
        iris: 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=120&auto=format&fit=crop&q=80',
        oud: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=120&auto=format&fit=crop&q=80',
        leather: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=120&auto=format&fit=crop&q=80',
    };

    function getThumb(note) {
        const n = (note || '').toLowerCase();
        for (const [key, url] of Object.entries(NOTE_THUMBNAILS)) {
            if (n.includes(key)) return url;
        }
        return 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80';
    }

    function cleanNote(note) {
        return (note || '').toLowerCase().trim().replace(/[^a-z0-9_-]/g, '_');
    }

    function renderPyramidTier(containerId, notesString) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        const notes = (notesString || '').split(',').map(s => s.trim()).filter(Boolean);
        if (notes.length === 0) {
            container.innerHTML = '<span class="text-xs text-zinc-500 italic">Tidak terinci</span>';
            return;
        }
        notes.forEach(note => {
            const el = document.createElement('div');
            el.className = 'flex flex-col items-center group cursor-pointer';
            el.innerHTML = `
                <div class="w-13 h-13 rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-teal-400 transition-all p-1 flex items-center justify-center shadow-md">
                    <img src="/images/notes/${cleanNote(note)}.jpg" onerror="this.onerror=null; this.src='${getThumb(note)}';" alt="${note}" class="w-full h-full object-cover rounded-lg">
                </div>
                <span class="text-[10px] text-zinc-300 font-light mt-1 max-w-[70px] truncate text-center group-hover:text-white transition-colors">${note}</span>
            `;
            container.appendChild(el);
        });
    }

    function openPerfumeDetail(perfume, accords, emotions, seasonality) {
        document.getElementById('detail-name').innerText = perfume.name || '';
        document.getElementById('detail-brand-badge').innerText = perfume.brand || '';
        document.getElementById('detail-brand-name').innerText = perfume.brand || '';
        document.getElementById('detail-category').innerText = `${perfume.concentration} • ${perfume.season}`;
        document.getElementById('detail-concentration-badge').innerText = perfume.concentration;
        document.getElementById('detail-remaining').innerText = `${perfume.remaining_ml}/${perfume.size_ml}`;
        document.getElementById('detail-img').src = perfume.image_url || '/images/hero-perfume.jpg';
        document.getElementById('detail-perfumer').innerText = perfume.perfumer || '-';
        document.getElementById('detail-batch').innerText = perfume.batch_code || '-';
        document.getElementById('detail-longevity').innerText = perfume.longevity || '-';
        document.getElementById('detail-sillage').innerText = perfume.sillage || '-';
        document.getElementById('detail-sotd-link').href = `{{ route('sotd') }}?perfume_id=${perfume.id}`;
        document.getElementById('detail-full-link').href = `/wardrobe/${perfume.id}`;

        // Render Accords
        const accordsContainer = document.getElementById('detail-accords-container');
        accordsContainer.innerHTML = '';
        if (accords && accords.length > 0) {
            accords.forEach(acc => {
                const bar = document.createElement('div');
                bar.className = 'flex items-center text-xs';
                bar.innerHTML = `
                    <div class="h-6 rounded flex items-center justify-center font-medium text-[11px] px-2.5 shadow-sm transition-all duration-300"
                         style="width: ${acc.width}%; background-color: ${acc.color}; color: ${acc.textColor};">
                        <span class="tracking-wide">${acc.name}</span>
                    </div>
                `;
                accordsContainer.appendChild(bar);
            });
        }

        // Render Emotions
        if (emotions) {
            document.getElementById('detail-em-love').style.width = `${emotions.love?.pct || 70}%`;
            document.getElementById('detail-em-like').style.width = `${emotions.like?.pct || 20}%`;
            document.getElementById('detail-em-ok').style.width = `${emotions.ok?.pct || 10}%`;
            document.getElementById('detail-em-dislike').style.width = `${emotions.dislike?.pct || 5}%`;
            document.getElementById('detail-em-hate').style.width = `${emotions.hate?.pct || 2}%`;
        }

        // Render Seasonality
        if (seasonality) {
            document.getElementById('detail-sz-panas-terik').style.width = `${seasonality.panas_terik || 50}%`;
            document.getElementById('detail-sz-dingin').style.width = `${seasonality.dingin || 50}%`;
            document.getElementById('detail-sz-day').style.width = `${seasonality.day || 50}%`;
            document.getElementById('detail-sz-night').style.width = `${seasonality.night || 50}%`;
        }

        // Render 3-Tier Pyramid with Photo Thumbnails
        renderPyramidTier('detail-top-pyramid', perfume.top_notes);
        renderPyramidTier('detail-heart-pyramid', perfume.heart_notes);
        renderPyramidTier('detail-base-pyramid', perfume.base_notes);

        window.currentActivePerfume = perfume;
        document.getElementById('modal-perfume-detail').classList.remove('hidden');
    }

    const PERFUMES_MAP = @json($perfumes->keyBy('id'));

    function openEditPerfumeById(id) {
        const perfume = PERFUMES_MAP[id];
        if (perfume) {
            openEditPerfumeModal(perfume);
        }
    }

    function openCurrentEditModal() {
        if (window.currentActivePerfume) {
            openEditPerfumeModal(window.currentActivePerfume);
        }
    }

    function setSelectValue(elementId, value) {
        const el = document.getElementById(elementId);
        if (!el || value === undefined || value === null || value === '') return;
        const cleanVal = String(value).trim().toLowerCase();
        
        // 1. Coba exact match (case-insensitive & trimmed)
        for (let i = 0; i < el.options.length; i++) {
            if (el.options[i].value.trim().toLowerCase() === cleanVal) {
                el.selectedIndex = i;
                return;
            }
        }
        
        // 2. Coba partial/contains match
        for (let i = 0; i < el.options.length; i++) {
            const optVal = el.options[i].value.trim().toLowerCase();
            if (optVal && cleanVal && (optVal.includes(cleanVal) || cleanVal.includes(optVal))) {
                el.selectedIndex = i;
                return;
            }
        }

        // 3. Fallback: Tambahkan option baru jika belum terdaftar agar data lama tidak hilang
        const newOpt = new Option(value, value, true, true);
        el.add(newOpt);
    }

    // 1. Fungsi Membuka Modal Edit & Mengisi Semua Data Parfum yang Sudah Ada
    function openEditPerfumeModal(perfume) {
        if (!perfume) return;

        // 1. Set Action URL Form yang benar ke /wardrobe/perfumes/{id}
        const form = document.getElementById('form-edit-perfume');
        form.action = `/wardrobe/perfumes/${perfume.id}`;

        // 2. Isi Input Teks & Angka
        document.getElementById('edit-name').value = perfume.name || '';
        document.getElementById('edit-brand').value = perfume.brand || '';
        setSelectValue('edit-concentration', perfume.concentration || 'Eau de Parfum');
        
        document.getElementById('edit-size_ml').value = (perfume.size_ml !== null && perfume.size_ml !== undefined) ? perfume.size_ml : '';
        document.getElementById('edit-remaining_ml').value = (perfume.remaining_ml !== null && perfume.remaining_ml !== undefined) ? perfume.remaining_ml : '';
        
        // Pemetaan Musim yang Tersimpan
        setSelectValue('edit-season', perfume.season || 'All Season');

        setSelectValue('edit-longevity', perfume.longevity || 'Long Lasting (8-10h)');
        setSelectValue('edit-sillage', perfume.sillage || 'Moderate');
        
        document.getElementById('edit-rating').value = (perfume.rating !== null && perfume.rating !== undefined) ? perfume.rating : '';
        document.getElementById('edit-price_paid').value = (perfume.price_paid !== null && perfume.price_paid !== undefined) ? perfume.price_paid : '';
        
        // Notes & Accords
        document.getElementById('edit-top_notes').value = perfume.top_notes || '';
        document.getElementById('edit-heart_notes').value = perfume.heart_notes || '';
        document.getElementById('edit-base_notes').value = perfume.base_notes || '';
        
        const mainAccordsEl = document.getElementById('edit-main_accords');
        if (mainAccordsEl) mainAccordsEl.value = perfume.main_accords || '';

        const descEl = document.getElementById('edit-description');
        if (descEl) descEl.value = perfume.description || '';

        const perfumerEl = document.getElementById('edit-perfumer');
        if (perfumerEl) perfumerEl.value = perfume.perfumer || '';

        const yearEl = document.getElementById('edit-year_released');
        if (yearEl) yearEl.value = (perfume.year_released !== null && perfume.year_released !== undefined) ? perfume.year_released : '';

        const batchEl = document.getElementById('edit-batch_code');
        if (batchEl) batchEl.value = perfume.batch_code || '';

        // 3. Handling Checkbox Kategori / Multi-Select
        let selectedCategories = [];
        if (Array.isArray(perfume.categories_list) && perfume.categories_list.length > 0) {
            selectedCategories = perfume.categories_list;
        } else if (typeof perfume.category === 'string') {
            selectedCategories = perfume.category.replace(/[\[\]"']/g, '').split(/[•,]/).map(c => c.trim()).filter(Boolean);
        } else if (Array.isArray(perfume.category)) {
            selectedCategories = perfume.category;
        }

        const editCategoryBoxes = document.querySelectorAll('#modal-edit-perfume .edit-category-checkbox');
        editCategoryBoxes.forEach(cb => {
            cb.checked = selectedCategories.some(cat => cat.trim().toLowerCase() === cb.value.trim().toLowerCase());
        });

        // 4. Checkbox Favorite (Murni dari is_favorite)
        const isFav = perfume.is_favorite === true || perfume.is_favorite === 1 || perfume.is_favorite === '1' || perfume.is_favorite === 'true';
        const favCb = document.getElementById('edit-is_favorite');
        if (favCb) {
            favCb.checked = isFav;
        }

        // 5. Preview & Input Foto Saat Ini
        const fileInput = document.getElementById('edit_image_file');
        if (fileInput) fileInput.value = '';

        const filenameEl = document.getElementById('edit_image_filename');
        if (filenameEl) filenameEl.textContent = 'Foto saat ini tersimpan';

        const imgUrlInput = document.getElementById('edit_image_url');
        if (imgUrlInput) imgUrlInput.value = perfume.image_url || '';

        const imgPreview = document.getElementById('edit_image_preview');
        if (imgPreview) {
            const imgUrl = perfume.image_url || '';
            if (imgUrl) {
                imgPreview.src = (imgUrl.startsWith('http') || imgUrl.startsWith('/')) ? imgUrl : '/' + imgUrl;
            } else {
                imgPreview.src = '/images/hero-perfume.jpg';
            }
        }

        // Tampilkan Modal Edit
        document.getElementById('modal-edit-perfume').classList.remove('hidden');
    }

    // 2. Real-time Preview saat user memilih foto baru dari lokal
    document.getElementById('edit_image_file').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            document.getElementById('edit_image_filename').textContent = file.name;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('edit_image_preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            document.getElementById('edit_image_filename').textContent = 'Foto saat ini tersimpan';
        }
    });

    // 3. Fungsi Hapus Botol dari dalam Modal Edit
    function confirmDeletePerfume() {
        const form = document.getElementById('form-edit-perfume');
        const perfumeName = document.getElementById('edit-name').value;

        if (confirm(`Apakah Anda yakin ingin menghapus parfum "${perfumeName}" dari koleksi wardrobe?`)) {
            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = form.action;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            deleteForm.appendChild(csrfInput);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            deleteForm.appendChild(methodInput);

            document.body.appendChild(deleteForm);
            deleteForm.submit();
        }
    }

    // Image Upload Preview (Tambah)
    const addFileInp = document.getElementById('add_image_file');
    const addImgPrev = document.getElementById('add_image_preview');
    const addFileTxt = document.getElementById('add_image_filename');
    if (addFileInp) {
        addFileInp.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (addImgPrev) addImgPrev.src = URL.createObjectURL(file);
                if (addFileTxt) addFileTxt.textContent = file.name;
            }
        });
    }

    if (window.location.hash === '#tambah') {
        document.getElementById('modal-add-perfume').classList.remove('hidden');
    }

    // Auto-open modal when coming from wishlist "Sudah Beli" button
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('from_wishlist')) {
        document.getElementById('modal-add-perfume').classList.remove('hidden');

        // Pre-select concentration if provided
        const prefillConc = urlParams.get('prefill_concentration');
        if (prefillConc) {
            const concSelect = document.querySelector('#modal-add-perfume select[name="concentration"]');
            if (concSelect) {
                for (const opt of concSelect.options) {
                    if (opt.value === prefillConc) {
                        concSelect.value = prefillConc;
                        break;
                    }
                }
            }
        }

        // Pre-fill image preview if image_url provided
        const prefillImg = urlParams.get('prefill_image_url');
        if (prefillImg) {
            const addPreview = document.getElementById('add_image_preview');
            if (addPreview) {
                addPreview.src = prefillImg.startsWith('http') || prefillImg.startsWith('/') ? prefillImg : '/' + prefillImg;
            }
        }
    }
</script>
@endpush
