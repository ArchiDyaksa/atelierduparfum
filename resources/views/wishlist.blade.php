@extends('layouts.app')

@section('title', ($activeTab === 'backup' ? 'Backup Bottle' : 'Radar Wishlist') . ' | Atelier Du Parfum')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <!-- Menu Switcher: Wishlist & Backup Bottle -->
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('wishlist', ['tab' => 'wishlist']) }}"
           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 {{ $activeTab === 'wishlist' ? 'bg-amber-400 text-zinc-900 shadow-md shadow-amber-500/20' : 'bg-white/[0.04] border border-white/[0.1] text-zinc-400 hover:text-white hover:bg-white/[0.08]' }}">
            <span>Wishlist</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab === 'wishlist' ? 'bg-zinc-900/15 text-zinc-900' : 'bg-white/[0.08] text-zinc-300' }}">
                {{ $wishlistCount }}
            </span>
        </a>
        <a href="{{ route('wishlist', ['tab' => 'backup']) }}"
           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 {{ $activeTab === 'backup' ? 'bg-emerald-400 text-zinc-900 shadow-md shadow-emerald-500/20' : 'bg-white/[0.04] border border-white/[0.1] text-zinc-400 hover:text-white hover:bg-white/[0.08]' }}">
            <span>Backup Bottle</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab === 'backup' ? 'bg-zinc-900/15 text-zinc-900' : 'bg-white/[0.08] text-zinc-300' }}">
                {{ $backupCount }}
            </span>
        </a>
    </div>

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-white/[0.08]">
        <div>
            <div class="text-[11px] font-medium uppercase tracking-[0.2em] text-zinc-400 mb-1.5">
                {{ $activeTab === 'backup' ? 'Cadangan Koleksi Andalan' : 'Radar Pembelian Selanjutnya' }}
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-light text-white tracking-tight">
                @if($activeTab === 'backup')
                    Backup <span class="italic font-light text-zinc-400">Bottle</span>
                @else
                    Wishlist <span class="italic font-light text-zinc-400">Radar</span>
                @endif
            </h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-xl font-light leading-relaxed">
                @if($activeTab === 'backup')
                    Daftar botol cadangan untuk parfum favorit yang sudah Anda miliki agar stok andalan tetap aman sebelum habis atau discontinue.
                @else
                    Daftar target parfum yang ingin Anda coba lewat decant atau botol penuh. Minimalisir risiko blind buy dengan mencatat target notes.
                @endif
            </p>
        </div>

        <button onclick="document.getElementById('modal-add-wishlist').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            {{ $activeTab === 'backup' ? 'Tambah Backup Bottle' : 'Tambah Target Baru' }}
        </button>
    </div>

    <!-- Kartu Ringkasan Total Estimasi -->
    <div class="glass-panel p-4 sm:p-5 rounded-2xl border border-white/[0.08] bg-[#14151a] flex items-center justify-between">
        <div>
            <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-semibold block">
                {{ $activeTab === 'backup' ? 'Total Estimasi Backup Bottle' : 'Total Estimasi Radar Wishlist' }}
            </span>
            <h3 class="font-serif text-2xl text-white font-light mt-0.5">
                Rp {{ number_format($totalEstimatedPrice ?? 0, 0, ',', '.') }}
            </h3>
        </div>
        <div class="px-3 py-1.5 rounded-xl {{ $activeTab === 'backup' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-300' : 'bg-amber-500/10 border-amber-500/20 text-amber-300' }} border text-xs font-medium">
            {{ $wishlists->count() }} {{ $activeTab === 'backup' ? 'Backup Bottle' : 'Botol Impian' }}
        </div>
    </div>

    <!-- Filter & Pencarian Toolbar -->
    <div class="glass-panel p-4 sm:p-5 rounded-2xl border border-white/[0.08] bg-[#14151a]">
        <form method="GET" action="{{ route('wishlist') }}" class="grid grid-cols-1 sm:grid-cols-2 {{ $activeTab === 'backup' ? 'md:grid-cols-2' : 'md:grid-cols-3' }} gap-3.5">
            <input type="hidden" name="tab" value="{{ $activeTab }}">

            <!-- Search -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">
                    {{ $activeTab === 'backup' ? 'Cari Backup Bottle' : 'Cari Target' }}
                </label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama parfum, brand, notes..." class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3.5 py-2 text-xs text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-zinc-500">
                    @if(request('search'))
                        <a href="{{ route('wishlist', array_merge(request()->except('search'), ['tab' => $activeTab])) }}" class="absolute right-3 top-2 text-zinc-500 hover:text-zinc-300 text-xs" title="Hapus pencarian">&times;</a>
                    @endif
                </div>
            </div>

            @if($activeTab !== 'backup')
                <!-- Status Uji Filter -->
                <div>
                    <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Status Uji</label>
                    <select name="status" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                        <option value="all">Semua Status Uji</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Prioritas Filter -->
            <div>
                <label class="block text-[10px] font-medium text-zinc-400 uppercase tracking-wider mb-1">Prioritas</label>
                <select name="priority" onchange="this.form.submit()" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:outline-none focus:border-zinc-500">
                    <option value="all">Semua Prioritas</option>
                    @foreach($priorities as $pr)
                        <option value="{{ $pr }}" {{ request('priority') === $pr ? 'selected' : '' }}>
                            {{ $pr }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <!-- Active Filters Pill Bar -->
    @php
        $hasActiveFilter = request()->filled('search') 
            || ($activeTab !== 'backup' && request()->filled('status') && request('status') !== 'all') 
            || (request()->filled('priority') && request('priority') !== 'all');
    @endphp

    @if($hasActiveFilter)
        <div class="flex flex-wrap items-center justify-between gap-2.5 p-3 rounded-xl bg-black/40 border border-white/[0.06] text-xs">
            <div class="flex flex-wrap items-center gap-1.5 text-zinc-400">
                <span class="text-[10px] uppercase tracking-wider font-medium text-zinc-500">Filter Aktif:</span>

                @if(request()->filled('search'))
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700 text-[11px]">
                        Cari: "{{ request('search') }}"
                        <a href="{{ route('wishlist', array_merge(request()->except('search'), ['tab' => $activeTab])) }}" class="hover:text-white text-zinc-400">&times;</a>
                    </span>
                @endif

                @if($activeTab !== 'backup' && request()->filled('status') && request('status') !== 'all')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-200 border border-amber-500/30 text-[11px]">
                        Status: {{ request('status') }}
                        <a href="{{ route('wishlist', array_merge(request()->except('status'), ['tab' => $activeTab])) }}" class="hover:text-white text-amber-300">&times;</a>
                    </span>
                @endif

                @if(request()->filled('priority') && request('priority') !== 'all')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-500/15 text-rose-200 border border-rose-500/30 text-[11px]">
                        Prioritas: {{ request('priority') }}
                        <a href="{{ route('wishlist', array_merge(request()->except('priority'), ['tab' => $activeTab])) }}" class="hover:text-white text-rose-300">&times;</a>
                    </span>
                @endif
            </div>

            <a href="{{ route('wishlist', ['tab' => $activeTab]) }}" class="text-[11px] text-zinc-400 hover:text-white underline underline-offset-2">
                Reset Semua Filter
            </a>
        </div>
    @endif

    <!-- Wishlist Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($wishlists as $item)
            @php
                $priorityBadgeClass = match($item->priority) {
                    'Must Have (High)' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                    'Medium' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                    'Low / Curious' => 'bg-zinc-800/80 text-zinc-300 border-white/10',
                    default => 'bg-black/75 text-zinc-200 border-white/10',
                };

                $statusBadgeClass = match($item->status) {
                    'Backup Bottle' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30 font-medium',
                    'Approved' => 'bg-teal-500/20 text-teal-300 border-teal-500/30',
                    'Testing' => 'bg-sky-500/20 text-sky-300 border-sky-500/30',
                    'Ordered Sample' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                    default => 'bg-black/80 text-zinc-300 border-white/10',
                };
            @endphp

            <div class="glass-panel glass-panel-hover rounded-xl overflow-hidden flex flex-col border border-white/[0.08]">
                
                <div class="relative h-56 w-full p-4 flex items-center justify-center bg-[#101115] overflow-hidden">
                    <img src="{{ asset($item->image_url ?? '/images/hero-perfume.jpg') }}" alt="{{ $item->name }}" class="max-h-full max-w-full object-contain filter drop-shadow-md">
                    
                    <div class="absolute top-3 left-3 flex gap-1.5 flex-wrap">
                        <a href="{{ route('wishlist', request('priority') === $item->priority ? request()->except('priority') : array_merge(request()->query(), ['priority' => $item->priority])) }}" 
                           class="px-2.5 py-0.5 rounded-full text-[10px] font-medium uppercase tracking-wider backdrop-blur-md border transition-all hover:scale-105 {{ $priorityBadgeClass }}"
                           title="{{ request('priority') === $item->priority ? 'Klik untuk melepas filter prioritas' : 'Filter berdasarkan prioritas ini' }}">
                            {{ $item->priority }}
                        </a>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-black/75 backdrop-blur-md text-zinc-400 border border-white/10">
                            {{ $item->type }}
                        </span>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <a href="{{ route('wishlist', request('status') === $item->status ? request()->except('status') : array_merge(request()->query(), ['status' => $item->status])) }}" 
                           class="px-2.5 py-0.5 rounded-full text-[10px] backdrop-blur-md border transition-all hover:scale-105 {{ $statusBadgeClass }}"
                           title="{{ request('status') === $item->status ? 'Klik untuk melepas filter status' : 'Filter berdasarkan status ini' }}">
                            {{ $item->status }}
                        </a>
                    </div>
                </div>

                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] text-zinc-400 uppercase tracking-widest font-medium block mb-0.5">
                            {{ $item->brand }}
                        </span>
                        <h3 class="font-serif text-xl font-light text-white">
                            {{ $item->name }}
                        </h3>

                        @if($item->estimated_price)
                            <div class="text-xs text-zinc-300 mt-1 font-light">
                                Estimasi: <span class="font-medium text-white">Rp {{ number_format($item->estimated_price, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if($item->target_notes)
                            <div class="mt-3 pt-2.5 border-t border-white/[0.06]">
                                <span class="text-[9px] text-zinc-400 uppercase tracking-wider block mb-0.5">Target Notes:</span>
                                <p class="text-xs text-zinc-300">{{ $item->target_notes }}</p>
                            </div>
                        @endif

                        @if($item->reason)
                            <p class="text-xs text-zinc-400 italic mt-3 bg-white/[0.02] p-2.5 rounded-lg border border-white/[0.04]">
                                &ldquo;{{ $item->reason }}&rdquo;
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/[0.06] flex items-center justify-between text-xs">
                        <div class="flex items-center gap-1.5">
                            <span class="text-zinc-400 text-[11px]">Risk:</span>
                            <span class="px-2 py-0.5 rounded text-[10px] bg-white/[0.04] text-zinc-300 border border-white/10">
                                {{ $item->blind_buy_risk }}
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <!-- Pindahkan ke Wardrobe Button -->
                            <a href="{{ route('wishlist.move-to-wardrobe', $item) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] text-teal-400 hover:text-teal-300 hover:bg-teal-500/10 border border-transparent hover:border-teal-500/20 transition-all" title="Pindahkan ke Wardrobe (sudah beli)">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6L9 17l-5-5"/></svg>
                                <span>Sudah Beli</span>
                            </a>

                            <!-- Edit Wishlist Button -->
                            <button type="button" onclick="openEditWishlistModal({{ json_encode($item) }})" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] text-zinc-300 hover:text-white hover:bg-white/10 border border-transparent hover:border-white/15 transition-all" title="Edit Target">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                <span>Edit</span>
                            </button>

                            <!-- Hapus Wishlist Button & Form -->
                            <form method="POST" action="{{ route('wishlist.destroy', $item) }}" onsubmit="return confirm('Hapus \'{{ addslashes($item->name) }}\' dari radar wishlist?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] text-zinc-400 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition-all" title="Hapus dari Wishlist">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full glass-panel p-12 text-center rounded-xl border border-white/[0.08]">
                <p class="text-xs text-zinc-400">
                    @if($hasActiveFilter)
                        Tidak ada target yang cocok dengan filter yang dipilih.
                    @elseif($activeTab === 'backup')
                        Belum ada backup bottle yang dicatat.
                    @else
                        Belum ada target dalam radar wishlist Anda.
                    @endif
                </p>
                @if($hasActiveFilter)
                    <a href="{{ route('wishlist', ['tab' => $activeTab]) }}" class="inline-block mt-3 px-4 py-2 rounded-lg text-xs font-medium text-zinc-300 bg-white/[0.05] hover:bg-white/[0.1] border border-white/10 transition-all">
                        Reset Filter
                    </a>
                @endif
            </div>
        @endforelse
    </div>

</div>

<!-- Modal: Add Wishlist Item -->
<div id="modal-add-wishlist" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden overflow-y-auto">
    <div class="glass-panel w-full max-w-lg rounded-2xl border border-white/15 p-6 sm:p-7 shadow-2xl bg-[#14151a]">
        <div class="flex items-center justify-between pb-3 mb-5 border-b border-white/[0.08]">
            <div>
                <h2 class="font-serif text-2xl text-white font-light">Tambah Target Wishlist</h2>
                <p class="text-xs text-zinc-400">Catat parfum incaran ke dalam radar</p>
            </div>
            <button onclick="document.getElementById('modal-add-wishlist').classList.add('hidden')" class="text-zinc-400 hover:text-white text-xl">&times;</button>
        </div>

        <form method="POST" action="{{ route('wishlist.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Nama Parfum *</label>
                    <input type="text" name="name" required placeholder="Contoh: Grand Soir" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Brand *</label>
                    <input type="text" name="brand" required placeholder="Contoh: MFK" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Format *</label>
                    <select name="type" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Full Bottle">Full Bottle</option>
                        <option value="Decant (10ml)" selected>Decant (10ml)</option>
                        <option value="Discovery Sample (2ml)">Sample (2ml)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Prioritas *</label>
                    <select name="priority" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Must Have (High)">Tinggi</option>
                        <option value="Medium" selected>Sedang</option>
                        <option value="Low / Curious">Penasaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Status Uji *</label>
                    <select name="status" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Wishlist" {{ $activeTab !== 'backup' ? 'selected' : '' }}>Wishlist</option>
                        <option value="Testing">Testing</option>
                        <option value="Ordered Sample">Sampel Dipesan</option>
                        <option value="Backup Bottle" {{ $activeTab === 'backup' ? 'selected' : '' }}>Backup Bottle</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Estimasi Harga (Rp)</label>
                    <input type="number" name="estimated_price" placeholder="4200000" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Blind Buy Risk *</label>
                    <select name="blind_buy_risk" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Low Risk">Aman (Low Risk)</option>
                        <option value="Moderate" selected>Sedang (Moderate)</option>
                        <option value="High Risk">Beresiko (High Risk)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Target Notes</label>
                <input type="text" name="target_notes" placeholder="Contoh: Amber, Vanilla, Tonka, Benzoin" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Alasan Ketertarikan</label>
                <textarea name="reason" rows="2" placeholder="Catatan ketertarikan Anda..." class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500"></textarea>
            </div>

            <!-- Image Upload Section -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.06] space-y-2.5">
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider">Foto Flacon Parfum</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-20 rounded-xl bg-[#101115] border border-white/10 p-1.5 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <img id="add_image_preview" src="{{ asset('/images/hero-perfume.jpg') }}" alt="Preview" class="max-h-full max-w-full object-contain filter drop-shadow-md">
                    </div>
                    <div class="flex-grow space-y-2">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="document.getElementById('add_image_file').click()" class="cursor-pointer relative z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <span>Upload Foto</span>
                            </button>
                            <span id="add_image_filename" class="text-[11px] text-zinc-400 truncate max-w-[200px]">Belum ada file dipilih</span>
                        </div>
                        <input type="file" id="add_image_file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp" class="sr-only" onchange="previewImage(this, 'add_image_preview', 'add_image_filename')">
                        <input type="text" name="image_url" placeholder="Atau masukkan URL/Path gambar manual (Opsional)" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/[0.08]">
                <button type="button" onclick="document.getElementById('modal-add-wishlist').classList.add('hidden')" class="px-4 py-2 text-xs text-zinc-400 hover:text-white">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
                    Simpan ke Radar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Wishlist Item -->
<div id="modal-edit-wishlist" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm hidden overflow-y-auto">
    <div class="glass-panel w-full max-w-lg rounded-2xl border border-white/15 p-6 sm:p-7 shadow-2xl bg-[#14151a]">
        <div class="flex items-center justify-between pb-3 mb-5 border-b border-white/[0.08]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div>
                    <h2 class="font-serif text-2xl text-white font-light">Edit Target Wishlist</h2>
                    <p class="text-xs text-zinc-400">Perbarui status uji, prioritas, atau detail target</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-edit-wishlist').classList.add('hidden')" class="text-zinc-400 hover:text-white text-xl">&times;</button>
        </div>

        <form id="form-edit-wishlist" method="POST" action="" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Nama Parfum *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Brand *</label>
                    <input type="text" id="edit_brand" name="brand" required class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Format *</label>
                    <select id="edit_type" name="type" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Full Bottle">Full Bottle</option>
                        <option value="Decant (10ml)">Decant (10ml)</option>
                        <option value="Discovery Sample (2ml)">Sample (2ml)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Prioritas *</label>
                    <select id="edit_priority" name="priority" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Must Have (High)">Tinggi</option>
                        <option value="Medium">Sedang</option>
                        <option value="Low / Curious">Penasaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Status Uji *</label>
                    <select id="edit_status" name="status" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Wishlist">Wishlist</option>
                        <option value="Testing">Testing</option>
                        <option value="Ordered Sample">Sampel Dipesan</option>
                        <option value="Backup Bottle">Backup Bottle</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Estimasi Harga (Rp)</label>
                    <input type="number" id="edit_estimated_price" name="estimated_price" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Blind Buy Risk *</label>
                    <select id="edit_blind_buy_risk" name="blind_buy_risk" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
                        <option value="Low Risk">Aman (Low Risk)</option>
                        <option value="Moderate">Sedang (Moderate)</option>
                        <option value="High Risk">Beresiko (High Risk)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Target Notes</label>
                <input type="text" id="edit_target_notes" name="target_notes" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider mb-1">Alasan Ketertarikan</label>
                <textarea id="edit_reason" name="reason" rows="2" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-2 text-xs text-zinc-200 focus:border-zinc-500"></textarea>
            </div>

            <!-- Image Upload Section -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/[0.06] space-y-2.5">
                <label class="block text-xs font-medium text-zinc-300 uppercase tracking-wider">Foto Flacon Parfum</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-20 rounded-xl bg-[#101115] border border-white/10 p-1.5 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <img id="edit_image_preview" src="{{ asset('/images/hero-perfume.jpg') }}" alt="Preview" class="max-h-full max-w-full object-contain filter drop-shadow-md">
                    </div>
                    <div class="flex-grow space-y-2">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="document.getElementById('edit_image_file').click()" class="cursor-pointer relative z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <span>Ganti Foto</span>
                            </button>
                            <span id="edit_image_filename" class="text-[11px] text-zinc-400 truncate max-w-[200px]">Pilih file baru jika ingin ganti</span>
                        </div>
                        <input type="file" id="edit_image_file" name="image" accept="image/png,image/jpeg,image/jpg,image/webp" class="sr-only" onchange="previewImage(this, 'edit_image_preview', 'edit_image_filename')">
                        <input type="text" id="edit_image_url" name="image_url" placeholder="Atau masukkan URL/Path gambar" class="w-full bg-[#101115] border border-zinc-800 rounded-lg px-3 py-1.5 text-xs text-zinc-200 focus:outline-none focus:border-teal-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/[0.08]">
                <button type="button" onclick="document.getElementById('modal-edit-wishlist').classList.add('hidden')" class="px-4 py-2 text-xs text-zinc-400 hover:text-white">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input, previewId = 'add_image_preview', filenameId = 'add_image_filename') {
    const filenameSpan = document.getElementById(filenameId);
    const previewImg = document.getElementById(previewId);

    if (input.files && input.files[0]) {
        filenameSpan.textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        filenameSpan.textContent = 'Belum ada file dipilih';
    }
}

function openEditWishlistModal(item) {
    const form = document.getElementById('form-edit-wishlist');
    form.action = `/wishlist/${item.id}`;

    document.getElementById('edit_name').value = item.name || '';
    document.getElementById('edit_brand').value = item.brand || '';
    document.getElementById('edit_type').value = item.type || 'Full Bottle';
    document.getElementById('edit_priority').value = item.priority || 'Medium';
    document.getElementById('edit_status').value = item.status || 'Wishlist';
    document.getElementById('edit_estimated_price').value = item.estimated_price || '';
    document.getElementById('edit_blind_buy_risk').value = item.blind_buy_risk || 'Moderate';
    document.getElementById('edit_target_notes').value = item.target_notes || '';
    document.getElementById('edit_reason').value = item.reason || '';
    document.getElementById('edit_image_url').value = item.image_url || '';

    const editFileInput = document.getElementById('edit_image_file');
    if (editFileInput) editFileInput.value = '';

    const previewImg = document.getElementById('edit_image_preview');
    previewImg.src = item.image_url || '/images/hero-perfume.jpg';

    document.getElementById('edit_image_filename').textContent = 'Pilih file baru jika ingin ganti';

    document.getElementById('modal-edit-wishlist').classList.remove('hidden');
}
</script>
@endsection