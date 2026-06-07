<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SmokeGuard') }} - Stop Merokok | Aplikasi Edukasi & Deteksi Berbasis AI</title>
    <meta name="description" content="SmokeGuard - Aplikasi edukasi bahaya rokok dengan analisis kebiasaan berbasis Computer Vision dan YOLOv8">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#DC2626', 50: '#FEF2F2', 100: '#FEE2E2', 200: '#FECACA', 300: '#FCA5A5', 400: '#F87171', 500: '#EF4444', 600: '#DC2626', 700: '#B91C1C', 800: '#991B1B', 900: '#7F1D1D' },
                        secondary: { DEFAULT: '#0F172A', 50: '#F8FAFC', 100: '#F1F5F9', 200: '#E2E8F0', 300: '#CBD5E1', 400: '#94A3B8', 500: '#64748B', 600: '#475569', 700: '#334155', 800: '#1E293B', 900: '#0F172A' },
                        accent: { DEFAULT: '#F59E0B', 50: '#FFFBEB', 100: '#FEF3C7', 200: '#FDE68A', 300: '#FCD34D', 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706', 700: '#B45309', 800: '#92400E', 900: '#78350F' },
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }
        .text-gradient { background: linear-gradient(135deg, #DC2626, #F59E0B); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .glass-card { background: rgba(15,23,42,0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.05); }
        .btn-primary { background: linear-gradient(135deg, #DC2626, #EF4444); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(220,38,38,0.3); }
        .btn-outline { border: 2px solid #DC2626; color: #DC2626; transition: all 0.3s ease; }
        .btn-outline:hover { background: #DC2626; color: white; }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        @keyframes pulse-glow { 0%,100% { box-shadow: 0 0 20px rgba(220,38,38,0.4); } 50% { box-shadow: 0 0 40px rgba(220,38,38,0.8); } }
        @keyframes shake { 0%,100% { transform: translateX(0); } 10%,30%,50%,70%,90% { transform: translateX(-5px); } 20%,40%,60%,80% { transform: translateX(5px); } }
        .float-anim { animation: float 6s ease-in-out infinite; }
        .pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%); }
        .animate-count { transition: all 0.5s ease-out; }
        .page { display: none; }
        .page.active { display: block; }
        .sidebar-link.active { background: linear-gradient(135deg, #DC2626, #991B1B); color: white; }
        .fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .modal-overlay { background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .slide-up { animation: slideUp 0.4s ease-out; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .tab-active { background: #DC2626; color: white; }
    </style>
</head>
<body class="bg-secondary-900 text-white">
    <div id="app"></div>

    <script>
    // ============================================================
    // SIMPLE STATE MANAGEMENT
    // ============================================================
    const API_BASE = '/api';
    let appState = {
        page: 'landing',
        user: null,
        token: localStorage.getItem('token') || null,
        isAuthenticated: !!localStorage.getItem('token'),
        sidebarOpen: false,
        warningModal: false,
        stats: null,
        healthScore: 85,
        detections: [],
        articles: [],
        users: [],
        adminStats: null,
    };

    const listeners = [];
    function setState(updates) {
        Object.assign(appState, updates);
        listeners.forEach(fn => fn());
    }
    function onStateChange(fn) { listeners.push(fn); return () => { const i = listeners.indexOf(fn); if(i>-1) listeners.splice(i,1); }; }

    // ============================================================
    // API HELPER
    // ============================================================
    async function api(path, options = {}) {
        const config = {
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
            ...options,
        };
        if (appState.token) config.headers['Authorization'] = `Bearer ${appState.token}`;
        if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
            config.body = JSON.stringify(options.body);
        }
        const res = await fetch(`${API_BASE}${path}`, config);
        if (!res.ok) {
            const err = await res.json().catch(() => ({ message: res.statusText }));
            throw new Error(err.message || err.error || 'Request failed');
        }
        return res.json();
    }

    // ============================================================
    // AUTH
    // ============================================================
    async function login(email, password) {
        const res = await api('/login', { method: 'POST', body: { email, password } });
        const d = res.data || res;
        localStorage.setItem('token', d.token);
        setState({ token: d.token, user: d.user, isAuthenticated: true });
        return d;
    }
    async function register(formData) {
        const data = await api('/register', { method: 'POST', body: formData });
        return data;
    }
    async function logout() {
        try { await api('/logout', { method: 'POST' }); } catch {}
        localStorage.removeItem('token');
        setState({ token: null, user: null, isAuthenticated: false, page: 'landing' });
        renderApp();
    }
    async function fetchUser() {
        if (!appState.token) return;
        try {
            const res = await api('/user');
            setState({ user: res.data || res, isAuthenticated: true });
        } catch {
            localStorage.removeItem('token');
            setState({ token: null, user: null, isAuthenticated: false });
        }
    }

    // ============================================================
    // NAVIGATION
    // ============================================================
    function navigate(page, data = {}) {
        setState({ page, ...data });
        window.scrollTo(0, 0);
        renderApp();
    }

    // ============================================================
    // RENDER ENGINE
    // ============================================================
    function renderApp() {
        const root = document.getElementById('app');
        if (appState.isAuthenticated && appState.page === 'landing') {
            if (appState.user?.role === 'admin') setState({ page: 'admin-dashboard' });
            else setState({ page: 'dashboard' });
        }
        const html = getPageHtml();
        root.innerHTML = html;
        afterRender();
    }

    function getPageHtml() {
        switch (appState.page) {
            case 'landing': return renderLanding();
            case 'login': return renderLogin();
            case 'register': return renderRegister();
            case 'dashboard': return renderDashboard();
            case 'statistics': return renderStatistics();
            case 'cigarette': return renderCigaretteManagement();
            case 'journey': return renderJourney();
            case 'articles': return renderArticles();
            case 'detection': return renderDetection();
            case 'profile': return renderProfile();
            case 'admin-dashboard': return renderAdminDashboard();
            case 'admin-users': return renderAdminUsers();
            case 'admin-articles': return renderAdminArticles();
            case 'admin-images': return renderAdminImages();
            case 'admin-statistics': return renderAdminStats();
            default: return renderLanding();
        }
    }

    function afterRender() {
        if (appState.page === 'articles') loadArticles();
        if (appState.page === 'dashboard') loadDashboardStats();
        if (appState.page === 'statistics') loadStatisticsData();
        if (appState.page === 'cigarette') loadCigaretteData();
        if (appState.page === 'detection') loadDetectionHistory();
        if (appState.page === 'journey') loadJourneyData();
    }

    // ============================================================
    // LANDING PAGE
    // ============================================================
    function renderLanding() {
        return `
        <!-- NAVBAR -->
        <nav class="fixed w-full z-50 nav-blur shadow-2xl" id="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <a href="#" onclick="navigate('landing');return false" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xl font-bold text-white">Smoke<span class="text-red-500">Guard</span></span>
                    </a>
                    <div class="hidden md:flex items-center gap-8">
                        <a href="#features" class="text-gray-300 hover:text-white transition">Fitur</a>
                        <a href="#impact" class="text-gray-300 hover:text-white transition">Dampak</a>
                        <a href="#" onclick="navigate('articles');return false" class="text-gray-300 hover:text-white transition">Artikel</a>
                        <a href="#" onclick="navigate('login');return false" class="text-gray-300 hover:text-white transition">Masuk</a>
                        <a href="#" onclick="navigate('register');return false" class="px-6 py-2.5 rounded-xl text-white font-semibold text-sm btn-primary">Daftar Gratis</a>
                    </div>
                    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden text-white p-2">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
                <div id="mobile-menu" class="md:hidden hidden pb-6 space-y-4">
                    <a href="#features" class="block text-gray-300 py-2" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Fitur</a>
                    <a href="#impact" class="block text-gray-300 py-2" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Dampak</a>
                    <a href="#" onclick="navigate('articles');return false" class="block text-gray-300 py-2">Artikel</a>
                    <a href="#" onclick="navigate('login');return false" class="block text-gray-300 py-2">Masuk</a>
                    <a href="#" onclick="navigate('register');return false" class="block btn-primary text-center px-6 py-2.5 rounded-xl text-white font-semibold">Daftar Gratis</a>
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden pt-20">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-20 left-10 w-72 h-72 bg-red-500 rounded-full blur-[100px]"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-500 rounded-full blur-[120px]"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 w-full">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-red-500/10 border border-red-500/20 rounded-full px-4 py-1.5 mb-6">
                            <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                            <span class="text-red-400 text-sm font-medium">AI-Powered Detection</span>
                        </div>
                        <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight mb-6">
                            <span class="text-gradient">STOP</span><br>
                            <span class="text-white">MEROKOK</span><br>
                            <span class="text-gray-400 text-3xl lg:text-4xl font-light">Dengan AI Detection</span>
                        </h1>
                        <p class="text-gray-400 text-lg lg:text-xl mb-8 max-w-xl">
                            SmokeGuard menggunakan Computer Vision dan YOLOv8 untuk mendeteksi aktivitas merokok secara real-time. Dapatkan peringatan, edukasi, dan pantau kebiasaanmu.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="#" onclick="navigate('register');return false" class="px-8 py-3.5 rounded-xl text-white font-semibold text-lg btn-primary pulse-glow">Mulai Sekarang</a>
                            <a href="#impact" class="btn-outline px-8 py-3.5 rounded-xl font-semibold text-lg">Pelajari Dampaknya</a>
                        </div>
                        <div class="flex items-center gap-8 mt-12 pt-8 border-t border-white/10">
                            <div><div class="text-2xl font-bold text-white">10K+</div><div class="text-gray-500 text-sm">Deteksi</div></div>
                            <div><div class="text-2xl font-bold text-white">500+</div><div class="text-gray-500 text-sm">Pengguna</div></div>
                            <div><div class="text-2xl font-bold text-white">1K+</div><div class="text-gray-500 text-sm">Peringatan</div></div>
                        </div>
                    </div>
                    <div class="hidden lg:flex justify-center">
                        <div class="float-anim">
                            <svg class="w-80 h-80" viewBox="0 0 200 200" fill="none">
                                <circle cx="100" cy="100" r="70" fill="url(#lg1)" opacity="0.3"/>
                                <circle cx="100" cy="100" r="60" fill="url(#lg2)" opacity="0.5"/>
                                <circle cx="100" cy="100" r="50" fill="url(#lg3)" opacity="0.7"/>
                                <ellipse cx="85" cy="100" rx="20" ry="35" fill="#DC2626" opacity="0.3"/>
                                <ellipse cx="115" cy="100" rx="20" ry="35" fill="#DC2626" opacity="0.3"/>
                                <defs>
                                    <radialGradient id="lg1"><stop offset="0%" stop-color="#DC2626"/><stop offset="100%" stop-color="#0F172A"/></radialGradient>
                                    <radialGradient id="lg2"><stop offset="0%" stop-color="#EF4444"/><stop offset="100%" stop-color="#1E293B"/></radialGradient>
                                    <radialGradient id="lg3"><stop offset="0%" stop-color="#F87171"/><stop offset="100%" stop-color="#0F172A"/></radialGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- STATS -->
        <section class="py-24 bg-secondary-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-red-500 font-semibold text-sm uppercase tracking-widest">Fakta</span>
                    <h2 class="text-4xl font-bold text-white mt-2">Dampak Merokok di Dunia</h2>
                </div>
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="glass rounded-2xl p-8 text-center card-hover"><div class="text-4xl font-bold text-gradient mb-2">8 Juta+</div><div class="text-gray-400">Kematian per Tahun</div></div>
                    <div class="glass rounded-2xl p-8 text-center card-hover"><div class="text-4xl font-bold text-gradient mb-2">70%</div><div class="text-gray-400">Perokok Ingin Berhenti</div></div>
                    <div class="glass rounded-2xl p-8 text-center card-hover"><div class="text-4xl font-bold text-gradient mb-2">50%</div><div class="text-gray-400">Harapan Hidup Berkurang</div></div>
                    <div class="glass rounded-2xl p-8 text-center card-hover"><div class="text-4xl font-bold text-gradient mb-2">4000+</div><div class="text-gray-400">Bahan Kimia Berbahaya</div></div>
                </div>
            </div>
        </section>

        <!-- FEATURES -->
        <section id="features" class="py-24 hero-gradient">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-red-500 font-semibold text-sm uppercase tracking-widest">Fitur</span>
                    <h2 class="text-4xl font-bold text-white mt-2">Mengapa SmokeGuard?</h2>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="glass rounded-2xl p-8 card-hover">
                        <div class="w-12 h-12 rounded-2xl bg-red-500/20 flex items-center justify-center mb-4"><span class="text-2xl">🤖</span></div>
                        <h3 class="text-xl font-semibold text-white mb-3">AI Computer Vision</h3>
                        <p class="text-gray-400 leading-relaxed">YOLOv8 mendeteksi rokok, asap, dan korek api secara real-time melalui webcam dengan akurasi tinggi.</p>
                    </div>
                    <div class="glass rounded-2xl p-8 card-hover">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/20 flex items-center justify-center mb-4"><span class="text-2xl">📊</span></div>
                        <h3 class="text-xl font-semibold text-white mb-3">Health Score</h3>
                        <p class="text-gray-400 leading-relaxed">Pantau kebiasaan merokok dengan skor kesehatan 0-100. Semakin sering merokok, skor semakin turun.</p>
                    </div>
                    <div class="glass rounded-2xl p-8 card-hover">
                        <div class="w-12 h-12 rounded-2xl bg-red-500/20 flex items-center justify-center mb-4"><span class="text-2xl">📚</span></div>
                        <h3 class="text-xl font-semibold text-white mb-3">Edukasi Lengkap</h3>
                        <p class="text-gray-400 leading-relaxed">Artikel, gambar dampak rokok, dan fakta kesehatan dari sumber medis terpercaya.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="py-24 bg-secondary-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-red-500 font-semibold text-sm uppercase tracking-widest">Cara Kerja</span>
                    <h2 class="text-4xl font-bold text-white mt-2">Bagaimana Cara Kerjanya?</h2>
                </div>
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center"><div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white shadow-lg">01</div><h3 class="text-lg font-semibold text-white mb-2">Aktifkan Kamera</h3><p class="text-gray-400 text-sm">Izinkan akses webcam laptop atau komputermu</p></div>
                    <div class="text-center"><div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white shadow-lg">02</div><h3 class="text-lg font-semibold text-white mb-2">Deteksi Otomatis</h3><p class="text-gray-400 text-sm">AI mendeteksi aktivitas merokok secara real-time</p></div>
                    <div class="text-center"><div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white shadow-lg">03</div><h3 class="text-lg font-semibold text-white mb-2">Dapatkan Peringatan</h3><p class="text-gray-400 text-sm">Alarm, popup, dan fakta kesehatan muncul otomatis</p></div>
                    <div class="text-center"><div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white shadow-lg">04</div><h3 class="text-lg font-semibold text-white mb-2">Pantau Kebiasaan</h3><p class="text-gray-400 text-sm">Lihat statistik dan perkembanganmu setiap hari</p></div>
                </div>
            </div>
        </section>

        <!-- DISEASE IMPACT -->
        <section id="impact" class="py-24 hero-gradient">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-red-500 font-semibold text-sm uppercase tracking-widest">Penyakit</span>
                    <h2 class="text-4xl font-bold text-white mt-2">Penyakit Akibat Merokok</h2>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="glass rounded-2xl p-6 card-hover border-t-4 border-red-500"><div class="text-4xl mb-4">🫁</div><h3 class="text-lg font-semibold text-white mb-2">Kanker Paru-paru</h3><p class="text-gray-400 text-sm">85% kasus kanker paru disebabkan oleh rokok</p></div>
                    <div class="glass rounded-2xl p-6 card-hover border-t-4 border-amber-500"><div class="text-4xl mb-4">❤️‍🔥</div><h3 class="text-lg font-semibold text-white mb-2">Penyakit Jantung</h3><p class="text-gray-400 text-sm">Perokok 2-4 kali lebih rentan terkena penyakit jantung</p></div>
                    <div class="glass rounded-2xl p-6 card-hover border-t-4 border-orange-500"><div class="text-4xl mb-4">🧠</div><h3 class="text-lg font-semibold text-white mb-2">Stroke</h3><p class="text-gray-400 text-sm">Merokok meningkatkan risiko stroke hingga 50%</p></div>
                    <div class="glass rounded-2xl p-6 card-hover border-t-4 border-red-500"><div class="text-4xl mb-4">💨</div><h3 class="text-lg font-semibold text-white mb-2">PPOK</h3><p class="text-gray-400 text-sm">9 dari 10 kematian PPOK disebabkan oleh rokok</p></div>
                </div>
            </div>
        </section>

        <!-- TESTIMONIALS -->
        <section class="py-24 bg-secondary-800">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="text-red-500 font-semibold text-sm uppercase tracking-widest">Testimoni</span>
                <h2 class="text-4xl font-bold text-white mt-2 mb-12">Cerita Mantan Perokok</h2>
                <div class="glass rounded-3xl p-12">
                    <div class="text-6xl mb-6 text-red-500">"</div>
                    <p class="text-xl text-gray-300 italic mb-8 leading-relaxed" id="testimonial-text">SmokeGuard membantu saya menyadari seberapa sering saya merokok tanpa sadar.</p>
                    <div class="font-semibold text-white" id="testimonial-name">Andi Pratama</div>
                    <div class="text-gray-500 text-sm" id="testimonial-role">Mantan Perokok 6 Bulan</div>
                    <div class="flex justify-center gap-2 mt-8">
                        <button class="w-2.5 h-2.5 rounded-full bg-red-500 w-8 transition-all" onclick="switchTestimonial(0)"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-gray-600 transition-all" onclick="switchTestimonial(1)"></button>
                        <button class="w-2.5 h-2.5 rounded-full bg-gray-600 transition-all" onclick="switchTestimonial(2)"></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-24 relative overflow-hidden" style="background:linear-gradient(135deg,#DC2626,#991B1B,#0F172A)">
            <div class="absolute inset-0 opacity-20"><div class="absolute top-0 left-1/4 w-64 h-64 bg-white rounded-full blur-[80px]"></div></div>
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Mulai Hidup Sehat Sekarang</h2>
                <p class="text-xl text-red-100 mb-10">Bergabunglah dengan ribuan mantan perokok yang telah berhasil berhenti dengan SmokeGuard</p>
                <a href="#" onclick="navigate('register');return false" class="inline-block bg-white text-red-600 px-10 py-4 rounded-xl font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all pulse-glow">Mulai Sekarang - Gratis</a>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-secondary-900 border-t border-white/5 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <span class="text-lg font-bold text-white">Smoke<span class="text-red-500">Guard</span></span>
                        </div>
                        <p class="text-gray-500 text-sm">AI-Powered smoking detection and education platform.</p>
                    </div>
                    <div><h4 class="text-white font-semibold mb-4">Fitur</h4><div class="space-y-2 text-gray-500 text-sm"><div>AI Detection</div><div>Health Score</div><div>Statistik</div><div>Artikel Edukasi</div></div></div>
                    <div><h4 class="text-white font-semibold mb-4">Perusahaan</h4><div class="space-y-2 text-gray-500 text-sm"><div>Tentang Kami</div><div>Blog</div><div>Karir</div><div>Kontak</div></div></div>
                    <div><h4 class="text-white font-semibold mb-4">Ikuti Kami</h4><div class="flex gap-4">${['T','I','Y','F'].map(l => `<div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-red-500/20 hover:text-red-500 transition cursor-pointer"><span class="text-xs font-medium">${l}</span></div>`).join('')}</div></div>
                </div>
                <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-gray-500 text-sm">© 2026 SmokeGuard. All rights reserved.</div>
                    <div class="flex items-center gap-2 text-gray-500 text-sm"><span class="w-2 h-2 bg-green-500 rounded-full"></span><span>Powered by AI Computer Vision</span></div>
                </div>
            </div>
        </footer>`;
    }

    // Testimonials
    const testimonials = [
        { text: "SmokeGuard membantu saya menyadari seberapa sering saya merokok tanpa sadar. Ini adalah wake-up call yang saya butuhkan.", name: "Andi Pratama", role: "Mantan Perokok 6 Bulan" },
        { text: "AI detection-nya sangat akurat. Setiap kali saya merokok, aplikasi langsung memberi peringatan. Skor kesehatan saya naik dari 30 ke 85!", name: "Siti Rahmawati", role: "Mantan Perokok 1 Tahun" },
        { text: "Aplikasi ini mengubah hidup saya. Dulu saya merokok 2 bungkus sehari, sekarang sudah 8 bulan bebas rokok.", name: "Budi Santoso", role: "Mantan Perokok 8 Bulan" },
    ];
    let testimonialIdx = 0;
    function switchTestimonial(idx) {
        testimonialIdx = idx;
        const t = testimonials[idx];
        const el = document.getElementById('testimonial-text');
        const name = document.getElementById('testimonial-name');
        const role = document.getElementById('testimonial-role');
        if (el) el.textContent = t.text;
        if (name) name.textContent = t.name;
        if (role) role.textContent = t.role;
        document.querySelectorAll('#testimonial-dots button, [onclick*="switchTestimonial"]').forEach((b, i) => {
            b.className = `w-2.5 h-2.5 rounded-full transition-all ${i === idx ? 'bg-red-500 w-8' : 'bg-gray-600'}`;
        });
    }
    setInterval(() => switchTestimonial((testimonialIdx + 1) % testimonials.length), 5000);

    // ============================================================
    // LOGIN
    // ============================================================
    function renderLogin() {
        if (appState.isAuthenticated) { navigate('dashboard'); return ''; }
        return `
        <div class="min-h-screen flex">
            <div class="hidden lg:flex w-1/2 hero-gradient items-center justify-center p-12 relative overflow-hidden">
                <div class="absolute inset-0 opacity-20"><div class="absolute top-1/4 left-1/4 w-96 h-96 bg-red-500 rounded-full blur-[120px]"></div></div>
                <div class="relative z-10 text-center max-w-md">
                    <div class="text-8xl mb-6">🚭</div>
                    <h2 class="text-3xl font-bold text-white mb-4">Selamat Datang Kembali</h2>
                    <p class="text-gray-400">Silakan masuk ke akun Anda untuk melanjutkan</p>
                </div>
            </div>
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
                <div class="w-full max-w-md">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-secondary-900">Masuk</h2>
                        <p class="text-gray-500 mt-2">Belum punya akun? <a href="#" onclick="navigate('register');return false" class="text-red-600 font-semibold hover:underline">Daftar</a></p>
                    </div>
                    <form id="login-form" onsubmit="handleLogin(event)" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input type="email" id="login-email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition text-gray-900" placeholder="nama@email.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                            <input type="password" id="login-password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition text-gray-900" placeholder="••••••••">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-red-600 hover:underline">Lupa password?</a>
                        </div>
                        <button type="submit" class="w-full py-3.5 rounded-xl text-white font-semibold text-lg btn-primary pulse-glow" id="login-btn">Masuk</button>
                    </form>
                    <div id="login-error" class="hidden mt-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm"></div>
                </div>
            </div>
        </div>`;
    }

    async function handleLogin(e) {
        e.preventDefault();
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;
        const errorEl = document.getElementById('login-error');
        try {
            await login(email, password);
            navigate('dashboard');
        } catch (err) {
            if (errorEl) {
                errorEl.textContent = err.message || 'Login gagal';
                errorEl.classList.remove('hidden');
                errorEl.classList.add('shake');
                setTimeout(() => errorEl.classList.remove('shake'), 500);
            }
        }
    }

    // ============================================================
    // REGISTER
    // ============================================================
    function renderRegister() {
        if (appState.isAuthenticated) { navigate('dashboard'); return ''; }
        return `
        <div class="min-h-screen flex">
            <div class="hidden lg:flex w-1/2 hero-gradient items-center justify-center p-12 relative overflow-hidden">
                <div class="absolute inset-0 opacity-20"><div class="absolute top-1/4 right-1/4 w-96 h-96 bg-amber-500 rounded-full blur-[120px]"></div></div>
                <div class="relative z-10 text-center max-w-md">
                    <div class="text-8xl mb-6">💪</div>
                    <h2 class="text-3xl font-bold text-white mb-4">Mulai Perubahanmu</h2>
                    <p class="text-gray-400">Bergabung dengan SmokeGuard dan mulailah hidup sehat bebas rokok.</p>
                </div>
            </div>
            <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8">
                <div class="max-w-sm w-full">
                    <a href="#" onclick="navigate('landing');return false" class="flex items-center gap-2 mb-8">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xl font-bold text-secondary-900">Smoke<span class="text-red-600">Guard</span></span>
                    </a>
                    <h1 class="text-3xl font-bold text-secondary-900 mb-2">Daftar</h1>
                    <p class="text-gray-500 mb-8">Buat akun SmokeGuard Anda</p>
                    <div id="register-error" class="hidden bg-red-50 text-red-600 p-3 rounded-xl mb-4 text-sm"></div>
                    <form onsubmit="handleRegister(event)" class="space-y-5">
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label><input type="text" id="reg-name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="Nama Anda" required></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" id="reg-email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="nama@email.com" required></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" id="reg-password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="Min. 8 karakter" required></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label><input type="password" id="reg-password-confirm" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="Ulangi password" required></div>
                        <button type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white font-semibold text-lg">Daftar</button>
                    </form>
                    <p class="text-center mt-6 text-gray-500">Sudah punya akun? <a href="#" onclick="navigate('login');return false" class="text-red-600 font-semibold hover:underline">Masuk</a></p>
                </div>
            </div>
        </div>`;
    }

    async function handleRegister(e) {
        e.preventDefault();
        const name = document.getElementById('reg-name').value;
        const email = document.getElementById('reg-email').value;
        const password = document.getElementById('reg-password').value;
        const confirm = document.getElementById('reg-password-confirm').value;
        const errorEl = document.getElementById('register-error');
        if (password !== confirm) {
            if (errorEl) { errorEl.textContent = 'Password tidak cocok'; errorEl.classList.remove('hidden'); }
            return;
        }
        try {
            await register({ name, email, password, password_confirmation: confirm });
            await login(email, password);
            navigate('dashboard');
        } catch (err) {
            if (errorEl) { errorEl.textContent = err.message || 'Registrasi gagal'; errorEl.classList.remove('hidden'); }
        }
    }

    // ============================================================
    // DASHBOARD LAYOUT (used by dashboard, statistics, articles, detection, profile)
    // ============================================================
    function getDashboardSidebar() {
        const items = [
            { page: 'dashboard', label: 'Dashboard', icon: '📊' },
            { page: 'statistics', label: 'Statistik', icon: '📈' },
            { page: 'cigarette', label: 'Manajemen Rokok', icon: '🚬' },
            { page: 'journey', label: 'Perjalanan Berhenti', icon: '🎯' },
            { page: 'articles', label: 'Artikel', icon: '📚' },
            { page: 'detection', label: 'Deteksi', icon: '🎥' },
            { page: 'profile', label: 'Profil', icon: '👤' },
        ];
        return items.map(item => `
            <a href="#" onclick="navigate('${item.page}');return false" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all ${appState.page === item.page ? 'bg-gradient-to-r from-red-600 to-red-800 text-white shadow-lg' : 'text-gray-400 hover:text-white hover:bg-white/5'}">
                <span>${item.icon}</span>
                <span class="font-medium">${item.label}</span>
            </a>
        `).join('');
    }

    function getDashboardShell(content) {
        const user = appState.user || { name: 'User', email: '', role: 'user' };
        return `
        <div class="min-h-screen bg-secondary-50 flex relative">
            <div class="fixed inset-y-0 left-0 z-40 w-72 hero-gradient transform transition-transform duration-300 translate-x-0 flex flex-col" id="sidebar">
                <div class="p-6 border-b border-white/10">
                    <a href="#" onclick="navigate('dashboard');return false" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xl font-bold text-white">Smoke<span class="text-red-500">Guard</span></span>
                    </a>
                </div>
                <nav class="flex-1 p-4 space-y-1">${getDashboardSidebar()}</nav>
                <div class="p-4 border-t border-white/10">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-amber-500 flex items-center justify-center text-white font-bold">${user.name?.[0] || 'U'}</div>
                        <div><div class="text-white text-sm font-medium">${user.name}</div><div class="text-gray-500 text-xs">${user.email}</div></div>
                    </div>
                    <button onclick="logout()" class="flex items-center gap-2 text-gray-400 hover:text-red-400 transition w-full px-4 py-2 rounded-xl hover:bg-white/5 text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </div>
            </div>
            <div class="flex-1 lg:ml-72">
                <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-xl border-b border-gray-100">
                    <div class="flex items-center justify-between px-6 h-16">
                        <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div class="flex-1"></div>
                        <div class="flex items-center gap-4">
                            <div class="relative p-2 rounded-xl hover:bg-gray-100 cursor-pointer" onclick="navigate('detection');showWarning()">
                                <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                        </div>
                    </div>
                </header>
                <main class="p-6 fade-in">${content}</main>
            </div>
        </div>`;
    }

    // ============================================================
    // DASHBOARD
    // ============================================================
    function renderDashboard() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        const user = appState.user || { name: 'User' };
        const today = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        return getDashboardShell(`
            <div class="mb-8"><h1 class="text-3xl font-bold text-secondary-900">Halo, ${user.name?.split(' ')[0] || 'Pengguna'}!</h1><p class="text-gray-500 mt-1">${today}</p></div>
            <div class="grid lg:grid-cols-4 gap-6 mb-8">
                <div class="lg:col-span-1 bg-gradient-to-br from-red-600 to-red-800 rounded-2xl p-6 text-white">
                    <div class="text-center">
                        <div id="dash-healthscore" class="text-5xl font-bold mb-2">--</div>
                        <div class="text-red-200 text-sm">Health Score</div>
                        <div class="mt-4 w-full bg-white/20 rounded-full h-2"><div id="dash-healthbar" class="bg-white rounded-full h-2 transition-all" style="width:0%"></div></div>
                        <div id="dash-healthlabel" class="mt-2 text-xs text-red-200">Memuat...</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl mb-4">📊</div><div id="dash-today" class="text-3xl font-bold text-secondary-900">--</div><div class="text-gray-500 text-sm mt-1">Deteksi Hari Ini</div></div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4">📈</div><div id="dash-week" class="text-3xl font-bold text-secondary-900">--</div><div class="text-gray-500 text-sm mt-1">Minggu Ini</div></div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4">📉</div><div id="dash-month" class="text-3xl font-bold text-secondary-900">--</div><div class="text-gray-500 text-sm mt-1">Bulan Ini</div></div>
            </div>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Aktivitas 7 Hari</h3>
                    <div id="dash-week-chart" class="flex items-end justify-between h-40 gap-2"><div class="w-full text-center text-gray-400 text-sm">Memuat...</div></div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Aktivitas Hari Ini</h3>
                    <div id="dash-today-activity" class="max-h-56 overflow-y-auto"><div class="text-center py-4 text-gray-500 text-sm">Memuat...</div></div>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm mt-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-secondary-900">Ringkasan Pengeluaran</h3>
                    <a href="#" onclick="navigate('cigarette');return false" class="text-sm text-red-500 font-medium hover:text-red-700">Kelola →</a>
                </div>
                <div id="dash-spending" class="text-center py-4"><div class="text-4xl mb-2">💰</div><p class="text-gray-500 text-sm">Memuat...</p></div>
            </div>
        `);
    }

    async function loadDashboardStats() {
        try {
            const [dash, today, weekly, detections] = await Promise.all([
                api('/statistics/dashboard'),
                api('/stats/today'),
                api('/stats/weekly'),
                api('/detections?per_page=50'),
            ]);

            const dd = dash.data?.data || {};
            const td = today.data?.data || {};
            const wk = weekly.data?.data || [];

            // Health score
            const hs = dd.health_score || 85;
            document.getElementById('dash-healthscore').textContent = hs;
            document.getElementById('dash-healthbar').style.width = hs + '%';
            document.getElementById('dash-healthlabel').textContent = hs > 70 ? 'Baik' : hs > 40 ? 'Sedang' : 'Buruk';

            // Counts
            document.getElementById('dash-today').textContent = td.count || dd.total_detections || 0;
            document.getElementById('dash-week').textContent = dd.weekly_detections || 0;
            document.getElementById('dash-month').textContent = dd.monthly_detections || 0;

            // Spending
            const spend = dd.estimated_spending || 0;
            document.getElementById('dash-spending').innerHTML = '<div class="text-3xl font-bold text-secondary-900">Rp ' + spend.toLocaleString('id-ID') + '</div><div class="text-gray-500 text-sm mt-1">Estimasi total pengeluaran rokok</div>';

            // Weekly chart
            const dayNames = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
            const bars = Array.from({length:7}, (_,i) => {
                const dayLabel = dayNames[i];
                const dayData = wk.find(d => {
                    const date = new Date(d.date + 'T00:00:00');
                    return date.getDay() === i;
                });
                const count = dayData ? (dayData.count || dayData.total || 0) : 0;
                const h = Math.max(8, count * 25);
                return '<div class="flex-1 flex flex-col items-center gap-2"><div class="w-full rounded-lg bg-gradient-to-t from-red-500 to-red-300" style="height:' + h + 'px"></div><span class="text-xs text-gray-500">' + dayLabel + '</span></div>';
            });
            document.getElementById('dash-week-chart').innerHTML = bars.join('');

            // Today activity
            const todayAct = document.getElementById('dash-today-activity');
            if (todayAct && wk.length > 0) {
                const todayStr = new Date().toISOString().slice(0,10);
                const todayData = wk.find(d => d.date === todayStr);
                const todayCount = todayData ? (todayData.count || todayData.total || 0) : 0;
                if (todayCount > 0) {
                    const todayItems = detections?.filter ? detections.filter(d => {
                        const dt = new Date(d.detected_at).toISOString().slice(0,10);
                        return dt === todayStr;
                    }) : [];
                    if (todayItems.length > 0) {
                        todayAct.innerHTML = todayItems.slice(0, 15).map(d => {
                            const icon = d.detected_object === 'rokok' ? '🚭' : (d.detected_object === 'waspada' ? '⚠️' : '✅');
                            const color = d.detected_object === 'rokok' ? 'text-red-600' : (d.detected_object === 'waspada' ? 'text-amber-600' : 'text-green-600');
                            const label = d.detected_object === 'rokok' ? 'Merokok' : (d.detected_object === 'waspada' ? 'Waspada' : 'Aman');
                            const t = new Date(d.detected_at).toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
                            return '<div class="flex items-center gap-2 py-1.5 border-b border-gray-50 last:border-0"><span>' + icon + '</span><span class="text-sm ' + color + ' font-medium">' + label + '</span><span class="text-xs text-gray-400 ml-auto">' + t + '</span></div>';
                        }).join('');
                        return;
                    }
                }
                todayAct.innerHTML = '<div class="text-center py-4 text-gray-500 text-sm">Belum ada aktivitas hari ini</div>';
            }
        } catch(e) {
            console.warn(e);
            document.getElementById('dash-healthscore').textContent = '--';
        }
    }

    // ============================================================
    // STATISTICS
    // ============================================================
    function renderStatistics() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        return getDashboardShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Statistik</h1>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Grafik Mingguan</h3>
                    <div id="stats-week-chart" class="flex items-end justify-between h-48 gap-2"><div class="w-full text-center text-gray-400 text-sm">Memuat...</div></div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Statistik Bulanan</h3>
                    <div id="stats-monthly" class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📊</div><p class="text-sm">Memuat...</p></div>
                </div>
            </div>
        `);
    }

    async function loadStatisticsData() {
        try {
            const [weekly, monthly, dash] = await Promise.all([
                api('/statistics/weekly'),
                api('/statistics/monthly'),
                api('/statistics/dashboard'),
            ]);

            const wk = weekly.data?.data || [];
            const mo = monthly.data?.data || [];
            const dd = dash.data?.data || {};

            // Weekly chart
            const dayNames = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
            const bars = Array.from({length:7}, (_,i) => {
                const dayData = wk.find(d => { const dt = new Date(d.date+'T00:00:00'); return dt.getDay() === i; });
                const count = dayData ? (dayData.count || dayData.total || 0) : 0;
                const h = Math.max(10, count * 30);
                return '<div class="flex-1 flex flex-col items-center gap-2"><div class="w-full rounded-lg bg-gradient-to-t from-red-500 to-red-300" style="height:' + h + 'px"></div><span class="text-xs text-gray-500">' + dayNames[i] + '</span><span class="text-xs font-semibold text-secondary-900">' + count + '</span></div>';
            });
            document.getElementById('stats-week-chart').innerHTML = bars.join('');

            // Monthly summary
            const totalMonth = mo.reduce((s,d) => s + (d.count || d.total || 0), 0);
            const totalWeek = wk.reduce((s,d) => s + (d.count || d.total || 0), 0);
            const totalAll = dd.total_detections || 0;
            document.getElementById('stats-monthly').innerHTML = `
                <div class="grid grid-cols-3 gap-4">
                    <div class="p-4 bg-red-50 rounded-xl"><div class="text-2xl font-bold text-red-600">${totalWeek}</div><div class="text-xs text-gray-500 mt-1">Minggu Ini</div></div>
                    <div class="p-4 bg-amber-50 rounded-xl"><div class="text-2xl font-bold text-amber-600">${totalMonth}</div><div class="text-xs text-gray-500 mt-1">Bulan Ini</div></div>
                    <div class="p-4 bg-blue-50 rounded-xl"><div class="text-2xl font-bold text-blue-600">${totalAll}</div><div class="text-xs text-gray-500 mt-1">Total</div></div>
                </div>
                <div class="mt-6 p-4 bg-gray-50 rounded-xl"><div class="text-sm text-gray-600">Estimasi pengeluaran: <strong class="text-secondary-900">Rp ${(dd.estimated_spending || 0).toLocaleString('id-ID')}</strong></div></div>
            `;
        } catch {}
    }

    // ============================================================
    // CIGARETTE MANAGEMENT (Budget & Expense)
    // ============================================================
    function renderCigaretteManagement() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        return getDashboardShell(`
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-secondary-900">Manajemen Rokok</h1></div>
            <div class="grid lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-red-600 to-red-800 rounded-2xl p-6 text-white card-hover">
                    <div class="text-3xl mb-2">🚬</div>
                    <div id="cig-total-sticks" class="text-4xl font-bold mb-1">--</div>
                    <div class="text-red-200 text-sm">Total Rokok</div>
                </div>
                <div class="bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl p-6 text-white card-hover">
                    <div class="text-3xl mb-2">💰</div>
                    <div id="cig-total-spend" class="text-4xl font-bold mb-1">--</div>
                    <div class="text-amber-200 text-sm">Total Pengeluaran</div>
                </div>
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 text-white card-hover">
                    <div class="text-3xl mb-2">📅</div>
                    <div id="cig-today-sticks" class="text-4xl font-bold mb-1">--</div>
                    <div class="text-blue-200 text-sm">Hari Ini</div>
                </div>
            </div>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Anggaran Bulanan</h3>
                    <div id="cig-budget-section" class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📋</div><p class="text-sm">Memuat...</p></div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Pengaturan Harga</h3>
                    <form id="cig-settings-form" onsubmit="saveCigaretteSettings(event)" class="space-y-4">
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Harga per Bungkus (Rp)</label><input type="number" id="cig-price" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="36000"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Isi per Bungkus (batang)</label><input type="number" id="cig-per-pack" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="12"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Anggaran Bulanan (Rp)</label><input type="number" id="cig-budget" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" placeholder="500000"></div>
                        <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold w-full">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm mt-6">
                <h3 class="text-lg font-semibold text-secondary-900 mb-4">Riwayat Deteksi (7 Hari Terakhir)</h3>
                <div id="cig-history" class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📊</div><p class="text-sm">Memuat...</p></div>
            </div>
        `);
    }

    async function loadCigaretteData() {
        try {
            const [dashRes, weeklyRes, profileRes, detectionsRes] = await Promise.all([
                api('/statistics/dashboard'),
                api('/stats/weekly'),
                api('/profile'),
                api('/detections?per_page=50'),
            ]);

            const dash = dashRes.data?.data || {};
            const weekly = weeklyRes.data?.data || [];
            const profile = profileRes.data?.data || {};
            const detections = detectionsRes.data?.data || [];

            // Count only 'rokok' detections
            const totalRokok = dash.total_detections || detections.filter(d => d.detected_object === 'rokok').length;
            const todayRokok = detections.filter(d => {
                if (d.detected_object !== 'rokok') return false;
                const t = new Date(d.detected_at);
                const n = new Date();
                return t.toDateString() === n.toDateString();
            }).length;

            const pricePerPack = parseFloat(profile.cigarette_price_per_pack) || 36000;
            const sticksPerPack = parseInt(profile.cigarettes_per_pack) || 12;
            const monthlyBudget = parseFloat(profile.monthly_budget) || 500000;
            const costPerStick = pricePerPack / sticksPerPack;
            const totalSpend = totalRokok * costPerStick;
            const todaySpend = todayRokok * costPerStick;

            // Fill stats
            document.getElementById('cig-total-sticks').textContent = totalRokok.toLocaleString('id-ID');
            document.getElementById('cig-total-spend').textContent = 'Rp ' + totalSpend.toLocaleString('id-ID');
            document.getElementById('cig-today-sticks').textContent = todayRokok;

            // Fill settings form
            document.getElementById('cig-price').value = pricePerPack;
            document.getElementById('cig-per-pack').value = sticksPerPack;
            document.getElementById('cig-budget').value = monthlyBudget;

            // Budget progress
            const budgetPct = Math.min(100, (totalSpend / monthlyBudget) * 100);
            const budgetColor = budgetPct > 90 ? '#EF4444' : budgetPct > 60 ? '#F59E0B' : '#22C55E';
            const projectedMonthly = (totalSpend / (new Date().getDate() || 1)) * 30;
            document.getElementById('cig-budget-section').innerHTML = `
                <div class="mb-4"><div class="flex justify-between text-sm mb-1"><span>Terpakai</span><span>Rp ${totalSpend.toLocaleString('id-ID')} / Rp ${monthlyBudget.toLocaleString('id-ID')}</span></div><div class="w-full bg-gray-100 rounded-full h-3"><div class="rounded-full h-3 transition-all" style="width:${budgetPct}%;background:${budgetColor}"></div></div><div class="text-xs text-gray-500 mt-1">${Math.round(budgetPct)}% dari anggaran bulanan</div></div>
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <div class="p-3 bg-gray-50 rounded-xl"><div class="text-xs text-gray-500">Per batang</div><div class="text-sm font-bold text-secondary-900">Rp ${Math.round(costPerStick).toLocaleString('id-ID')}</div></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><div class="text-xs text-gray-500">Proyeksi bulan ini</div><div class="text-sm font-bold ${projectedMonthly > monthlyBudget ? 'text-red-600' : 'text-green-600'}">Rp ${Math.round(projectedMonthly).toLocaleString('id-ID')}</div></div>
                </div>
            `;

            // History table
            if (weekly.length === 0) {
                document.getElementById('cig-history').innerHTML = '<div class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📊</div><p class="text-sm">Belum ada data deteksi minggu ini</p></div>';
            } else {
                const rows = weekly.map(d => {
                    const date = new Date(d.date + 'T00:00:00');
                    const dayName = date.toLocaleDateString('id-ID', { weekday: 'long' });
                    const count = d.count || d.total || 0;
                    const spend = count * costPerStick;
                    return '<tr class="border-b border-gray-50"><td class="p-3 text-sm text-gray-800">' + dayName + '</td><td class="p-3 text-sm text-gray-600">' + date.toLocaleDateString('id-ID') + '</td><td class="p-3 text-sm font-semibold text-secondary-900">' + count + '</td><td class="p-3 text-sm text-gray-600">Rp ' + Math.round(spend).toLocaleString('id-ID') + '</td></tr>';
                }).join('');
                document.getElementById('cig-history').innerHTML = '<div class="overflow-x-auto"><table class="w-full"><thead><tr class="border-b border-gray-100"><th class="text-left p-3 text-sm font-semibold text-gray-600">Hari</th><th class="text-left p-3 text-sm font-semibold text-gray-600">Tanggal</th><th class="text-left p-3 text-sm font-semibold text-gray-600">Batang</th><th class="text-left p-3 text-sm font-semibold text-gray-600">Biaya</th></tr></thead><tbody>' + rows + '</tbody></table></div>';
            }
        } catch { }
    }

    async function saveCigaretteSettings(e) {
        e.preventDefault();
        try {
            const price = document.getElementById('cig-price').value;
            const sticks = document.getElementById('cig-per-pack').value;
            const budget = document.getElementById('cig-budget').value;
            await api('/profile', {
                method: 'PUT',
                body: {
                    cigarette_price_per_pack: parseFloat(price) || 36000,
                    cigarettes_per_pack: parseInt(sticks) || 12,
                    monthly_budget: parseFloat(budget) || 500000,
                }
            });
            loadCigaretteData();
        } catch (err) {
            alert('Gagal menyimpan: ' + err.message);
        }
    }

    // ============================================================
    // ARTICLES
    // ============================================================
    function renderArticles() {
        return getDashboardShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Artikel Edukasi</h1>
            <div class="flex gap-2 mb-8 overflow-x-auto scrollbar-hide">
                ${['Semua','Bahaya Rokok','Cara Berhenti','Dampak Asap','Kisah Mantan','Kesehatan Paru'].map((c,i) => `<button class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all ${i===0 ? 'bg-red-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200'}" onclick="filterArticles(${i})">${c}</button>`).join('')}
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="articles-grid">
                <div class="col-span-3 text-center py-16"><div class="text-6xl mb-4">📚</div><p class="text-gray-500">Memuat artikel...</p></div>
            </div>
        `);
    }

    function getHealthLink(category) {
        const links = {
            'bahaya_rokok': 'https://www.halodoc.com/artikel/ini-bahaya-merokok-bagi-kesehatan-tubuh',
            'cara_berhenti': 'https://www.alodokter.com/berhenti-merokok',
            'dampak_asap': 'https://www.halodoc.com/artikel/bahaya-asap-rokok-bagi-perokok-pasif',
            'kisah_mantan': 'https://hellosehat.com/berhenti-merokok/kisah-sukses-berhenti-merokok/',
            'kesehatan_paru': 'https://www.alodokter.com/penyakit-paru-obstruktif-kronis',
        };
        return links[category] || 'https://www.halodoc.com/';
    }

    async function loadArticles() {
        try {
            const res = await api('/articles');
            const list = res.data?.data || res.data || res || [];
            const articles = Array.isArray(list) ? list : [];
            const grid = document.getElementById('articles-grid');
            if (!grid) return;
            if (articles.length === 0) {
                grid.innerHTML = '<div class="col-span-3 text-center py-16"><div class="text-6xl mb-4">📚</div><p class="text-gray-500">Belum ada artikel</p></div>';
                return;
            }
            grid.innerHTML = articles.map(a => `
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden card-hover cursor-pointer" onclick="showArticleModal(${a.id})">
                    <div class="h-48 overflow-hidden bg-gradient-to-br from-red-100 to-amber-50">${a.image_path ? '<img src="' + a.image_path.replace(/&/g,'&amp;') + '" alt="' + a.title + '" class="w-full h-full object-cover" loading="lazy">' : '<div class="w-full h-full flex items-center justify-center"><span class="text-6xl">📄</span></div>'}</div>
                    <div class="p-5">
                        <span class="text-xs font-semibold text-red-500 uppercase tracking-wider">${(a.category || '').replace(/_/g, ' ')}</span>
                        <h3 class="text-lg font-semibold text-secondary-900 mt-1 mb-2">${a.title}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">${a.excerpt || ''}</p>
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-400">${a.author || 'SmokeGuard'}</span>
                            <span class="text-xs text-red-500 font-medium">Baca selengkapnya →</span>
                        </div>
                    </div>
                </div>
            `).join('');
        } catch { 
            const grid = document.getElementById('articles-grid');
            if (grid) grid.innerHTML = '<div class="col-span-3 text-center py-16"><div class="text-6xl mb-4">📚</div><p class="text-gray-500">Gagal memuat artikel</p></div>';
        }
    }

    async function showArticleModal(id) {
        const existing = document.getElementById('article-modal');
        if (existing) existing.remove();

        let title = 'Artikel', cat = '', fullContent = 'Memuat...', imgSrc = null, catKey = '';
        try {
            const res = await api('/articles/' + id);
            const a = res.data;
            if (a) {
                title = a.title;
                cat = (a.category || '').replace(/_/g, ' ');
                fullContent = a.content || a.excerpt || '';
                imgSrc = a.image_path || null;
                catKey = a.category || '';
            }
        } catch {
            fullContent = 'Gagal memuat artikel.';
        }

        const healthUrl = getHealthLink(catKey);

        const modal = document.createElement('div');
        modal.id = 'article-modal';
        modal.className = 'fixed inset-0 z-50 modal-overlay flex items-center justify-center p-4';
        modal.innerHTML = `
            <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl slide-up" onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-secondary-900">${title}</h2>
                    <button onclick="document.getElementById('article-modal').remove()" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200">&times;</button>
                </div>
                ${imgSrc ? '<div class="w-full h-56 overflow-hidden bg-gradient-to-br from-red-100 to-amber-50"><img src="' + imgSrc + '" alt="' + title + '" class="w-full h-full object-cover"></div>' : ''}
                <div class="p-6">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 mb-4">${cat}</span>
                    <div class="text-gray-700 leading-relaxed whitespace-pre-line mb-6">${fullContent}</div>
                    <a href="${healthUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white font-semibold btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Sumber Edukasi Kesehatan
                    </a>
                </div>
            </div>
        `;
        modal.onclick = () => modal.remove();
        document.body.appendChild(modal);
    }

    function filterArticles(idx) {
        document.querySelectorAll('[onclick*="filterArticles"]').forEach((b, i) => {
            b.className = 'px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all ' + (i === idx ? 'bg-red-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200');
        });
    }

    async function loadDetectionHistory() {
        try {
            const res = await api('/detections?per_page=30');
            const list = res.data?.data || [];
            const el = document.getElementById('detections-list');
            const badge = document.getElementById('detect-count-badge');
            if (!el) return;

            const today = new Date().toDateString();
            const todayCount = list.filter(d => new Date(d.detected_at).toDateString() === today).length;
            if (badge) badge.textContent = todayCount + ' hari ini';

            if (list.length === 0) {
                el.innerHTML = '<div class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📋</div><p class="text-sm">Belum ada data deteksi</p></div>';
                return;
            }

            const rokokCount = list.filter(d => d.detected_object === 'rokok').length;
            const amanCount = list.filter(d => d.detected_object === 'aman').length;

            el.innerHTML = `
                <div class="flex gap-2 mb-4 text-xs">
                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full font-medium">Merokok ${rokokCount}</span>
                    <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full font-medium">Aman ${amanCount}</span>
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-medium">Total ${list.length}</span>
                </div>
                <div class="space-y-1.5 max-h-72 overflow-y-auto">${list.slice(0, 30).map(d => {
                    const isRokok = d.detected_object === 'rokok';
                    const isWaspada = d.detected_object === 'waspada';
                    const t = new Date(d.detected_at).toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
                    const dateStr = new Date(d.detected_at).toLocaleDateString('id-ID', { weekday:'short', day:'numeric', month:'short' });
                    const icon = isRokok ? '🚭' : (isWaspada ? '⚠️' : '✅');
                    const bg = isRokok ? 'bg-red-50' : (isWaspada ? 'bg-amber-50' : 'bg-green-50');
                    const color = isRokok ? 'text-red-600' : (isWaspada ? 'text-amber-600' : 'text-green-600');
                    const label = isRokok ? 'Merokok' : (isWaspada ? 'Waspada' : 'Aman');
                    return '<div class="flex items-center gap-2.5 p-2.5 rounded-xl ' + bg + '"><span>' + icon + '</span><div class="flex-1 min-w-0"><div class="text-sm font-medium ' + color + '">' + label + '</div><div class="text-xs text-gray-400 truncate">' + dateStr + ' ' + t + (d.confidence > 0 ? ' · ' + d.confidence + '%' : '') + '</div></div></div>';
                }).join('')}</div>
            `;
        } catch {}
    }

    // ============================================================
    // JOURNEY (Perjalanan Berhenti Merokok)
    // ============================================================
    function renderJourney() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        const qd = localStorage.getItem('smokeguard_quit_date');
        const hasQuitDate = !!qd;
        return getDashboardShell(`
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-secondary-900">Perjalanan Berhenti</h1></div>
            <div class="grid lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-green-500 to-emerald-700 rounded-2xl p-6 text-white card-hover text-center">
                    <div class="text-3xl mb-1">⏱️</div>
                    <div id="jrn-free-time" class="text-3xl font-bold mb-1">--</div>
                    <div class="text-green-200 text-xs">Bebas Rokok</div>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-indigo-700 rounded-2xl p-6 text-white card-hover text-center">
                    <div class="text-3xl mb-1">💰</div>
                    <div id="jrn-money-saved" class="text-3xl font-bold mb-1">--</div>
                    <div class="text-blue-200 text-xs">Uang Dihemat</div>
                </div>
                <div class="bg-gradient-to-br from-amber-500 to-orange-700 rounded-2xl p-6 text-white card-hover text-center">
                    <div class="text-3xl mb-1">🚬</div>
                    <div id="jrn-sticks-avoided" class="text-3xl font-bold mb-1">--</div>
                    <div class="text-amber-200 text-xs">Rokok Tidak Dihisap</div>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-violet-700 rounded-2xl p-6 text-white card-hover text-center">
                    <div class="text-3xl mb-1">❤️</div>
                    <div id="jrn-health" class="text-sm font-bold mb-1">--</div>
                    <div class="text-purple-200 text-xs">Pemulihan</div>
                </div>
            </div>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">${hasQuitDate ? 'Tanggal Berhenti' : 'Mulai Perjalanan'}</h3>
                    ${hasQuitDate ? `
                        <div class="text-center py-4">
                            <div class="text-5xl mb-3">🎉</div>
                            <div class="text-lg font-semibold text-secondary-900">Anda sudah ${getDaysSince(qd)} hari bebas rokok!</div>
                            <div class="text-sm text-gray-500 mt-1">Sejak ${new Date(qd).toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' })}</div>
                            <button onclick="resetQuitDate()" class="mt-4 text-sm text-red-500 hover:text-red-700">Atur ulang tanggal</button>
                        </div>
                    ` : `
                        <div class="text-center py-4">
                            <div class="text-5xl mb-3">🎯</div>
                            <p class="text-gray-600 mb-4">Tentukan kapan Anda memutuskan untuk berhenti merokok</p>
                            <form onsubmit="setQuitDate(event)" class="max-w-xs mx-auto space-y-3">
                                <input type="date" id="quit-date-input" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition" required>
                                <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold w-full">Mulai Hitung</button>
                            </form>
                        </div>
                    `}
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Capaian Kesehatan</h3>
                    <div id="jrn-milestones" class="space-y-3"><div class="text-center text-gray-500 py-4">Memuat...</div></div>
                </div>
            </div>
        `);
    }

    function getDaysSince(dateStr) {
        const start = new Date(dateStr);
        const now = new Date();
        return Math.floor((now - start) / (1000 * 60 * 60 * 24));
    }

    function setQuitDate(e) {
        e.preventDefault();
        const val = document.getElementById('quit-date-input').value;
        if (val) {
            localStorage.setItem('smokeguard_quit_date', val);
            navigate('journey');
        }
    }

    function resetQuitDate() {
        if (confirm('Hapus tanggal berhenti?')) {
            localStorage.removeItem('smokeguard_quit_date');
            navigate('journey');
        }
    }

    async function loadJourneyData() {
        const qd = localStorage.getItem('smokeguard_quit_date');
        if (!qd) return;

        const days = getDaysSince(qd);
        const sticksPerDay = parseInt(localStorage.getItem('smokeguard_sticks_per_day')) || 12;

        // Fetch profile for cost data
        let pricePerPack = 36000, sticksPerPack = 12;
        try {
            const p = await api('/profile');
            const prof = p.data?.data || {};
            pricePerPack = parseFloat(prof.cigarette_price_per_pack) || 36000;
            sticksPerPack = parseInt(prof.cigarettes_per_pack) || 12;
        } catch {}

        const costPerStick = pricePerPack / sticksPerPack;
        const sticksAvoided = days * sticksPerDay;
        const moneySaved = sticksAvoided * costPerStick;

        document.getElementById('jrn-free-time').textContent = days + ' hr';
        document.getElementById('jrn-money-saved').textContent = 'Rp ' + Math.round(moneySaved).toLocaleString('id-ID');
        document.getElementById('jrn-sticks-avoided').textContent = sticksAvoided.toLocaleString('id-ID');

        // Health milestones
        const milestones = [
            { time: 0.02, label: '20 menit', desc: 'Tekanan darah dan denyut nadi mulai normal', done: days >= 0 },
            { time: 8/24, label: '8 jam', desc: 'Kadar karbon monoksida dalam darah menurun 50%', done: days >= 0.34 },
            { time: 1, label: '24 jam', desc: 'Risiko serangan jantung mulai menurun', done: days >= 1 },
            { time: 2, label: '48 jam', desc: 'Indra perasa dan penciuman mulai membaik', done: days >= 2 },
            { time: 3, label: '72 jam', desc: 'Saluran bronkial mulai rileks, napas lebih lega', done: days >= 3 },
            { time: 7, label: '1 minggu', desc: 'Fungsi paru-paru meningkat, batuk berkurang', done: days >= 7 },
            { time: 14, label: '2 minggu', desc: 'Sirkulasi darah meningkat drastis', done: days >= 14 },
            { time: 30, label: '1 bulan', desc: 'Paru-paru mulai membersihkan tar dan lendir', done: days >= 30 },
            { time: 90, label: '3 bulan', desc: 'Fungsi paru-paru membaik hingga 30%', done: days >= 90 },
            { time: 365, label: '1 tahun', desc: 'Risiko penyakit jantung koroner turun 50%', done: days >= 365 },
        ];

        const nextMilestone = milestones.find(m => !m.done);
        const progressPct = nextMilestone ? Math.round((days / nextMilestone.time) * 100) : 100;

        document.getElementById('jrn-milestones').innerHTML = milestones.map(m => `
            <div class="flex items-center gap-3 p-3 rounded-xl ${m.done ? 'bg-green-50' : 'bg-gray-50'}">
                <div class="w-8 h-8 rounded-full flex items-center justify-center ${m.done ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400'}">${m.done ? '✓' : '○'}</div>
                <div class="flex-1">
                    <div class="text-sm font-medium ${m.done ? 'text-green-700' : 'text-gray-500'}">${m.label}</div>
                    <div class="text-xs ${m.done ? 'text-green-600' : 'text-gray-400'}">${m.desc}</div>
                </div>
            </div>
        `).join('') + (nextMilestone && !nextMilestone.done ? `
            <div class="p-3 bg-amber-50 rounded-xl text-center">
                <div class="text-xs text-amber-700 font-medium">Target berikutnya: ${nextMilestone.label}</div>
                <div class="w-full bg-amber-200 rounded-full h-2 mt-2"><div class="bg-amber-500 rounded-full h-2" style="width:${Math.min(100, progressPct)}%"></div></div>
                <div class="text-xs text-amber-600 mt-1">${days} / ${Math.round(nextMilestone.time)} hari</div>
            </div>
        ` : '<div class="p-3 bg-green-50 rounded-xl text-center text-green-700 font-semibold">🎉 Semua capaian tercapai!</div>');
    }

    // ============================================================
    // DETECTION
    // ============================================================
    function renderDetection() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        return getDashboardShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Deteksi Real-time</h1>
            <div id="warning-modal" class="hidden fixed inset-0 z-50 modal-overlay flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl slide-up">
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4"><span class="text-4xl">🚭</span></div>
                        <h2 class="text-3xl font-bold text-red-600 mb-2">PERINGATAN!</h2>
                        <p class="text-gray-600 text-lg mb-4">Anda terdeteksi sedang merokok.</p>
                        <p class="text-gray-500 text-sm mb-8">Merokok menyebabkan kanker paru-paru, penyakit jantung, stroke, PPOK, dan berbagai penyakit mematikan lainnya.</p>
                        <div class="flex gap-3 justify-center">
                            <button onclick="closeWarning()" class="px-6 py-3 rounded-xl text-white font-semibold btn-primary">Saya Mengerti</button>
                            <button onclick="closeWarning();navigate('articles')" class="px-6 py-3 rounded-xl font-semibold btn-outline">Lihat Dampaknya</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-secondary-900 rounded-2xl overflow-hidden border border-gray-800">
                    <div class="aspect-video bg-secondary-800 flex items-center justify-center relative">
                        <video id="cam-feed" autoplay playsinline muted class="absolute inset-0 w-full h-full object-cover hidden"></video>
                        <div class="text-center" id="cam-placeholder">
                            <div class="text-6xl mb-4"><span id="cam-icon">🎥</span></div>
                            <p class="text-gray-400" id="cam-status">Kamera tidak aktif</p>
                        </div>
                    </div>
                    <div class="p-4 border-t border-gray-800">
                        <button onclick="toggleDetection()" id="detect-btn" class="w-full py-3 rounded-xl font-semibold text-sm bg-white text-secondary-900 hover:bg-gray-100">Mulai Deteksi</button>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-secondary-900">Riwayat Deteksi</h3>
                        <span id="detect-count-badge" class="text-xs bg-red-50 text-red-600 px-3 py-1 rounded-full font-medium">${new Date().toLocaleDateString('id-ID', { day:'numeric', month:'short' })}</span>
                    </div>
                    <div id="detections-list" class="p-4 max-h-96 overflow-y-auto">
                        <div class="text-center py-8 text-gray-500"><div class="text-4xl mb-2">📋</div><p class="text-sm">Memuat riwayat...</p></div>
                    </div>
                </div>
            </div>
        `);
    }

    let isDetecting = false;
    let camStream = null;
    let detectInterval = null;
    let detectionCount = 0;

    async function toggleDetection() {
        const btn = document.getElementById('detect-btn');
        const status = document.getElementById('cam-status');
        const icon = document.getElementById('cam-icon');
        const video = document.getElementById('cam-feed');
        const placeholder = document.getElementById('cam-placeholder');
        if (!btn) return;

        if (isDetecting) {
            isDetecting = false;
            if (detectInterval) { clearInterval(detectInterval); detectInterval = null; }
            if (camStream) { camStream.getTracks().forEach(t => t.stop()); camStream = null; }
            if (video) { video.classList.add('hidden'); video.srcObject = null; }
            if (placeholder) placeholder.classList.remove('hidden');
            btn.textContent = 'Mulai Deteksi';
            btn.className = 'w-full py-3 rounded-xl font-semibold text-sm bg-white text-secondary-900 hover:bg-gray-100';
            if (status) { status.textContent = 'Kamera tidak aktif'; status.className = 'text-gray-400'; }
            if (icon) icon.textContent = '🎥';
            detectionCount = 0;
            return;
        }

        try {
            camStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } } });
            if (video) { video.srcObject = camStream; video.classList.remove('hidden'); }
            if (placeholder) placeholder.classList.add('hidden');
        } catch (e) {
            if (status) { status.textContent = 'Kamera tidak tersedia: ' + e.message; status.className = 'text-red-400'; }
            return;
        }

        isDetecting = true;
        btn.textContent = 'Hentikan Deteksi';
        btn.className = 'w-full py-3 rounded-xl font-semibold text-sm bg-red-500 text-white';
        if (status) { status.textContent = 'Menganalisis...'; status.className = 'text-green-400 font-semibold animate-pulse'; }
        if (icon) icon.textContent = '🎥';

        // Start frame analysis loop
        const canvas = document.createElement('canvas');
        canvas.width = 640;
        canvas.height = 480;
        const ctx = canvas.getContext('2d');

        const overlay = document.createElement('canvas');
        overlay.className = 'absolute inset-0 w-full h-full pointer-events-none';
        overlay.width = 640;
        overlay.height = 480;
        const videoContainer = video?.parentElement;
        if (videoContainer && !videoContainer.querySelector('canvas')) {
            videoContainer.appendChild(overlay);
        }
        const ovCtx = overlay.getContext('2d');

        let prevFrame = null;
        let smokeConfidence = 0;
        let detectionCount = 0;
        let lastSaveTime = 0;
        let lastState = null;

        // Add state badge + confidence bar
        const statusContainer = document.getElementById('cam-placeholder')?.parentElement;
        if (statusContainer) {
            const oldBar = document.getElementById('confidence-bar-wrap');
            if (oldBar) oldBar.remove();
            const barWrap = document.createElement('div');
            barWrap.id = 'confidence-bar-wrap';
            barWrap.className = 'px-4 pb-4';
            barWrap.innerHTML = `
                <div id="state-badge" class="flex items-center gap-2 mb-3">
                    <span id="state-dot" class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span id="state-label" class="text-sm font-semibold text-green-400">AMAN</span>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                    <span>Keyakinan</span>
                    <span id="conf-pct">0%</span>
                </div>
                <div class="w-full h-2 bg-secondary-800 rounded-full overflow-hidden">
                    <div id="conf-bar" class="h-full rounded-full transition-all duration-200" style="width:0%;background:#22C55E"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Aman</span>
                    <span>Waspada</span>
                    <span>Merokok</span>
                </div>
            `;
            statusContainer.after(barWrap);
        }

        function setState(state, score) {
            const dot = document.getElementById('state-dot');
            const label = document.getElementById('state-label');
            if (!dot || !label) return;
            if (state === 'MEROKOK') {
                dot.className = 'w-3 h-3 rounded-full bg-red-500 animate-pulse';
                label.className = 'text-sm font-bold text-red-400';
                label.textContent = '🔴 MEROKOK';
            } else if (state === 'WASPADA') {
                dot.className = 'w-3 h-3 rounded-full bg-yellow-500';
                label.className = 'text-sm font-semibold text-yellow-400';
                label.textContent = ' WASPADA ' + Math.round(score * 100) + '%';
            } else {
                dot.className = 'w-3 h-3 rounded-full bg-green-500';
                label.className = 'text-sm font-semibold text-green-400';
                label.textContent = ' AMAN';
            }
        }

        async function recordState(state, score, force) {
            const now = Date.now();
            // Save every 2s, or immediately on state change, or when forced
            if (!force && now - lastSaveTime < 2000 && state === lastState) return;
            lastSaveTime = now;
            lastState = state;

            const detectedObject = state === 'MEROKOK' ? 'rokok' : (state === 'WASPADA' ? 'waspada' : 'aman');
            const confidence = state === 'AMAN' ? 0 : Math.round(score * 100);

            const timestamp = new Date().toISOString();
            const timeLabel = new Date().toLocaleTimeString('id-ID');

            try {
                await api('/detections', {
                    method: 'POST',
                    body: {
                        detected_object: detectedObject,
                        confidence: confidence,
                        detected_at: timestamp,
                    }
                });
            } catch {}

            // Log to history panel
            const list = document.getElementById('detections-list');
            if (list) {
                const icon = state === 'MEROKOK' ? '🚭' : (state === 'WASPADA' ? '⚠️' : '✅');
                const bg = state === 'MEROKOK' ? 'bg-red-50' : (state === 'WASPADA' ? 'bg-amber-50' : 'bg-green-50');
                const color = state === 'MEROKOK' ? 'text-red-600' : (state === 'WASPADA' ? 'text-amber-600' : 'text-green-600');
                const label_text = state === 'MEROKOK' ? 'Merokok' : (state === 'WASPADA' ? 'Waspada' : 'Aman');
                const item = document.createElement('div');
                item.className = 'flex items-center gap-3 p-3 rounded-xl ' + bg + ' mb-1 slide-up';
                item.innerHTML = '<span class="text-lg">' + icon + '</span><div class="flex-1"><div class="text-sm font-medium ' + color + '">' + label_text + '</div><div class="text-xs text-gray-400">' + timeLabel + (confidence > 0 ? ' | ' + confidence + '%' : '') + '</div></div>';
                list.prepend(item);
                const maxItems = 50;
                while (list.children.length > maxItems) list.removeChild(list.lastChild);
                const empty = list.querySelector('.text-center.py-8');
                if (empty) empty.remove();
            }
        }

        detectInterval = setInterval(() => {
            if (!isDetecting || !video || video.readyState < 2) return;

            ctx.drawImage(video, 0, 0, 640, 480);
            const frameData = ctx.getImageData(0, 0, 640, 480);
            const pixels = frameData.data;

            ovCtx.clearRect(0, 0, 640, 480);

            // Draw ROI guide
            ovCtx.strokeStyle = 'rgba(255,255,255,0.06)';
            ovCtx.lineWidth = 1;
            ovCtx.setLineDash([4, 4]);
            ovCtx.strokeRect(140, 200, 360, 200);
            ovCtx.setLineDash([]);

            // ----- MOTION DETECTION (frame differencing) -----
            let motionPixels = 0;
            if (prevFrame) {
                for (let y = 200; y < 400; y += 3) {
                    for (let x = 180; x < 460; x += 3) {
                        const i = (y * 640 + x) * 4;
                        const dr = Math.abs(pixels[i] - prevFrame[i]);
                        const dg = Math.abs(pixels[i+1] - prevFrame[i+1]);
                        const db = Math.abs(pixels[i+2] - prevFrame[i+2]);
                        if (dr + dg + db > 50) motionPixels++;
                    }
                }
            }
            prevFrame = new Uint8Array(pixels);
            const motionRatio = motionPixels / ((200 * 280) / 9);

            // Draw motion heat
            if (motionRatio > 0.05) {
                ovCtx.fillStyle = 'rgba(255,255,100,0.08)';
                ovCtx.fillRect(180, 200, 280, 200);
            }

            // ----- SKIN COLOR (hand near mouth) -----
            let skinSpots = [];
            for (let y = 190; y < 410; y += 3) {
                for (let x = 160; x < 480; x += 3) {
                    const i = (y * 640 + x) * 4;
                    const r = pixels[i], g = pixels[i+1], b = pixels[i+2];
                    if (r > 90 && g > 35 && b > 15 && r > g && r > b &&
                        Math.max(r,g,b) - Math.min(r,g,b) > 12 &&
                        Math.abs(r-g) > 12) {
                        skinSpots.push({ x, y });
                    }
                }
            }

            // ----- CIGARETTE COLORS -----
            let whiteSpots = [], redSpots = [];
            for (let y = 180; y < 420; y += 3) {
                for (let x = 140; x < 500; x += 3) {
                    const i = (y * 640 + x) * 4;
                    const r = pixels[i], g = pixels[i+1], b = pixels[i+2];
                    if (r > 160 && g > 140 && b > 110 && r < 250 &&
                        Math.abs(r-g) < 45 && Math.abs(g-b) < 45) {
                        whiteSpots.push({ x, y });
                    }
                    if (r > 180 && g > 40 && g < 190 && b < 130 && r > g + 25) {
                        redSpots.push({ x, y });
                    }
                }
            }

            // Cluster helper
            function cluster(pts, rad) {
                const cs = [];
                pts.forEach(p => {
                    let f = false;
                    for (const c of cs) {
                        if ((p.x-c.x)*(p.x-c.x)+(p.y-c.y)*(p.y-c.y) < rad*rad) {
                            c.x=(c.x*c.c+p.x)/(c.c+1); c.y=(c.y*c.c+p.y)/(c.c+1); c.c++;
                            f=true; break;
                        }
                    }
                    if (!f) cs.push({x:p.x,y:p.y,c:1});
                });
                return cs;
            }

            const skinCluster = cluster(skinSpots, 35).filter(c => c.c > 3);
            const whiteCluster = cluster(whiteSpots, 35).filter(c => c.c > 2);
            const redCluster = cluster(redSpots, 25).filter(c => c.c > 2);

            const inROI = (c) => c.x > 190 && c.x < 450 && c.y > 230 && c.y < 390;
            const skinROI = skinCluster.filter(inROI);
            const whiteROI = whiteCluster.filter(inROI);
            const redROI = redCluster.filter(inROI);

            // Draw skin
            skinROI.forEach(c => {
                ovCtx.strokeStyle = 'rgba(255,200,150,0.35)';
                ovCtx.lineWidth = 1;
                ovCtx.strokeRect(c.x-10, c.y-10, 20, 20);
            });
            // Draw white
            whiteROI.forEach(c => {
                ovCtx.strokeStyle = 'rgba(200,200,200,0.4)';
                ovCtx.lineWidth = 1;
                ovCtx.strokeRect(c.x-10, c.y-4, 20, 8);
            });
            // Draw red
            redROI.forEach(c => {
                ovCtx.beginPath();
                ovCtx.arc(c.x, c.y, 6, 0, Math.PI * 2);
                ovCtx.fillStyle = 'rgba(255,80,0,0.35)';
                ovCtx.fill();
                ovCtx.strokeStyle = 'rgba(255,50,0,0.5)';
                ovCtx.lineWidth = 1;
                ovCtx.stroke();
            });

            // ----- COMPREHENSIVE SCORING -----
            const s = skinROI.length;
            const w = whiteROI.length;
            const r = redROI.length;

            let score = 0;
            let phase = 'Memantau...';

            // Primary: white + red together (cigarette)
            let hasCig = false;
            if (w >= 1 && r >= 1) {
                for (const wc of whiteROI) {
                    for (const rc of redROI) {
                        if ((wc.x-rc.x)*(wc.x-rc.x)+(wc.y-rc.y)*(wc.y-rc.y) < 2500) {
                            hasCig = true; break;
                        }
                    }
                    if (hasCig) break;
                }
            }

            if (hasCig) {
                // Cigarette detected clearly
                score = 0.6 + Math.min(0.35, (w + r) * 0.04 + (s > 0 ? 0.1 : 0));
                phase = 'Rokok';
            } else if (w >= 2 && s >= 1 && motionRatio > 0.08) {
                // Hand holding white object near mouth
                score = 0.5;
                phase = 'Memegang objek';
            } else if (s >= 2 && motionRatio > 0.12) {
                // Hand near mouth with motion
                score = 0.35;
                phase = 'Tangan ke mulut';
            } else if (w >= 2) {
                score = 0.25;
                phase = 'Benda putih';
            } else if (r >= 2) {
                score = 0.2;
                phase = 'Titik merah';
            } else if (motionRatio > 0.15 && s >= 1) {
                score = 0.15;
                phase = 'Gerakan tangan';
            } else if (motionRatio > 0.2) {
                score = 0.1;
                phase = 'Gerakan';
            }

            score = Math.min(1, score);

            // Determine state
            let state;
            if (score >= 0.5 || (hasCig && score >= 0.6)) state = 'MEROKOK';
            else if (score >= 0.2) state = 'WASPADA';
            else state = 'AMAN';

            // Update state badge
            setState(state, score);

            // ----- DRAW BOUNDING BOX -----
            if (score > 0.15) {
                const allPts = [...skinROI, ...whiteROI, ...redROI];
                if (allPts.length > 0) {
                    const ax = allPts.reduce((s,p) => s + p.x, 0) / allPts.length;
                    const ay = allPts.reduce((s,p) => s + p.y, 0) / allPts.length;
                    const bs = 45 + allPts.length * 4;

                    const boxColor = state === 'MEROKOK' ? '#EF4444' : (state === 'WASPADA' ? '#F59E0B' : '#22C55E');
                    const boxLabel = state === 'MEROKOK' ? '🔴 ' + phase + ' ' + Math.round(score*100) + '%'
                        : state === 'WASPADA' ? ' ' + phase + ' ' + Math.round(score*100) + '%'
                        : phase;

                    ovCtx.strokeStyle = boxColor;
                    ovCtx.lineWidth = 2;
                    ovCtx.strokeRect(ax - bs/2, ay - bs/2, bs, bs);
                    ovCtx.fillStyle = boxColor;
                    ovCtx.font = 'bold 12px monospace';
                    ovCtx.fillText(boxLabel, ax - bs/2, ay - bs/2 - 6);

                    if (state === 'MEROKOK') {
                        ovCtx.shadowColor = '#EF4444';
                        ovCtx.shadowBlur = 20;
                        ovCtx.strokeRect(ax - bs/2, ay - bs/2, bs, bs);
                        ovCtx.shadowBlur = 0;
                    }
                }
            }

            // ----- CONFIDENCE -----
            const st = document.getElementById('cam-status');
            if (state === 'MEROKOK') {
                smokeConfidence = Math.min(5, smokeConfidence + 0.12);
                detectionCount++;
                if (st) { st.textContent = phase + ' (' + Math.round(score*100) + '%)'; st.className = 'text-red-400 font-bold animate-pulse'; }
            } else if (state === 'WASPADA') {
                smokeConfidence = Math.max(0, smokeConfidence + 0.02);
                detectionCount = Math.max(0, detectionCount - 1);
                if (st) { st.textContent = phase + ' (' + Math.round(score*100) + '%)'; st.className = 'text-yellow-400 font-semibold'; }
            } else {
                smokeConfidence = Math.max(0, smokeConfidence - 0.15);
                detectionCount = Math.max(0, detectionCount - 2);
                if (st) { st.textContent = 'Aman'; st.className = 'text-green-400'; }
            }

            // Confidence bar
            const confBar = document.getElementById('conf-bar');
            const confPct = document.getElementById('conf-pct');
            if (confBar) {
                const pct = Math.min(100, Math.round(smokeConfidence * 20));
                confBar.style.width = pct + '%';
                confBar.style.background = pct > 70 ? '#EF4444' : (pct > 40 ? '#F59E0B' : '#22C55E');
                if (confPct) confPct.textContent = pct + '%';
            }

            // Save this frame result to history (every 2s or on state change)
            recordState(state, score);

            // Save and alert on MEROKOK
            if (state === 'MEROKOK' && smokeConfidence >= 3.5 && detectionCount >= 4) {
                showWarning();
                smokeConfidence = 0;
                recordState('MEROKOK', score, true);
            }

        }, 500);
    }

    function showWarning() {
        const modal = document.getElementById('warning-modal');
        if (modal) modal.classList.remove('hidden');
    }
    function closeWarning() {
        const modal = document.getElementById('warning-modal');
        if (modal) modal.classList.add('hidden');
    }

    // ============================================================
    // PROFILE
    // ============================================================
    function renderProfile() {
        if (!appState.isAuthenticated) { navigate('login'); return ''; }
        const user = appState.user || { name: 'User', email: '' };
        return getDashboardShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Profil</h1>
            <div class="max-w-2xl">
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-red-500 to-amber-500 flex items-center justify-center text-white text-3xl font-bold">${user.name?.[0] || 'U'}</div>
                        <div><h2 class="text-2xl font-bold text-secondary-900">${user.name}</h2><p class="text-gray-500">${user.email}</p></div>
                    </div>
                    <form onsubmit="updateProfile(event)" class="space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama</label><input type="text" id="profile-name" value="${user.name || ''}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" id="profile-email" value="${user.email || ''}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition"></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label><input type="text" id="profile-phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Bio</label><textarea rows="3" id="profile-bio" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition resize-none"></textarea></div>
                        <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold">Simpan Profil</button>
                    </form>
                </div>
            </div>
        `);
    }

    async function updateProfile(e) {
        e.preventDefault();
        try {
            await api('/profile', { method: 'PUT', body: { name: document.getElementById('profile-name').value, email: document.getElementById('profile-email').value } });
            alert('Profil berhasil disimpan!');
            await fetchUser();
        } catch (err) {
            alert('Gagal menyimpan profil: ' + err.message);
        }
    }

    // ============================================================
    // ADMIN LAYOUT + PAGES
    // ============================================================
    function getAdminSidebar() {
        const items = [
            { page: 'admin-dashboard', label: 'Dashboard', icon: '📊' },
            { page: 'admin-users', label: 'Pengguna', icon: '👥' },
            { page: 'admin-articles', label: 'Artikel', icon: '📝' },
            { page: 'admin-images', label: 'Gambar', icon: '🖼️' },
            { page: 'admin-statistics', label: 'Statistik', icon: '📈' },
        ];
        return items.map(item => `
            <a href="#" onclick="navigate('${item.page}');return false" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all ${appState.page === item.page ? 'bg-gradient-to-r from-red-600 to-red-800 text-white shadow-lg' : 'text-gray-400 hover:text-white hover:bg-white/5'}">
                <span>${item.icon}</span>
                <span class="font-medium">${item.label}</span>
            </a>
        `).join('');
    }

    function getAdminShell(content) {
        const user = appState.user || { name: 'Admin', email: '' };
        return `
        <div class="min-h-screen bg-secondary-50 flex">
            <div class="fixed inset-y-0 left-0 z-40 w-72 hero-gradient transform transition-transform duration-300 translate-x-0 flex flex-col" id="admin-sidebar">
                <div class="p-6 border-b border-white/10">
                    <a href="#" onclick="navigate('admin-dashboard');return false" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-600 to-amber-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xl font-bold text-white">Admin</span>
                    </a>
                </div>
                <nav class="flex-1 p-4 space-y-1">${getAdminSidebar()}</nav>
                <div class="p-4 border-t border-white/10">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-red-500 flex items-center justify-center text-white font-bold">${user.name?.[0] || 'A'}</div>
                        <div><div class="text-white text-sm font-medium">${user.name}</div><span class="inline-block px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-xs font-medium">Admin</span></div>
                    </div>
                    <button onclick="logout()" class="flex items-center gap-2 text-gray-400 hover:text-red-400 transition w-full px-4 py-2 rounded-xl hover:bg-white/5 text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </div>
            </div>
            <div class="flex-1 lg:ml-72">
                <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-xl border-b border-gray-100">
                    <div class="flex items-center justify-between px-6 h-16">
                        <button onclick="document.getElementById('admin-sidebar').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </header>
                <main class="p-6 fade-in">${content}</main>
            </div>
        </div>`;
    }

    function renderAdminDashboard() {
        if (!appState.isAuthenticated || appState.user?.role !== 'admin') { navigate('login'); return ''; }
        return getAdminShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Dashboard Admin</h1>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-4">👥</div><div class="text-3xl font-bold text-secondary-900">2</div><div class="text-gray-500 text-sm mt-1">Total Pengguna</div></div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-2xl mb-4">📊</div><div class="text-3xl font-bold text-secondary-900">0</div><div class="text-gray-500 text-sm mt-1">Total Deteksi</div></div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-4">🔔</div><div class="text-3xl font-bold text-secondary-900">0</div><div class="text-gray-500 text-sm mt-1">Total Peringatan</div></div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover"><div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-2xl mb-4">✅</div><div class="text-3xl font-bold text-secondary-900">2</div><div class="text-gray-500 text-sm mt-1">Aktif Hari Ini</div></div>
            </div>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Deteksi Bulanan</h3>
                    <div class="flex items-end justify-between h-40 gap-2">${['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'].map(m => `<div class="flex-1 flex flex-col items-center gap-2"><div class="w-full rounded-lg bg-gradient-to-t from-red-500 to-red-300" style="height:${Math.random()*80+10}px"></div><span class="text-xs text-gray-500">${m}</span></div>`).join('')}</div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Pengguna Terbaru</h3>
                    <div class="space-y-3">
                        ${['Admin SmokeGuard','User Demo'].map((n, i) => `<div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50"><div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-400 to-amber-400 flex items-center justify-center text-white font-bold text-sm">${n[0]}</div><div class="flex-1"><div class="text-sm font-medium text-secondary-900">${n}</div><div class="text-xs text-gray-500">${i === 0 ? 'admin@smokeguard.com' : 'user@smokeguard.com'}</div></div><span class="text-xs text-gray-400">Aktif</span></div>`).join('')}
                    </div>
                </div>
            </div>
        `);
    }

    function renderAdminUsers() {
        if (!appState.isAuthenticated || appState.user?.role !== 'admin') { navigate('login'); return ''; }
        return getAdminShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Manajemen Pengguna</h1>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead><tr class="border-b border-gray-100"><th class="text-left p-4 text-sm font-semibold text-gray-600">Nama</th><th class="text-left p-4 text-sm font-semibold text-gray-600">Email</th><th class="text-left p-4 text-sm font-semibold text-gray-600">Role</th><th class="text-left p-4 text-sm font-semibold text-gray-600">Status</th></tr></thead>
                    <tbody>
                        <tr class="border-b border-gray-50"><td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-red-400 flex items-center justify-center text-white text-xs font-bold">A</div><span class="font-medium text-secondary-900">Admin SmokeGuard</span></div></td><td class="p-4 text-gray-500">admin@smokeguard.com</td><td class="p-4"><span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-600">Admin</span></td><td class="p-4"><span class="flex items-center gap-1 text-xs text-green-600"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Aktif</span></td></tr>
                        <tr class="border-b border-gray-50"><td class="p-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-400 flex items-center justify-center text-white text-xs font-bold">U</div><span class="font-medium text-secondary-900">User Demo</span></div></td><td class="p-4 text-gray-500">user@smokeguard.com</td><td class="p-4"><span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-600">User</span></td><td class="p-4"><span class="flex items-center gap-1 text-xs text-green-600"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Aktif</span></td></tr>
                    </tbody>
                </table>
            </div>
        `);
    }

    function renderAdminArticles() {
        if (!appState.isAuthenticated || appState.user?.role !== 'admin') { navigate('login'); return ''; }
        return getAdminShell(`
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-secondary-900">Artikel</h1><button class="btn-primary px-6 py-3 rounded-xl text-white font-semibold text-sm">+ Tambah Artikel</button></div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full"><thead><tr class="border-b border-gray-100"><th class="text-left p-4 text-sm font-semibold text-gray-600">Judul</th><th class="text-left p-4 text-sm font-semibold text-gray-600">Kategori</th><th class="text-left p-4 text-sm font-semibold text-gray-600">Status</th></tr></thead><tbody><tr><td colspan="3" class="p-8 text-center text-gray-500">5 artikel tersedia (dari seeder)</td></tr></tbody></table>
            </div>
        `);
    }

    function renderAdminImages() {
        if (!appState.isAuthenticated || appState.user?.role !== 'admin') { navigate('login'); return ''; }
        return getAdminShell(`
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-secondary-900">Gambar</h1><button class="btn-primary px-6 py-3 rounded-xl text-white font-semibold text-sm">+ Tambah Gambar</button></div>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">${[1,2,3,4,5,6].map(i => `<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden card-hover"><div class="aspect-square bg-gradient-to-br from-red-100 to-amber-50 flex items-center justify-center"><span class="text-4xl">🖼️</span></div><div class="p-4"><h3 class="font-semibold text-secondary-900 text-sm">Gambar Edukasi ${i}</h3><p class="text-xs text-gray-500 mt-1">Kategori Edukasi</p></div></div>`).join('')}</div>
        `);
    }

    function renderAdminStats() {
        if (!appState.isAuthenticated || appState.user?.role !== 'admin') { navigate('login'); return ''; }
        return getAdminShell(`
            <h1 class="text-3xl font-bold text-secondary-900 mb-8">Statistik Sistem</h1>
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Aktivitas 24 Jam</h3>
                    <div class="flex items-end justify-between h-40 gap-1">${Array.from({length:24}, (_,i) => `<div class="flex-1 flex flex-col items-center"><div class="w-full rounded-lg bg-gradient-to-t from-red-500 to-red-300" style="height:${Math.random()*80+10}px"></div><span class="text-xs text-gray-500 mt-1">${i}</span></div>`).join('')}</div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold text-secondary-900 mb-4">Ringkasan</h3>
                    <div class="space-y-4">
                        ${[{l:'Total Pengguna',v:'2',c:'+0%'},{l:'Total Deteksi',v:'0',c:'-'},{l:'Rata-rata Harian',v:'0',c:'-'},{l:'Pengguna Aktif',v:'2',c:'+0%'}].map(item => `<div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl"><span class="text-gray-600 text-sm">${item.l}</span><div class="text-right"><div class="font-bold text-secondary-900">${item.v}</div><div class="text-xs text-gray-400">${item.c}</div></div></div>`).join('')}
                    </div>
                </div>
            </div>
        `);
    }

    // ============================================================
    // INIT
    // ============================================================
    async function init() {
        if (appState.token) await fetchUser();
        renderApp();
        // Load articles after render
        setTimeout(loadArticles, 500);
        // Check for admin redirect
        if (appState.isAuthenticated && appState.page === 'landing') {
            if (appState.user?.role === 'admin') navigate('admin-dashboard');
            else navigate('dashboard');
        }
    }

    document.addEventListener('DOMContentLoaded', init);
    if (document.readyState !== 'loading') init();
    </script>
</body>
</html>
