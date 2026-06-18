<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting Himpunan Mahasiswa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&family=JetBrains+Mono:wght=400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --evote-font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --evote-font-mono: 'JetBrains Mono', monospace;
            
            --bg-base: #f8fafc;
            --bg-surface: rgba(255, 255, 255, 0.45); 
            --border-premium: rgba(15, 23, 42, 0.06);
            
            --text-main: #0f172a;
            --text-muted: #64748b;
            
            /* Brand Terracotta */
            --accent-primary: #E05236;
            --glow-color: rgba(224, 82, 54, 0.35);
            --brand-gradient: linear-gradient(135deg, #E05236 0%, #C8432A 100%);
            
            --transition-ultra: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            font-family: var(--evote-font-sans);
            background-color: var(--bg-base);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            letter-spacing: -0.02em;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            position: relative;
        }

        #cosmic-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1;
            pointer-events: none;
            opacity: 1;
        }

        /* Ambient glow — warm terracotta */
        .ambient-glow-1 {
            position: fixed;
            top: -10%;
            right: -5%;
            width: 60vw;
            height: 60vh;
            background: radial-gradient(circle, rgba(224, 82, 54, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: 2;
            pointer-events: none;
        }

        .ambient-glow-2 {
            position: fixed;
            bottom: -10%;
            left: -10%;
            width: 70vw;
            height: 70vh;
            background: radial-gradient(circle, rgba(200, 67, 42, 0.03) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: 2;
            pointer-events: none;
        }

        .app-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Glassmorphic Navbar */
        .premium-navbar {
            background-color: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(24px) saturate(190%);
            -webkit-backdrop-filter: blur(24px) saturate(190%);
            border-bottom: 1px solid var(--border-premium);
            position: sticky;
            top: 0;
            z-index: 1050;
            padding: 0.85rem 0;
            transition: var(--transition-ultra);
        }
        
        .premium-navbar.scrolled {
            padding: 0.6rem 0;
            background-color: rgba(255, 255, 255, 0.85);
            border-bottom-color: rgba(224, 82, 54, 0.15);
            box-shadow: 0 10px 30px rgba(224, 82, 54, 0.03);
        }

        .brand-link {
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.03em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            position: relative;
            transition: var(--transition-smooth);
        }

        .brand-link span {
            display: inline-block;
            background: linear-gradient(135deg, #0f172a 30%, #E05236 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            transition: background 0.3s ease, filter 0.2s ease;
            --glow-x: 0px;
            --glow-y: 0px;
        }

        .brand-link:hover span {
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(var(--glow-x) var(--glow-y) 12px var(--glow-color));
            transform: scale(1.015);
        }

        .brand-icon-wrapper {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            padding: 0.5rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: var(--transition-ultra);
        }

        .brand-link:hover .brand-icon-wrapper {
            border-color: var(--accent-primary);
            box-shadow: 0 0 18px rgba(224, 82, 54, 0.2);
            transform: scale(1.06) rotate(8deg);
        }

        .user-profile-wrapper {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background-color: rgba(15, 23, 42, 0.04);
            padding: 0.45rem 1rem;
            border-radius: 9999px;
            border: 1px solid var(--border-premium);
            transition: var(--transition-smooth);
        }
        
        .user-profile-wrapper:hover {
            background-color: #ffffff;
            border-color: rgba(224, 82, 54, 0.25);
            transform: translateY(-1.5px);
            box-shadow: 0 6px 16px rgba(224, 82, 54, 0.06);
        }

        .user-avatar-indicator {
            width: 7px;
            height: 7px;
            background-color: #10b981; 
            border-radius: 50%;
            position: relative;
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.6);
        }

        .user-avatar-indicator::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: #10b981;
            border-radius: 50%;
            animation: pulse-ring-fx 2s infinite;
        }

        @keyframes pulse-ring-fx {
            0% { transform: scale(1); opacity: 0.7; }
            100% { transform: scale(2.5); opacity: 0; }
        }

        .user-name-text {
            font-size: 0.825rem;
            font-weight: 600;
            color: #334155;
        }

        .btn-premium-auth {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.55rem 1.25rem;
            border-radius: 10px;
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            text-decoration: none;
            overflow: hidden;
        }

        .btn-premium-login {
            background-color: #0f172a;
            border: 1px solid #0f172a;
            color: #ffffff !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            z-index: 1;
        }

        .btn-premium-login::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            z-index: -1;
            transition: var(--transition-smooth);
        }

        .btn-premium-login:hover {
            transform: translateY(-1.5px);
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(224, 82, 54, 0.2), 0 2px 6px rgba(0,0,0,0.1);
            background: var(--brand-gradient);
        }

        .btn-premium-logout {
            background-color: transparent;
            border: 1px solid rgba(239, 68, 68, 0.18);
            color: #ef4444;
        }

        .btn-premium-logout:hover {
            background-color: #fef2f2;
            border-color: #ef4444;
            color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);
        }

        /* Alert sistem */
        .saas-alert {
            border-radius: 14px;
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid transparent;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: alertSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .saas-alert-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #14532d;
            box-shadow: 0 10px 25px -5px rgba(22, 163, 74, 0.05);
        }

        .saas-alert-danger {
            background-color: #fef2f2;
            border-color: #fee2e2;
            color: #7f1d1d;
            box-shadow: 0 10px 25px -5px rgba(220, 38, 38, 0.05);
        }

        @keyframes alertSlideIn {
            from { transform: translateY(-12px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Premium card dengan spotlight terracotta */
        .premium-card {
            background: rgba(255, 255, 255, 0.45) !important;
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(30px) saturate(210%) !important;
            -webkit-backdrop-filter: blur(30px) saturate(210%) !important;
            border-radius: 24px !important; 
            color: var(--text-main) !important;
            
            box-shadow: 
                0 0 0 1px rgba(15, 23, 42, 0.03),
                0 2px 4px rgba(15, 23, 42, 0.02),
                0 12px 32px -4px rgba(224, 82, 54, 0.03),
                0 30px 68px -10px rgba(15, 23, 42, 0.06) !important;
                
            transition: 
                transform 0.2s cubic-bezier(0.25, 1, 0.5, 1), 
                box-shadow 0.4s cubic-bezier(0.25, 1, 0.5, 1), 
                border-color 0.4s ease,
                background-color 0.4s ease !important;
                
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            perspective: 1200px;
        }
        
        /* Spotlight terracotta mengikuti kursor */
        .premium-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(450px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(224, 82, 54, 0.08), transparent 55%);
            z-index: 2;
            pointer-events: none;
            transition: opacity 0.5s ease;
        }

        .premium-card:hover {
            background-color: rgba(255, 255, 255, 0.75) !important;
            border-color: rgba(224, 82, 54, 0.3) !important;
            
            box-shadow: 
                0 0 0 1px rgba(224, 82, 54, 0.1),
                0 4px 12px rgba(224, 82, 54, 0.04),
                0 22px 48px -6px rgba(224, 82, 54, 0.1),
                0 45px 90px -15px rgba(15, 23, 42, 0.12) !important;
        }

        .premium-card > * {
            transform: translateZ(40px); 
            backface-visibility: hidden;
        }

        .premium-card .card-header {
            background: rgba(15, 23, 42, 0.02) !important;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
            padding: 1.25rem 1.75rem !important;
            border-top-left-radius: 24px !important;
            border-top-right-radius: 24px !important;
        }

        .premium-card .card-body {
            padding: 2rem !important;
        }

        .form-control, .form-select {
            background-color: #ffffff !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            color: var(--text-main) !important;
            border-radius: 10px !important;
            padding: 0.625rem 1rem !important;
            font-size: 0.9rem !important;
            transition: var(--transition-smooth) !important;
        }

        .form-control:focus, .form-select:focus {
            background-color: #ffffff !important;
            border-color: var(--accent-primary) !important;
            box-shadow: 0 0 0 4px rgba(224, 82, 54, 0.08) !important;
        }

        .table {
            color: var(--text-main) !important;
            border-color: rgba(15, 23, 42, 0.04) !important;
        }
        
        .table th {
            font-weight: 600 !important;
            color: var(--text-muted) !important;
            text-transform: uppercase !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.05em !important;
            background: rgba(15, 23, 42, 0.01) !important;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
        }

        .table td {
            background: transparent !important;
            vertical-align: middle !important;
            font-size: 0.875rem !important;
            border-bottom: 1px solid rgba(15, 23, 42, 0.03) !important;
        }
    </style>
</head>
<body>

    <canvas id="cosmic-canvas"></canvas>
    
    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <div class="app-wrapper">

        <nav class="navbar navbar-expand-lg premium-navbar" id="dynamic-navbar">
            <div class="container">
                <a class="brand-link" id="magnetic-brand" href="#">
                    <div class="brand-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="stroke: url(#brand-gradient-id);"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                        <svg width="0" height="0">
                            <linearGradient id="brand-gradient-id" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#E05236" />
                                <stop offset="100%" stop-color="#C8432A" />
                            </linearGradient>
                        </svg>
                    </div>
                    <span id="magnetic-text">E-VOTING PLATFORM</span>
                </a>
                
                <div class="ms-auto d-flex align-items-center gap-3">
                    @auth
                        <div class="user-profile-wrapper">
                            <span class="user-avatar-indicator"></span>
                            <span class="user-name-text">Hi, {{ Auth::user()->name }}</span>
                        </div>
                        
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-premium-auth btn-premium-logout">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        <a class="btn btn-premium-auth btn-premium-login" href="{{ route('login') }}">
                            <span>Login Akun</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <div class="container py-5">
            @if(session('success')) 
                <div class="alert saas-alert saas-alert-success mb-4" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div>{{ session('success') }}</div>
                </div> 
            @endif
            
            @if(session('error')) 
                <div class="alert saas-alert saas-alert-danger mb-4" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>{{ session('error') }}</div>
                </div> 
            @endif
            @yield('content')
        </div>
    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // --- 1. DYNAMIC NAVBAR SCROLL CONTROLLER ---
        const navbar = document.getElementById('dynamic-navbar');
        window.addEventListener('scroll', () => {
            if (navbar) {
                if (window.scrollY > 20) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });

        // --- 2. MAGNETIC TRACKER CORE SYSTEM ---
        const brandLink = document.getElementById('magnetic-brand');
        const brandText = document.getElementById('magnetic-text');

        if(brandLink && brandText) {
            brandLink.addEventListener('mousemove', (e) => {
                const rect = brandText.getBoundingClientRect();
                const textCenterX = rect.left + rect.width / 2;
                const textCenterY = rect.top + rect.height / 2;
                
                const deltaX = (e.clientX - textCenterX) * 0.16;
                const deltaY = (e.clientY - textCenterY) * 0.16;
                
                brandText.style.setProperty('--glow-x', `${deltaX}px`);
                brandText.style.setProperty('--glow-y', `${deltaY}px`);
            });

            brandLink.addEventListener('mouseleave', () => {
                brandText.style.setProperty('--glow-x', '0px');
                brandText.style.setProperty('--glow-y', '0px');
            });
        }

        // --- 3. DYNAMIC 3D TILT ENGINE (HANYA UNTUK .premium-card) ---
        function runCardTiltEngine() {
            const targets = document.querySelectorAll('.premium-card');
            targets.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateX = ((y - centerY) / centerY) * -14; 
                    const rotateY = ((x - centerX) / centerX) * 14;
                    
                    card.style.transform = `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.03)`;
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1200px) rotateX(0deg) rotateY(0deg) scale(1)';
                });
            });
        }
        document.addEventListener('DOMContentLoaded', runCardTiltEngine);


        // --- 4. PARTICLE CANVAS BACKGROUND ---
        const canvas = document.getElementById('cosmic-canvas');
        const ctx = canvas.getContext('2d');

        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        let numParticles = Math.min(Math.floor((width * height) / 6500), 220);
        const particles = [];
        const bursts = [];
        const ripples = [];
        
        const mouse = { 
            x: null, 
            y: null, 
            targetRadius: 260, 
            currentRadius: 0,
            vx: 0,
            vy: 0,
            lastX: 0,
            lastY: 0
        };

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
            
            mouse.vx = mouse.x - mouse.lastX;
            mouse.vy = mouse.y - mouse.lastY;
            mouse.lastX = mouse.x;
            mouse.lastY = mouse.y;
        });

        window.addEventListener('mouseleave', () => {
            mouse.x = null;
            mouse.y = null;
        });

        window.addEventListener('click', (e) => {
            ripples.push({
                x: e.clientX,
                y: e.clientY,
                radius: 0,
                maxRadius: 320,
                alpha: 1,
                speed: 7
            });

            for (let i = 0; i < 25; i++) {
                bursts.push(new QuantumBurst(e.clientX, e.clientY));
            }
        });

        class QuantumBurst {
            constructor(x, y) {
                this.x = x;
                this.y = y;
                const angle = Math.random() * Math.PI * 2;
                const speed = Math.random() * 6 + 3;
                this.vx = Math.cos(angle) * speed;
                this.vy = Math.sin(angle) * speed;
                this.radius = Math.random() * 2.5 + 1.5;
                this.alpha = 1;
                this.decay = Math.random() * 0.02 + 0.015;
                /* Warna burst: dua varian terracotta */
                this.color = Math.random() > 0.5 ? '224, 82, 54' : '200, 67, 42';
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;
                this.vx *= 0.96;
                this.vy *= 0.96;
                this.alpha -= this.decay;
            }

            draw() {
                if (this.alpha <= 0) return;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(${this.color}, ${this.alpha})`;
                ctx.fill();
            }
        }

        class HyperNode {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 0.7;
                this.vy = (Math.random() - 0.5) * 0.7;
                this.baseRadius = Math.random() * 1.8 + 1.2;
                this.radius = this.baseRadius;
                this.color = 'rgba(148, 163, 184, 0.35)';
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                if (this.x < 0 || this.x > width) this.vx *= -1;
                if (this.y < 0 || this.y > height) this.vy *= -1;

                ripples.forEach(ripple => {
                    let dx = this.x - ripple.x;
                    let dy = this.y - ripple.y;
                    let dist = Math.sqrt(dx * dx + dy * dy);
                    if (Math.abs(dist - ripple.radius) < 20 && dist > 10) {
                        this.x += (dx / dist) * 8 * ripple.alpha;
                        this.y += (dy / dist) * 8 * ripple.alpha;
                    }
                });

                if (mouse.x !== null && mouse.y !== null) {
                    let dx = mouse.x - this.x;
                    let dy = mouse.y - this.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < mouse.currentRadius) {
                        let force = (mouse.currentRadius - distance) / mouse.currentRadius;
                        
                        this.x -= (dx / distance) * force * 3;
                        this.y -= (dy / distance) * force * 3;

                        let speedScale = Math.sqrt(mouse.vx * mouse.vx + mouse.vy * mouse.vy);
                        if (speedScale > 1) {
                            this.x += (mouse.vx / speedScale) * force * 2;
                            this.y += (mouse.vy / speedScale) * force * 2;
                        }

                        this.radius = this.baseRadius + force * 4.5;
                        /* Warna reaktif: dua varian terracotta */
                        if (force > 0.6) {
                            this.color = `rgba(200, 67, 42, ${0.4 + force * 0.55})`;
                        } else {
                            this.color = `rgba(224, 82, 54, ${0.35 + force * 0.55})`;
                        }
                    } else {
                        this.normalizeNode();
                    }
                } else {
                    this.normalizeNode();
                }
            }

            normalizeNode() {
                if (this.radius > this.baseRadius) this.radius -= 0.12;
                this.color = 'rgba(148, 163, 184, 0.35)';
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                
                if (this.radius > this.baseRadius + 1.8) {
                    ctx.shadowBlur = 18;
                    ctx.shadowColor = this.radius > this.baseRadius + 3.5 ? 'rgba(200, 67, 42, 0.5)' : 'rgba(224, 82, 54, 0.45)';
                } else {
                    ctx.shadowBlur = 0;
                }
                ctx.fill();
            }
        }

        for (let i = 0; i < numParticles; i++) {
            particles.push(new HyperNode());
        }

        function renderMatrixEngine() {
            ctx.clearRect(0, 0, width, height);

            if (mouse.x !== null) {
                mouse.currentRadius += (mouse.targetRadius - mouse.currentRadius) * 0.08;
            } else {
                mouse.currentRadius += (0 - mouse.currentRadius) * 0.08;
            }

            mouse.vx *= 0.92;
            mouse.vy *= 0.92;

            for (let i = ripples.length - 1; i >= 0; i--) {
                let r = ripples[i];
                r.radius += r.speed;
                r.alpha = 1 - (r.radius / r.maxRadius);
                
                if (r.alpha <= 0) {
                    ripples.splice(i, 1);
                    continue;
                }

                ctx.beginPath();
                ctx.arc(r.x, r.y, r.radius, 0, Math.PI * 2);
                ctx.strokeStyle = `rgba(224, 82, 54, ${r.alpha * 0.25})`;
                ctx.lineWidth = 3 * r.alpha;
                ctx.stroke();
            }

            for (let i = bursts.length - 1; i >= 0; i--) {
                bursts[i].update();
                bursts[i].draw();
                if (bursts[i].alpha <= 0) bursts.splice(i, 1);
            }

            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    let dx = particles[i].x - particles[j].x;
                    let dy = particles[i].y - particles[j].y;
                    let distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 140) {
                        let alpha = (140 - distance) / 140 * 0.2;
                        let strokeColor = `rgba(148, 163, 184, ${alpha})`; 
                        let isCurved = false;
                        let midX = (particles[i].x + particles[j].x) / 2;
                        let midY = (particles[i].y + particles[j].y) / 2;

                        if (mouse.x !== null && mouse.y !== null) {
                            let mDx = mouse.x - midX;
                            let mDy = mouse.y - midY;
                            let mDist = Math.sqrt(mDx * mDx + mDy * mDy);
                            
                            if (mDist < mouse.currentRadius) {
                                let activeForce = (mouse.currentRadius - mDist) / mouse.currentRadius;
                                alpha = (140 - distance) / 140 * (0.25 + activeForce * 0.75);
                                /* Warna garis reaktif: dua varian terracotta */
                                strokeColor = activeForce > 0.6 ? `rgba(200, 67, 42, ${alpha})` : `rgba(224, 82, 54, ${alpha})`;
                                
                                midX -= (mDx / mDist) * activeForce * 35;
                                midY -= (mDy / mDist) * activeForce * 35;
                                isCurved = true;
                            }
                        }

                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        
                        if (isCurved) {
                            ctx.quadraticCurveTo(midX, midY, particles[j].x, particles[j].y);
                        } else {
                            ctx.lineTo(particles[j].x, particles[j].y);
                        }
                        
                        ctx.strokeStyle = strokeColor;
                        ctx.lineWidth = alpha * (isCurved ? 2.2 : 1.4); 
                        ctx.stroke();
                    }
                }
                
                particles[i].update();
                ctx.shadowBlur = 0; 
                particles[i].draw();
            }

            requestAnimationFrame(renderMatrixEngine);
        }

        renderMatrixEngine();
    </script>
</body>
</html>