import React, { useState, useEffect, useRef } from 'react';
import { Link } from 'react-router-dom';
import { motion, useInView, AnimatePresence } from 'framer-motion';

function CountUp({ end, duration = 2, suffix = '' }) {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true });
  const [count, setCount] = useState(0);

  useEffect(() => {
    if (!isInView) return;
    let startTime = null;
    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / (duration * 1000), 1);
      setCount(Math.floor(progress * end));
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }, [isInView, end, duration]);

  return (
    <span ref={ref} className="tabular-nums">
      {count.toLocaleString()}{suffix}
    </span>
  );
}

function Particles() {
  const particles = Array.from({ length: 20 }, (_, i) => ({
    id: i,
    x: Math.random() * 100,
    y: Math.random() * 100,
    size: Math.random() * 6 + 2,
    duration: Math.random() * 6 + 4,
    delay: Math.random() * 3,
  }));

  return (
    <div className="absolute inset-0 overflow-hidden pointer-events-none">
      {particles.map((p) => (
        <motion.div
          key={p.id}
          className="absolute rounded-full bg-white/10"
          style={{
            left: `${p.x}%`,
            top: `${p.y}%`,
            width: p.size,
            height: p.size,
          }}
          animate={{
            y: [0, -30, 0],
            opacity: [0.15, 0.4, 0.15],
            scale: [1, 1.5, 1],
          }}
          transition={{
            duration: p.duration,
            repeat: Infinity,
            delay: p.delay,
            ease: 'easeInOut',
          }}
        />
      ))}
    </div>
  );
}

function LungsSVG() {
  return (
    <svg viewBox="0 0 400 300" className="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <radialGradient id="lungGrad" cx="50%" cy="50%" r="60%">
          <stop offset="0%" stopColor="#F472B6" />
          <stop offset="60%" stopColor="#EC4899" />
          <stop offset="100%" stopColor="#BE185D" />
        </radialGradient>
        <radialGradient id="lungGrad2" cx="50%" cy="50%" r="60%">
          <stop offset="0%" stopColor="#FB7185" />
          <stop offset="60%" stopColor="#F43F5E" />
          <stop offset="100%" stopColor="#BE185D" />
        </radialGradient>
      </defs>
      <motion.g
        initial={{ scale: 0.8, opacity: 0 }}
        animate={{ scale: 1, opacity: 1 }}
        transition={{ duration: 1, ease: 'easeOut' }}
      >
        {/* Left Lung */}
        <path d="M120 80 C90 80 50 120 45 170 C40 220 60 260 90 275 C100 280 115 278 120 265 C125 250 130 230 130 200 C130 170 145 150 155 130 C165 110 160 85 140 80 C130 78 125 80 120 80Z" fill="url(#lungGrad)" opacity="0.9" />
        <path d="M110 100 C90 100 65 135 62 175 C58 215 72 245 95 258" stroke="#F9A8D4" strokeWidth="2" strokeLinecap="round" fill="none" opacity="0.5" />
        <path d="M125 95 C105 95 80 130 77 170 C73 210 85 240 105 252" stroke="#F9A8D4" strokeWidth="2" strokeLinecap="round" fill="none" opacity="0.4" />
        <path d="M95 160 C90 180 88 200 92 215" stroke="#FCE7F3" strokeWidth="1.5" strokeLinecap="round" fill="none" opacity="0.4" />
        <path d="M110 140 C105 160 103 180 107 200" stroke="#FCE7F3" strokeWidth="1.5" strokeLinecap="round" fill="none" opacity="0.3" />

        {/* Right Lung */}
        <path d="M280 80 C310 80 350 120 355 170 C360 220 340 260 310 275 C300 280 285 278 280 265 C275 250 270 230 270 200 C270 170 255 150 245 130 C235 110 240 85 260 80 C270 78 275 80 280 80Z" fill="url(#lungGrad2)" opacity="0.9" />
        <path d="M290 100 C310 100 335 135 338 175 C342 215 328 245 305 258" stroke="#FDA4AF" strokeWidth="2" strokeLinecap="round" fill="none" opacity="0.5" />
        <path d="M275 95 C295 95 320 130 323 170 C327 210 315 240 295 252" stroke="#FDA4AF" strokeWidth="2" strokeLinecap="round" fill="none" opacity="0.4" />
        <path d="M305 160 C310 180 312 200 308 215" stroke="#FCE7F3" strokeWidth="1.5" strokeLinecap="round" fill="none" opacity="0.4" />
        <path d="M290 140 C295 160 297 180 293 200" stroke="#FCE7F3" strokeWidth="1.5" strokeLinecap="round" fill="none" opacity="0.3" />

        {/* Trachea */}
        <path d="M200 30 L200 70 Q200 75 195 78" stroke="#F9A8D4" strokeWidth="5" strokeLinecap="round" fill="none" opacity="0.7" />
        <path d="M200 30 L200 70 Q200 75 205 78" stroke="#F9A8D4" strokeWidth="5" strokeLinecap="round" fill="none" opacity="0.7" />
        <path d="M190 70 L210 70" stroke="#F9A8D4" strokeWidth="4" strokeLinecap="round" fill="none" opacity="0.6" />

        {/* Bronchi */}
        <path d="M195 78 Q160 90 140 95" stroke="#F9A8D4" strokeWidth="3" strokeLinecap="round" fill="none" opacity="0.6" />
        <path d="M205 78 Q240 90 260 95" stroke="#FDA4AF" strokeWidth="3" strokeLinecap="round" fill="none" opacity="0.6" />
      </motion.g>
    </svg>
  );
}

