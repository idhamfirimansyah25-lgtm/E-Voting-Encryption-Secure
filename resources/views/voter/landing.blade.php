@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap');

        .soft-studio-wrapper {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: rgba(250, 250, 250, 0.3) color: #27272A;
            overflow-x: hidden;
        }

        /* ── HERO SECTION ── */
        .hero-viewport {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .hero-content {
            z-index: 2;
            max-width: 800px;
            will-change: transform, opacity;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            color: #18181B;
            margin-bottom: 1.5rem;
        }

        .hero-title span {
            color: #E05236;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: #52525B;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-terracotta {
            background-color: #E05236;
            color: #FFF;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.05rem;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(224, 82, 54, 0.3);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-terracotta:hover {
            background-color: #C8432A;
            color: #FFF;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(224, 82, 54, 0.4);
        }

        /* Indikator scroll melayang di bawah layar */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            color: #A1A1AA;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0) translateX(-50%);
            }

            40% {
                transform: translateY(-15px) translateX(-50%);
            }

            60% {
                transform: translateY(-7px) translateX(-50%);
            }
        }

        /* ── CANDIDATE SECTION ── */
        .candidate-fullscreen {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5rem;
            padding: 4rem 8%;
            will-change: opacity;
        }

        .candidate-photo {
            flex: 1;

            border-radius: 24px;
            overflow: hidden;
        }

        .candidate-photo img {
            width: 100%;
            max-width: 500px;
            /* Sedikit lebih tinggi dari viewport agar parallax gak kelihatan "gap" */
            height: calc(75vh + 120px);
            /* lebih kecil, coba dulu */
            object-fit: cover;
            display: block;
            /* Mulai offset ke tengah supaya crop seimbang atas-bawah */
            transform: translateY(-60px);
            will-change: transform;
        }

        .candidate-info {
            flex: 1;
            will-change: transform;
        }

        .candidate-number {
            display: inline-block;
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: 1rem;
            /* Sebelumnya #6366F1 (indigo generic) → ganti ke turunan terracotta */
            color: #C8432A;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .candidate-info h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 2rem;
        }

        .info-block {
            margin-bottom: 2rem;
        }

        .info-block h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .info-block p {
            line-height: 1.8;
            color: #52525B;
        }
    </style>

    <div class="soft-studio-wrapper">

        <!-- HERO SECTION -->
        <div class="hero-viewport">
            <div class="hero-content" id="hero-text">
                <h1 class="hero-title">
                    Pemilihan Ketua Himpunan<br>
                    <span>Tentukan Arah Gerak Kita</span>
                </h1>
                <p class="hero-subtitle">
                    Gunakan hak pilihmu dengan mudah, aman, dan transparan. Satu suaramu menentukan kemajuan himpunan untuk
                    satu periode ke depan.
                </p>

                @guest
                    <a class="btn-terracotta" href="{{ route('login') }}">
                        Mulai Voting Sekarang
                    </a>
                @endguest
            </div>

            <div class="scroll-indicator">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <polyline points="19 12 12 19 5 12"></polyline>
                </svg>
            </div>
        </div>

        @foreach ($candidates as $candidate)
            <section class="candidate-fullscreen">

                <div class="candidate-photo">
                    <img src="{{ $candidate->photo ? asset('uploads/candidates/' . $candidate->photo) : asset('images/default_avatar.png') }}"
                        alt="{{ $candidate->name }}">
                </div>

                <div class="candidate-info">
                    <span class="candidate-number">
                        Kandidat {{ $candidate->candidate_number }}
                    </span>

                    <h2>{{ $candidate->name }}</h2>

                    <div class="info-block">
                        <h4>Visi Utama</h4>
                        <p>{{ $candidate->vision }}</p>
                    </div>

                    <div class="info-block">
                        <h4>Misi & Strategi</h4>
                        <p>{{ $candidate->mission }}</p>
                    </div>
                </div>

            </section>
        @endforeach

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const heroText = document.getElementById('hero-text');
                const sections = document.querySelectorAll('.candidate-fullscreen');
                let ticking = false;

                function updateEffects() {
                    const scrollY = window.scrollY;
                    const vh = window.innerHeight;

                    /* ── 1. HERO PARALLAX ─────────────────────────────────────── */
                    if (scrollY < vh) {
                        heroText.style.transform = `translateY(${scrollY * 0.35}px)`;
                        heroText.style.opacity = Math.max(0, 1 - scrollY / 500);
                    }

                    /* ── 2. CANDIDATE SECTIONS: PARALLAX + BIDIRECTIONAL FADE ── */
                    sections.forEach(section => {
                        const rect = section.getBoundingClientRect();
                        const sectionMid = rect.top + rect.height / 2;
                        // distFromCenter: 0 = tepat di tengah layar, ±1 = satu viewport jauh
                        const dist = (sectionMid - vh / 2) / vh;

                        // Fade: penuh di tengah, hilang saat masuk/keluar layar (bidireksional)
                        const opacity = Math.max(0, Math.min(1, 1 - Math.abs(dist) * 2));
                        section.style.opacity = opacity;

                        // Foto bergerak lebih cepat → efek kedalaman (depth)
                        // Offset awal -60px sudah di CSS; JS menggeser relatif dari sana
                        const photo = section.querySelector('.candidate-photo img');
                        const info = section.querySelector('.candidate-info');

                        if (photo) photo.style.transform = `translateY(${dist * 80 - 60}px)`;
                        if (info) info.style.transform = `translateY(${dist * 40}px)`;
                    });

                    ticking = false;
                }

                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        ticking = true;
                        window.requestAnimationFrame(updateEffects);
                    }
                });

                // Inisialisasi state awal tanpa nunggu scroll
                updateEffects();
            });
        </script>
    </div>
@endsection
