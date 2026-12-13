@extends('layouts.app')

@section('title', 'Atelier Du Parfum | Showcase')

@section('content')
<div class="relative w-full h-[calc(100vh-5rem)] min-h-[600px] flex items-center justify-center overflow-hidden bg-[#0d0e11] select-none">

    <!-- Layer 1: Ambient Background Visual / Video Pengguna -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <video id="hero-bg-video" autoplay loop muted playsinline 
               poster="{{ asset('images/hero-perfume.jpg') }}" 
               class="absolute inset-0 w-full h-full object-cover filter brightness-[0.68] contrast-[0.75]">
            <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/background.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/video.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/home.mp4') }}" type="video/mp4">
        </video>
        <!-- Soft Minimalist Vignette -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d0e11] via-[#0d0e11]/50 to-[#0d0e11]/75"></div>
    </div>

    <!-- Floating Change Video Button (Subtle & Diskrit) -->
    <div class="absolute top-4 right-4 z-30 pointer-events-auto">
        <label for="hero-video-input" class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-medium text-zinc-300 hover:text-white bg-black/60 hover:bg-black/80 border border-white/10 hover:border-white/25 backdrop-blur-md transition-all shadow-sm">
            <svg class="w-3.5 h-3.5 text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="23 7 16 12 23 17 23 7"></polygon>
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
            </svg>
            <span id="video-upload-label">Ganti Video Background</span>
        </label>
        <input type="file" id="hero-video-input" accept="video/mp4,video/webm,video/ogg,video/quicktime" class="hidden">
    </div>

    <!-- Layer 2: Ethereal Subtle Smoke/Mist Canvas (Tenang, Minimalis, Tidak Heboh) -->
    <canvas id="minimal-mist-canvas" class="absolute inset-0 z-10 w-full h-full pointer-events-none opacity-40"></canvas>

    <!-- Layer 3: Pure Visual Showcase Content (Halaman Utama Hanya Tampilan) -->
    <div class="relative z-20 max-w-4xl mx-auto px-6 text-center flex flex-col items-center justify-center">

        <!-- Minimal Category Tag -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-[10px] tracking-[0.3em] uppercase text-zinc-400 mb-6">
            Haute Parfumerie &bull; Private Wardrobe
        </div>

        <!-- Main Title: Pure Editorial Typography -->
        <h1 class="font-serif text-5xl sm:text-7xl lg:text-8xl font-light tracking-tight text-white leading-none mb-4">
            Welcome to My Fragrance <span class="italic font-light text-zinc-300">Wardrobe</span>
        </h1>

        <!-- Subtle Subtitle -->
        <p class="max-w-xl mx-auto text-sm sm:text-base text-zinc-400 font-light tracking-wide leading-relaxed mb-10">
           &ldquo;Parfum adalah perjalanan seseorang yang tersimpan dalam memori&rdquo;
        </p>

        <!-- Primary Clean Navigation Buttons (4 Balanced Columns) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 max-w-3xl w-full mb-12">
            
            <!-- Button 1: Wardrobe -->
            <a href="{{ route('wardrobe') }}" class="group glass-panel glass-panel-hover p-4 rounded-xl flex flex-col items-center text-center text-decoration-none">
                <div class="w-10 h-10 rounded-full border border-white/10 bg-white/[0.03] flex items-center justify-center text-zinc-300 group-hover:text-white group-hover:border-white/30 transition-all mb-2.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                </div>
                <span class="font-serif text-sm sm:text-base text-zinc-100 group-hover:text-white transition-colors">
                    Wardrobe
                </span>
                <span class="text-[11px] text-zinc-400 mt-0.5">
                    {{ $perfumesCount }} Botol
                </span>
            </a>

            <!-- Button 2: Kombo Layering -->
            <a href="{{ route('layering') }}" class="group glass-panel glass-panel-hover p-4 rounded-xl flex flex-col items-center text-center text-decoration-none">
                <div class="w-10 h-10 rounded-full border border-white/10 bg-white/[0.03] flex items-center justify-center text-zinc-300 group-hover:text-white group-hover:border-white/30 transition-all mb-2.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="10"/><path d="M12 2v20M2 12h20"/></svg>
                </div>
                <span class="font-serif text-sm sm:text-base text-zinc-100 group-hover:text-white transition-colors">
                    Layering Studio
                </span>
                <span class="text-[11px] text-zinc-400 mt-0.5">
                    Lab Layering Anda
                </span>
            </a>

            <!-- Button 3: SOTD Journal & Recommendations -->
            <a href="{{ route('sotd') }}" class="group glass-panel glass-panel-hover p-4 rounded-xl flex flex-col items-center text-center text-decoration-none">
                <div class="w-10 h-10 rounded-full border border-white/10 bg-white/[0.03] flex items-center justify-center text-zinc-300 group-hover:text-white group-hover:border-white/30 transition-all mb-2.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <span class="font-serif text-sm sm:text-base text-zinc-100 group-hover:text-white transition-colors">
                    Jurnal SOTD
                </span>
                <span class="text-[11px] text-zinc-400 mt-0.5">
                    Gunakan &amp; Catat  
                </span>
            </a>

            <!-- Button 4: Wishlist -->
            <a href="{{ route('wishlist') }}" class="group glass-panel glass-panel-hover p-4 rounded-xl flex flex-col items-center text-center text-decoration-none">
                <div class="w-10 h-10 rounded-full border border-white/10 bg-white/[0.03] flex items-center justify-center text-zinc-300 group-hover:text-white group-hover:border-white/30 transition-all mb-2.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <span class="font-serif text-sm sm:text-base text-zinc-100 group-hover:text-white transition-colors">
                    Radar Wishlist
                </span>
                <span class="text-[11px] text-zinc-400 mt-0.5">
                    Target &amp; Next Buy Anda
                </span>
            </a>

        </div>
    </div>

    <!-- Minimalist Bottom Status Bar -->
    <div class="absolute bottom-5 left-4 right-4 z-20 pointer-events-auto">
        <div class="max-w-xl mx-auto glass-panel px-5 py-2 rounded-full flex items-center justify-center gap-4 text-xs text-zinc-400 border border-white/[0.06]">
            <span>Koleksi: <strong class="text-zinc-200 font-medium">{{ $perfumesCount }} Fragrances</strong></span>
            <span class="text-zinc-700">&bull;</span>
            <span>Total: <strong class="text-zinc-200 font-medium">{{ number_format($totalMl) }} mL</strong></span>
            @if($latestSotd)
                <span class="text-zinc-700">&bull;</span>
                <span class="truncate">SOTD: <strong class="text-zinc-200 font-medium">{{ $latestSotd->perfume_name }}</strong></span>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Subtle, graceful, slow-moving mist particles (monochrome, peaceful)
        const canvas = document.getElementById('minimal-mist-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        const particles = [];
        const count = 35; // Few and subtle

        class MistParticle {
            constructor() {
                this.reset();
            }

            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.radius = Math.random() * 80 + 40;
                this.speedX = (Math.random() - 0.5) * 0.15;
                this.speedY = -Math.random() * 0.18 - 0.05;
                this.alpha = Math.random() * 0.04 + 0.01;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.y < -this.radius || this.x < -this.radius || this.x > width + this.radius) {
                    this.reset();
                    this.y = height + this.radius;
                }
            }

            draw() {
                ctx.save();
                const grad = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.radius);
                grad.addColorStop(0, `rgba(240, 240, 245, ${this.alpha})`);
                grad.addColorStop(1, 'rgba(240, 240, 245, 0)');
                ctx.fillStyle = grad;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }

        for (let i = 0; i < count; i++) {
            particles.push(new MistParticle());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();
            }
            requestAnimationFrame(animate);
        }

        animate();

        // Custom Background Video Handler (Instant Preview & Auto-Save)
        const videoInput = document.getElementById('hero-video-input');
        const heroVideo = document.getElementById('hero-bg-video');
        const uploadLabel = document.getElementById('video-upload-label');

        if (videoInput && heroVideo) {
            videoInput.addEventListener('change', async (e) => {
                const file = e.target.files[0];
                if (!file) return;

                // 1. Instant smooth preview using local blob
                const blobUrl = URL.createObjectURL(file);
                heroVideo.src = blobUrl;
                heroVideo.load();
                heroVideo.play().catch(() => {});

                // 2. Persist to server (hero.mp4)
                if (uploadLabel) uploadLabel.textContent = 'Menyimpan video...';
                
                try {
                    const formData = new FormData();
                    formData.append('video', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    const response = await fetch('{{ route("hero-video.upload") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (res.success) {
                        if (uploadLabel) uploadLabel.textContent = 'Video Aktif & Tersimpan ✓';
                    } else {
                        if (uploadLabel) uploadLabel.textContent = 'Video Aktif (Lokal)';
                    }
                } catch (err) {
                    if (uploadLabel) uploadLabel.textContent = 'Video Aktif (Lokal)';
                }

                setTimeout(() => {
                    if (uploadLabel) uploadLabel.textContent = 'Ganti Video Background';
                }, 3500);
            });
        }
    });
</script>
@endpush