function ShieldSVG({ className }) {
  return (
    <svg viewBox="0 0 24 24" className={className} fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
      <path d="M9 12l2 2 4-4" />
    </svg>
  );
}

function CameraSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-8 h-8" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z" />
      <circle cx="12" cy="13" r="4" />
    </svg>
  );
}

function BrainSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-8 h-8" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M12 2a4 4 0 014 4c0 1.5-.8 2.8-2 3.5V12" />
      <path d="M12 2a4 4 0 00-4 4c0 1.5.8 2.8 2 3.5V12" />
      <path d="M12 12v4" />
      <path d="M8 18a4 4 0 008 0" />
      <path d="M4 10h16" />
      <circle cx="12" cy="16" r="2" />
      <path d="M6 10a6 6 0 0112 0" />
    </svg>
  );
}

function ActivitySVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-8 h-8" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
    </svg>
  );
}

function BookOpenSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-8 h-8" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M4 19.5A2.5 2.5 0 016.5 17H20" />
      <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
      <line x1="8" y1="7" x2="16" y2="7" />
      <line x1="8" y1="11" x2="14" y2="11" />
    </svg>
  );
}

function HeartSVG({ className }) {
  return (
    <svg viewBox="0 0 24 24" className={className} fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
    </svg>
  );
}

function LungsSmallSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M10 3a4 4 0 00-4 4c0 1.5.8 2.8 2 3.5V12" />
      <path d="M14 3a4 4 0 014 4c0 1.5-.8 2.8-2 3.5V12" />
      <path d="M12 12v7" />
      <path d="M8 16a4 4 0 008 0" />
      <circle cx="12" cy="19" r="2" />
    </svg>
  );
}

function UsersSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
      <circle cx="9" cy="7" r="4" />
      <path d="M23 21v-2a4 4 0 00-3-3.87" />
      <path d="M16 3.13a4 4 0 010 7.75" />
    </svg>
  );
}

function BellSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" />
      <path d="M13.73 21a2 2 0 01-3.46 0" />
    </svg>
  );
}

function CancerSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-10 h-10" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M12 2a4 4 0 014 4c0 1.5-.8 2.8-2 3.5V12" />
      <path d="M12 2a4 4 0 00-4 4c0 1.5.8 2.8 2 3.5V12" />
      <path d="M12 12v4" />
      <path d="M8 16a4 4 0 008 0" />
      <circle cx="12" cy="16" r="3" fill="currentColor" opacity="0.2" />
      <path d="M3 12h2" />
      <path d="M19 12h2" />
      <path d="M12 3V1" />
      <path d="M12 21v2" />
    </svg>
  );
}

function HeartBeatSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-10 h-10" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
      <polyline points="12 8 12 12 14 14" />
    </svg>
  );
}

function BrainStrokeSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-10 h-10" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M12 2a4 4 0 014 4c0 1.5-.8 2.8-2 3.5V12" />
      <path d="M12 2a4 4 0 00-4 4c0 1.5.8 2.8 2 3.5V12" />
      <path d="M12 12v4" />
      <path d="M8 16a4 4 0 008 0" />
      <circle cx="12" cy="16" r="2" />
      <path d="M2 12h3" />
      <path d="M19 12h3" />
      <line x1="18" y1="4" x2="22" y2="8" />
      <line x1="22" y1="4" x2="18" y2="8" />
      <line x1="6" y1="4" x2="2" y2="8" />
      <line x1="2" y1="4" x2="6" y2="8" />
    </svg>
  );
}

function LungsDiseaseSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-10 h-10" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <path d="M10 3a4 4 0 00-4 4c0 1.5.8 2.8 2 3.5V12" />
      <path d="M14 3a4 4 0 014 4c0 1.5-.8 2.8-2 3.5V12" />
      <path d="M12 12v7" />
      <path d="M8 16a4 4 0 008 0" />
      <circle cx="12" cy="19" r="2" />
      <path d="M3 9h2" />
      <path d="M19 9h2" />
      <line x1="21" y1="3" x2="19" y2="5" />
      <line x1="19" y1="3" x2="21" y2="5" />
    </svg>
  );
}

function QuoteSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-8 h-8" fill="currentColor" opacity="0.3">
      <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z" />
    </svg>
  );
}

function TwitterSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-5 h-5" fill="currentColor">
      <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
    </svg>
  );
}

function InstagramSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
      <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
      <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
      <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
    </svg>
  );
}

function YoutubeSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-5 h-5" fill="currentColor">
      <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
    </svg>
  );
}

function FacebookSVG() {
  return (
    <svg viewBox="0 0 24 24" className="w-5 h-5" fill="currentColor">
      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
    </svg>
  );
}

const navLinks = [
  { label: 'Home', href: '#home' },
  { label: 'Fitur', href: '#features' },
  { label: 'Tentang', href: '#stats' },
  { label: 'Artikel', href: '#articles' },
  { label: 'Kontak', href: '#footer' },
];

const stats = [
  { icon: LungsSmallSVG, value: '8 Juta', label: 'Kematian/tahun akibat merokok', end: 8, suffix: ' Juta' },
  { icon: UsersSVG, value: '70%', label: 'Perokok ingin berhenti', end: 70, suffix: '%' },
  { icon: HeartSVG, value: '50%', label: 'Harapan hidup lebih pendek', end: 50, suffix: '%' },
  { icon: BellSVG, value: '4000+', label: 'Bahan kimia dalam rokok', end: 4000, suffix: '+' },
];

const features = [
  {
    icon: CameraSVG,
    title: 'AI Computer Vision',
    desc: 'Menggunakan YOLOv8 untuk mendeteksi aktivitas merokok secara real-time melalui kamera. Teknologi machine learning terkini untuk akurasi deteksi tinggi.',
    gradient: 'from-red-500 to-rose-600',
  },
  {
    icon: ActivitySVG,
    title: 'Health Score',
    desc: 'Pantau kebiasaan merokok Anda dengan skor kesehatan 0-100. Lihat progres harian dan dapatkan insight untuk membantu Anda berhenti merokok.',
    gradient: 'from-amber-400 to-orange-500',
  },
  {
    icon: BookOpenSVG,
    title: 'Edukasi & Konten',
    desc: 'Akses artikel dan infografis tentang bahaya merokok. Dapatkan pengetahuan untuk memperkuat tekad berhenti merokok selamanya.',
    gradient: 'from-emerald-400 to-teal-500',
  },
];

const steps = [
  { num: 1, title: 'Aktifkan Kamera', desc: 'Izinkan akses kamera untuk memulai deteksi' },
  { num: 2, title: 'Deteksi Otomatis', desc: 'AI mendeteksi aktivitas merokok secara real-time' },
  { num: 3, title: 'Dapatkan Peringatan', desc: 'Terima notifikasi dengan fakta kesehatan' },
  { num: 4, title: 'Pantau Kebiasaan', desc: 'Track progress dan lihat skor kesehatan Anda' },
];

const diseases = [
  { icon: CancerSVG, title: 'Kanker Paru-paru', desc: '90% kasus kanker paru disebabkan oleh rokok. Risiko meningkat 25x lipat pada perokok aktif.', color: 'text-red-400', border: 'border-red-500/30', bg: 'bg-red-500/5' },
  { icon: HeartBeatSVG, title: 'Penyakit Jantung', desc: 'Perokok 2-4 kali lebih berisiko terkena penyakit jantung koroner dan serangan jantung.', color: 'text-rose-400', border: 'border-rose-500/30', bg: 'bg-rose-500/5' },
  { icon: BrainStrokeSVG, title: 'Stroke', desc: 'Merokok meningkatkan risiko stroke hingga 50% dengan merusak pembuluh darah otak.', color: 'text-purple-400', border: 'border-purple-500/30', bg: 'bg-purple-500/5' },
  { icon: LungsDiseaseSVG, title: 'PPOK (COPD)', desc: '85% kasus PPOK disebabkan oleh rokok. Penyakit paru obstruktif kronis yang irreversible.', color: 'text-amber-400', border: 'border-amber-500/30', bg: 'bg-amber-500/5' },
];

const testimonials = [
  { quote: 'Saya tidak pernah menyadari seberapa besar pengaruh merokok sampai SmokeGuard menunjukkan data kesehatan saya.', name: 'Ahmad R.', role: 'Mantan perokok 5 tahun', score: 'Skor: 35 → 88' },
  { quote: 'Deteksi AI membantu saya menjadi sadar akan kebiasaan saya. Setiap peringatan adalah pengingat untuk berhenti.', name: 'Siti N.', role: 'Mantan perokok 3 tahun', score: 'Skor: 40 → 92' },
  { quote: 'Skor kesehatan saya naik dari 30 ke 85 dalam 3 bulan! Teknologi ini benar-benar mengubah hidup saya.', name: 'Budi P.', role: 'Mantan perokok 8 tahun', score: 'Skor: 30 → 85' },
  { quote: 'Aplikasi yang luar biasa! Kombinasi AI dan edukasi membuat saya akhirnya bisa berhenti merokok setelah 10 tahun.', name: 'Dewi K.', role: 'Mantan perokok 10 tahun', score: 'Skor: 25 → 78' },
];

export default function LandingPage() {
  const [scrolled, setScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [testimonialIdx, setTestimonialIdx] = useState(0);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 50);
    window.addEventListener('scroll', onScroll);
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    const timer = setInterval(() => {
      setTestimonialIdx((prev) => (prev + 1) % testimonials.length);
    }, 5000);
    return () => clearInterval(timer);
  }, []);

  return (
    <div className="min-h-screen bg-[#0F172A] text-white overflow-x-hidden">
      {/* NAVBAR */}
      <motion.nav
        initial={{ y: -80 }}
        animate={{ y: 0 }}
        transition={{ duration: 0.6, ease: 'easeOut' }}
        className={`fixed top-0 left-0 right-0 z-50 transition-all duration-500 ${
          scrolled
            ? 'bg-[#0F172A]/80 backdrop-blur-xl shadow-2xl shadow-red-900/10 ring-1 ring-white/10'
            : 'bg-transparent'
        }`}
      >
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between h-16 lg:h-20">
            <Link to="/" className="flex items-center gap-2 group">
              <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 to-amber-500 flex items-center justify-center shadow-lg shadow-red-500/30 group-hover:scale-105 transition-transform">
                <ShieldSVG className="w-5 h-5 text-white" />
              </div>
              <span className="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                SmokeGuard
              </span>
            </Link>

            <div className="hidden md:flex items-center gap-1">
              {navLinks.map((link) => (
                <a
                  key={link.href}
                  href={link.href}
                  className="px-4 py-2 text-sm text-gray-300 hover:text-white rounded-lg hover:bg-white/5 transition-all"
                >
                  {link.label}
                </a>
              ))}
            </div>

            <div className="hidden md:flex items-center gap-3">
              <Link
                to="/login"
                className="px-5 py-2 text-sm font-medium text-gray-300 hover:text-white rounded-xl hover:bg-white/5 transition-all"
              >
                Masuk
              </Link>
              <Link
                to="/register"
                className="px-5 py-2 text-sm font-medium text-white rounded-xl bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 shadow-lg shadow-red-500/25 transition-all"
              >
                Daftar
              </Link>
            </div>

            <button
              onClick={() => setMobileOpen(!mobileOpen)}
              className="md:hidden p-2 rounded-lg hover:bg-white/5 transition-all"
            >
              <div className="w-5 h-0.5 bg-gray-300 mb-1" />
              <div className="w-5 h-0.5 bg-gray-300 mb-1" />
              <div className="w-5 h-0.5 bg-gray-300" />
            </button>
          </div>
        </div>

        <AnimatePresence>
          {mobileOpen && (
            <motion.div
              initial={{ opacity: 0, height: 0 }}
              animate={{ opacity: 1, height: 'auto' }}
              exit={{ opacity: 0, height: 0 }}
              className="md:hidden bg-[#0F172A]/95 backdrop-blur-xl border-t border-white/10"
            >
              <div className="px-4 py-4 space-y-1">
                {navLinks.map((link) => (
                  <a
                    key={link.href}
                    href={link.href}
                    onClick={() => setMobileOpen(false)}
                    className="block px-4 py-3 text-sm text-gray-300 hover:text-white rounded-xl hover:bg-white/5 transition-all"
                  >
                    {link.label}
                  </a>
                ))}
                <div className="pt-3 space-y-2">
                  <Link
                    to="/login"
                    onClick={() => setMobileOpen(false)}
                    className="block w-full text-center px-5 py-3 text-sm font-medium text-gray-300 hover:text-white rounded-xl border border-white/10 hover:bg-white/5 transition-all"
                  >
                    Masuk
                  </Link>
                  <Link
                    to="/register"
                    onClick={() => setMobileOpen(false)}
                    className="block w-full text-center px-5 py-3 text-sm font-medium text-white rounded-xl bg-gradient-to-r from-red-600 to-red-700 transition-all"
                  >
                    Daftar
                  </Link>
                </div>
              </div>
            </motion.div>
          )}
        </AnimatePresence>
      </motion.nav>

      {/* HERO SECTION */}
      <section
        id="home"
        className="relative min-h-screen flex items-center overflow-hidden"
        style={{
          background: 'linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%)',
        }}
      >
        <Particles />

        <div className="absolute inset-0 bg-gradient-to-b from-transparent via-red-900/5 to-transparent" />

        <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-40">
          <div className="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <motion.div
              initial={{ opacity: 0, x: -60 }}
              animate={{ opacity: 1, x: 0 }}
              transition={{ duration: 0.8, ease: 'easeOut' }}
            >
              <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-medium tracking-wide mb-6">
                <span className="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse" />
                AI-Powered Health Technology
              </div>

              <h1 className="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.1] tracking-tight mb-6">
                <span className="bg-gradient-to-r from-[#DC2626] via-[#EF4444] to-[#F59E0B] bg-clip-text text-transparent">
                  STOP MEROKOK
                </span>
                <br />
                <span className="text-white">
                  Mulai Hidup Baru
                </span>
              </h1>

              <p className="text-lg sm:text-xl text-gray-400 leading-relaxed mb-8 max-w-lg">
                SmokeGuard adalah platform berbasis AI Computer Vision yang mendeteksi aktivitas merokok secara real-time, 
                memberikan peringatan kesehatan, dan membantu Anda melacak progres berhenti merokok.
              </p>

              <div className="flex flex-wrap gap-4">
                <Link
                  to="/register"
                  className="group relative px-8 py-3.5 rounded-2xl font-semibold text-white overflow-hidden shadow-2xl shadow-red-600/30"
                >
                  <div className="absolute inset-0 bg-gradient-to-r from-[#DC2626] to-[#DC2626] group-hover:from-red-500 group-hover:to-red-600 transition-all" />
                  <span className="relative">Mulai Sekarang</span>
                </Link>
                <a
                  href="#stats"
                  className="px-8 py-3.5 rounded-2xl font-semibold text-gray-300 border border-gray-700 hover:border-red-500/50 hover:text-white hover:bg-red-500/5 transition-all"
                >
                  Pelajari Dampaknya
                </a>
              </div>

              <div className="flex items-center gap-8 mt-10 pt-8 border-t border-white/5">
                <div className="flex items-center gap-2 text-sm text-gray-400">
                  <LungsSmallSVG />
                  <span>10+ Deteksi</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-400">
                  <UsersSVG />
                  <span>500+ User</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-400">
                  <BellSVG />
                  <span>1000+ Peringatan</span>
                </div>
              </div>
            </motion.div>

            <motion.div
              initial={{ opacity: 0, scale: 0.8 }}
              animate={{ opacity: 1, scale: 1 }}
              transition={{ duration: 1, delay: 0.3, ease: 'easeOut' }}
              className="relative flex items-center justify-center"
            >
              <div className="absolute inset-0 bg-gradient-to-r from-red-500/20 via-transparent to-amber-500/20 rounded-full blur-3xl" />
              <div className="relative w-72 h-72 sm:w-96 sm:h-96">
                <LungsSVG />

                <motion.div
                  className="absolute -top-4 -right-4 px-4 py-2 rounded-2xl bg-white/5 backdrop-blur-xl border border-white/10 shadow-xl"
                  initial={{ opacity: 0, y: 20 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ delay: 1, duration: 0.5 }}
                >
                  <span className="text-xs text-gray-400">Health Score</span>
                  <div className="text-lg font-bold text-green-400">85</div>
                </motion.div>

                <motion.div
                  className="absolute -bottom-2 -left-4 px-4 py-2 rounded-2xl bg-white/5 backdrop-blur-xl border border-white/10 shadow-xl"
                  initial={{ opacity: 0, y: 20 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ delay: 1.3, duration: 0.5 }}
                >
                  <span className="text-xs text-gray-400">Deteksi Akurat</span>
                  <div className="text-lg font-bold text-amber-400">98.5%</div>
                </motion.div>
              </div>
            </motion.div>
          </div>
        </div>

        <div className="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-[#0F172A] to-transparent" />
      </section>

      {/* STATISTICS SECTION */}
      <section id="stats" className="relative py-24 bg-[#F8FAFC]">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
            className="text-center mb-16"
          >
            <span className="inline-block px-4 py-1.5 rounded-full bg-red-100 text-red-600 text-xs font-semibold tracking-wide mb-4">
              FAKTA & DATA
            </span>
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
              Dampak Merokok di Indonesia
            </h2>
            <p className="text-gray-500 max-w-2xl mx-auto">
              Data dan statistik tentang bahaya merokok yang harus Anda ketahui
            </p>
          </motion.div>

          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {stats.map((item, idx) => {
              const Icon = item.icon;
              return (
                <motion.div
                  key={idx}
                  initial={{ opacity: 0, y: 40 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.5, delay: idx * 0.1 }}
                  viewport={{ once: true }}
                  className="group relative p-6 rounded-2xl bg-white shadow-xl shadow-gray-200/50 border border-gray-100 hover:shadow-2xl hover:shadow-red-200/30 hover:border-red-200/50 transition-all duration-300"
                >
                  <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center text-red-500 mb-4 group-hover:scale-110 transition-transform">
                    <Icon />
                  </div>
                  <div className="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-1">
                    <CountUp end={item.end} suffix={item.suffix} />
                  </div>
                  <div className="text-sm text-gray-500">{item.label}</div>
                </motion.div>
              );
            })}
          </div>
        </div>
      </section>

      {/* FEATURES SECTION */}
      <section id="features" className="relative py-24 bg-[#0F172A]">
        <div className="absolute inset-0 bg-gradient-to-b from-[#1E293B]/50 to-transparent" />
        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
            className="text-center mb-16"
          >
            <span className="inline-block px-4 py-1.5 rounded-full bg-red-500/10 text-red-400 text-xs font-semibold tracking-wide border border-red-500/20 mb-4">
              FITUR UNGGULAN
            </span>
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
              Teknologi untuk Hidup Lebih Sehat
            </h2>
            <p className="text-gray-400 max-w-2xl mx-auto">
              Tiga pilar utama SmokeGuard dalam membantu Anda berhenti merokok
            </p>
          </motion.div>

          <div className="grid md:grid-cols-3 gap-6 lg:gap-8">
            {features.map((feature, idx) => {
              const Icon = feature.icon;
              return (
                <motion.div
                  key={idx}
                  initial={{ opacity: 0, y: 40 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.5, delay: idx * 0.15 }}
                  viewport={{ once: true }}
                  whileHover={{ y: -8 }}
                  className="group relative p-8 rounded-2xl bg-white/5 backdrop-blur-xl border border-white/10 hover:border-white/20 shadow-2xl hover:shadow-red-900/20 transition-all duration-500"
                >
                  <div className={`w-14 h-14 rounded-2xl bg-gradient-to-br ${feature.gradient} flex items-center justify-center text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300`}>
                    <Icon />
                  </div>
                  <h3 className="text-xl font-bold text-white mb-3">{feature.title}</h3>
                  <p className="text-gray-400 leading-relaxed text-sm">{feature.desc}</p>
                  <div className="mt-6 pt-6 border-t border-white/5">
                    <span className="text-xs text-gray-500 group-hover:text-gray-400 transition-colors">
                      Pelajari lebih lanjut →
                    </span>
                  </div>
                </motion.div>
              );
            })}
          </div>
        </div>
      </section>

      {/* HOW IT WORKS */}
      <section className="relative py-24 bg-[#1E293B]">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
            className="text-center mb-16"
          >
            <span className="inline-block px-4 py-1.5 rounded-full bg-amber-500/10 text-amber-400 text-xs font-semibold tracking-wide border border-amber-500/20 mb-4">
              CARA KERJA
            </span>
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
              Bagaimana Cara Kerjanya?
            </h2>
            <p className="text-gray-400 max-w-2xl mx-auto">
              Empat langkah mudah untuk memulai perjalanan berhenti merokok Anda
            </p>
          </motion.div>

          <div className="relative grid md:grid-cols-4 gap-8">
            {/* Connecting line */}
            <div className="hidden md:block absolute top-12 left-[12.5%] right-[12.5%] h-0.5">
              <div className="w-full h-full border-t-2 border-dashed border-red-500/30" />
              <motion.div
                className="absolute top-0 left-0 h-0.5 bg-gradient-to-r from-red-500 to-amber-500"
                initial={{ width: '0%' }}
                whileInView={{ width: '100%' }}
                transition={{ duration: 1.5, delay: 0.5 }}
                viewport={{ once: true }}
              />
            </div>

            {steps.map((step, idx) => (
              <motion.div
                key={idx}
                initial={{ opacity: 0, y: 40 }}
                whileInView={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5, delay: idx * 0.2 }}
                viewport={{ once: true }}
                className="relative flex flex-col items-center text-center group"
              >
                <div className="relative z-10 w-24 h-24 rounded-full bg-gradient-to-br from-[#DC2626] to-[#EF4444] flex items-center justify-center shadow-xl shadow-red-600/30 mb-6 group-hover:scale-110 group-hover:shadow-red-500/50 transition-all duration-300">
                  <span className="text-2xl font-bold text-white">{step.num}</span>
                </div>
                <h3 className="text-lg font-bold text-white mb-2">{step.title}</h3>
                <p className="text-sm text-gray-400 max-w-xs">{step.desc}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* DISEASE IMPACT SECTION */}
      <section className="relative py-24 bg-[#0F172A]">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
            className="text-center mb-16"
          >
            <span className="inline-block px-4 py-1.5 rounded-full bg-red-500/10 text-red-400 text-xs font-semibold tracking-wide border border-red-500/20 mb-4">
              PENYAKIT AKIBAT ROKOK
            </span>
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
              Bahaya yang Mengintai
            </h2>
            <p className="text-gray-400 max-w-2xl mx-auto">
              Merokok menyebabkan berbagai penyakit mematikan. Kenali risikonya sebelum terlambat.
            </p>
          </motion.div>

          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {diseases.map((disease, idx) => {
              const Icon = disease.icon;
              return (
                <motion.div
                  key={idx}
                  initial={{ opacity: 0, scale: 0.9 }}
                  whileInView={{ opacity: 1, scale: 1 }}
                  transition={{ duration: 0.4, delay: idx * 0.1 }}
                  viewport={{ once: true }}
                  whileHover={{ scale: 1.03 }}
                  className={`group p-6 rounded-2xl ${disease.bg} border ${disease.border} hover:bg-white/5 transition-all duration-300`}
                >
                  <div className={`${disease.color} mb-4 group-hover:scale-110 transition-transform`}>
                    <Icon />
                  </div>
                  <h3 className="text-lg font-bold text-white mb-2">{disease.title}</h3>
                  <p className="text-sm text-gray-400 leading-relaxed">{disease.desc}</p>
                  <div className="mt-4 w-8 h-0.5 bg-red-500/50 group-hover:w-16 transition-all duration-300" />
                </motion.div>
              );
            })}
          </div>
        </div>
      </section>

      {/* TESTIMONIALS SECTION */}
      <section className="relative py-24 bg-[#1E293B]">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
            className="text-center mb-16"
          >
            <span className="inline-block px-4 py-1.5 rounded-full bg-amber-500/10 text-amber-400 text-xs font-semibold tracking-wide border border-amber-500/20 mb-4">
              TESTIMONIAL
            </span>
            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
              Cerita Mereka yang Berhasil
            </h2>
            <p className="text-gray-400 max-w-2xl mx-auto">
              Ribuan mantan perokok telah berhasil berhenti berkat SmokeGuard
            </p>
          </motion.div>

          <div className="relative max-w-3xl mx-auto">
            <AnimatePresence mode="wait">
              <motion.div
                key={testimonialIdx}
                initial={{ opacity: 0, x: 50 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0, x: -50 }}
                transition={{ duration: 0.4 }}
                className="relative p-8 sm:p-10 rounded-2xl bg-white/5 backdrop-blur-xl border border-white/10"
              >
                <QuoteSVG />
                <p className="text-lg sm:text-xl text-gray-200 leading-relaxed mb-6 italic">
                  "{testimonials[testimonialIdx].quote}"
                </p>
                <div className="flex items-center justify-between">
                  <div>
                    <div className="font-semibold text-white">{testimonials[testimonialIdx].name}</div>
                    <div className="text-sm text-gray-400">{testimonials[testimonialIdx].role}</div>
                  </div>
                  <div className="px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-xs font-medium">
                    {testimonials[testimonialIdx].score}
                  </div>
                </div>
              </motion.div>
            </AnimatePresence>

            <div className="flex items-center justify-center gap-2 mt-8">
              {testimonials.map((_, idx) => (
                <button
                  key={idx}
                  onClick={() => setTestimonialIdx(idx)}
                  className={`w-2 h-2 rounded-full transition-all duration-300 ${
                    idx === testimonialIdx ? 'bg-red-500 w-6' : 'bg-gray-600 hover:bg-gray-500'
                  }`}
                />
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* CTA SECTION */}
      <section className="relative py-24 overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-br from-[#DC2626] via-[#DC2626]/90 to-[#0F172A]" />
        <div className="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-50" />
        <div className="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            viewport={{ once: true }}
          >
            <h2 className="text-3xl sm:text-4xl lg:text-6xl font-extrabold text-white mb-6 leading-tight">
              Mulai Hidup Sehat Sekarang
            </h2>
            <p className="text-lg sm:text-xl text-red-100/80 mb-10 max-w-2xl mx-auto">
              Bergabunglah dengan ribuan mantan perokok yang telah berhasil berhenti dan 
              dapatkan kembali kualitas hidup Anda bersama SmokeGuard.
            </p>
            <Link
              to="/register"
              className="group relative inline-flex items-center gap-2 px-10 py-4 rounded-2xl font-bold text-lg text-[#DC2626] bg-white hover:bg-gray-100 shadow-2xl shadow-black/30 transition-all"
            >
              Mulai Sekarang
              <svg className="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2">
                <path strokeLinecap="round" strokeLinejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
              <motion.span
                className="absolute inset-0 rounded-2xl bg-white"
                initial={{ opacity: 0 }}
                animate={{ opacity: [0, 0.3, 0] }}
                transition={{ duration: 2, repeat: Infinity }}
              />
            </Link>
          </motion.div>
        </div>
      </section>

      {/* FOOTER */}
      <footer id="footer" className="bg-[#0B1120] border-t border-white/5">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div className="sm:col-span-2 lg:col-span-1">
              <Link to="/" className="flex items-center gap-2 mb-4">
                <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500 to-amber-500 flex items-center justify-center">
                  <ShieldSVG className="w-4 h-4 text-white" />
                </div>
                <span className="text-lg font-bold text-white">SmokeGuard</span>
              </Link>
              <p className="text-sm text-gray-400 leading-relaxed mb-4">
                Platform berbasis AI Computer Vision untuk mendeteksi aktivitas merokok, 
                memberikan edukasi kesehatan, dan membantu Anda berhenti merokok.
              </p>
              <div className="flex items-center gap-3">
                <span className="px-2 py-1 rounded-md bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-medium">
                  Powered by AI Computer Vision
                </span>
              </div>
            </div>

            <div>
              <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Quick Links</h4>
              <ul className="space-y-2">
                {['Beranda', 'Fitur', 'Tentang', 'Artikel', 'Kontak'].map((item) => (
                  <li key={item}>
                    <a href="#" className="text-sm text-gray-400 hover:text-white transition-colors">
                      {item}
                    </a>
                  </li>
                ))}
              </ul>
            </div>

            <div>
              <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Lainnya</h4>
              <ul className="space-y-2">
                {['Kebijakan Privasi', 'Syarat & Ketentuan', 'FAQ', 'Bantuan', 'API'].map((item) => (
                  <li key={item}>
                    <a href="#" className="text-sm text-gray-400 hover:text-white transition-colors">
                      {item}
                    </a>
                  </li>
                ))}
              </ul>
            </div>

            <div>
              <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Ikuti Kami</h4>
              <div className="flex gap-3 mb-6">
                {[TwitterSVG, InstagramSVG, YoutubeSVG, FacebookSVG].map((Icon, idx) => (
                  <a
                    key={idx}
                    href="#"
                    className="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-400 hover:bg-red-500/10 hover:text-red-400 border border-white/5 hover:border-red-500/20 transition-all"
                  >
                    <Icon />
                  </a>
                ))}
              </div>
              <p className="text-xs text-gray-500">
                Jadilah bagian dari komunitas{' '}
                <span className="text-gray-400">#BerhentiMerokok</span>
              </p>
            </div>
          </div>

          <div className="mt-12 pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p className="text-xs text-gray-500">
              &copy; {new Date().getFullYear()} SmokeGuard. All rights reserved.
            </p>
            <p className="text-xs text-gray-500">
              Dibuat dengan{' '}
              <span className="text-red-400">❤</span> untuk Indonesia yang lebih sehat
            </p>
          </div>
        </div>
      </footer>
    </div>
  );
}
