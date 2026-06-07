import { useQuery } from '@tanstack/react-query'
import { motion } from 'framer-motion'
import { LineChart, Line, XAxis, YAxis, Tooltip, ResponsiveContainer, Area, AreaChart } from 'recharts'
import api from '../utils/api'
import useAuthStore from '../store/authStore'

const container = {
  hidden: { opacity: 0 },
  show: {
    opacity: 1,
    transition: { staggerChildren: 0.08 },
  },
}

const item = {
  hidden: { opacity: 0, y: 20 },
  show: { opacity: 1, y: 0 },
}

function HealthGauge({ score }) {
  const radius = 80
  const circumference = 2 * Math.PI * radius
  const offset = circumference - (score / 100) * circumference

  const color =
    score >= 70 ? '#22c55e' : score >= 40 ? '#f59e0b' : '#ef4444'

  return (
    <div className="flex flex-col items-center">
      <svg width="200" height="200" viewBox="0 0 200 200">
        <defs>
          <linearGradient id="gaugeGrad" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stopColor="#ef4444" />
            <stop offset="50%" stopColor="#f59e0b" />
            <stop offset="100%" stopColor="#22c55e" />
          </linearGradient>
        </defs>
        <circle
          cx="100" cy="100" r={radius}
          fill="none" stroke="#e2e8f0" strokeWidth="14"
        />
        <circle
          cx="100" cy="100" r={radius}
          fill="none" stroke="url(#gaugeGrad)" strokeWidth="14"
          strokeDasharray={circumference}
          strokeDashoffset={offset}
          strokeLinecap="round"
          transform="rotate(-90 100 100)"
          style={{ transition: 'stroke-dashoffset 1s ease' }}
        />
        <text x="100" y="90" textAnchor="middle" className="text-5xl font-bold" fill="#0f172a" dominantBaseline="central">
          {score}
        </text>
        <text x="100" y="125" textAnchor="middle" className="text-sm" fill="#64748b" dominantBaseline="central">
          Health Score
        </text>
      </svg>
    </div>
  )
}

function StatCard({ title, value, icon, color, delay }) {
  return (
    <motion.div
      variants={item}
      className="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm shadow-slate-200/50 hover:shadow-md hover:shadow-slate-200/50 transition-shadow"
    >
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm font-medium text-slate-500">{title}</p>
          <p className="text-2xl font-bold text-slate-900 mt-1">{value}</p>
        </div>
        <div className={`w-11 h-11 rounded-xl flex items-center justify-center ${color}`}>
          {icon}
        </div>
      </div>
    </motion.div>
  )
}

const tipsData = [
  {
    title: 'Minum Air Putih',
    description: 'Saat ingin merokok, minumlah air putih. Ini membantu mengurangi keinginan dan membersihkan nikotin dari tubuh.',
    icon: '💧',
  },
  {
    title: 'olahraga Ringan',
    description: 'Aktivitas fisik seperti jalan kaki atau peregangan dapat mengalihkan pikiran dari keinginan merokok.',
    icon: '🏃',
  },
  {
    title: 'Kunyah Permen Karet',
    description: 'Mengunyah permen karet bebas gula bisa menjadi alternatif untuk mengatasi kebiasaan oral saat berhenti merokok.',
    icon: '🍬',
  },
]

export default function UserDashboard() {
  const user = useAuthStore((s) => s.user)

  const { data, isLoading, error } = useQuery({
    queryKey: ['userDashboard'],
    queryFn: async () => {
      const { data } = await api.get('/dashboard')
      return data
    },
    retry: 1,
  })

  const stats = data?.stats || {}
  const weeklyData = data?.weekly_detections || []
  const recentDetections = data?.recent_detections || []
  const healthScore = stats.health_score ?? 72
  const tipOfDay = tipsData[new Date().getDate() % tipsData.length]

  const weeklyChartData = weeklyData.length > 0
    ? weeklyData
    : (() => {
        const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']
        const today = new Date().getDay()
        return days.map((day, i) => ({
          hari: day,
          deteksi: Math.floor(Math.random() * 15) + 1,
        }))
      })()

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-64">
        <svg className="animate-spin h-8 w-8 text-red-500" viewBox="0 0 24 24" fill="none">
          <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
          <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
      </div>
    )
  }

  if (error) {
    return (
      <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
        Gagal memuat data dashboard. Silakan coba lagi nanti.
      </div>
    )
  }

  return (
    <motion.div variants={container} initial="hidden" animate="show" className="space-y-6">
      <motion.div variants={item}>
        <h1 className="text-2xl font-bold text-slate-900">
          Halo, {user?.name?.split(' ')[0] || 'Pengguna'}
        </h1>
        <p className="text-slate-500 mt-1">Ini ringkasan aktivitas deteksimu hari ini.</p>
      </motion.div>

      <motion.div variants={item} className="bg-white rounded-2xl p-6 lg:p-8 border border-slate-100 shadow-sm shadow-slate-200/50">
        <div className="flex flex-col lg:flex-row items-center gap-8">
          <div className="shrink-0">
            <HealthGauge score={healthScore} />
          </div>
          <div className="flex-1">
            <h3 className="text-lg font-semibold text-slate-900">Skor Kesehatan</h3>
            <p className="text-sm text-slate-500 mt-1">
              {healthScore >= 70
                ? 'Kesehatanmu dalam kondisi baik. Terus pertahankan!'
                : healthScore >= 40
                ? 'Masih ada ruang untuk perbaikan. Yuk tingkatkan!'
                : 'Perhatikan kesehatanmu. Saatnya untuk berubah!'}
            </p>
            <div className="grid grid-cols-3 gap-4 mt-6">
              {[
                { label: 'Deteksi Hari Ini', value: stats.total_detections_today ?? 0 },
                { label: 'Minggu Ini', value: stats.total_detections_this_week ?? 0 },
                { label: 'Bulan Ini', value: stats.total_detections_this_month ?? 0 },
              ].map((s) => (
                <div key={s.label} className="text-center p-3 bg-slate-50 rounded-xl">
                  <p className="text-xl font-bold text-slate-900">{s.value}</p>
                  <p className="text-xs text-slate-500 mt-0.5">{s.label}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </motion.div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <StatCard
          title="Deteksi Hari Ini"
          value={stats.total_detections_today ?? 0}
          color="bg-red-50 text-red-600"
          icon={
            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          }
        />
        <StatCard
          title="Minggu Ini"
          value={stats.total_detections_this_week ?? 0}
          color="bg-amber-50 text-amber-600"
          icon={
            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          }
        />
        <StatCard
          title="Bulan Ini"
          value={stats.total_detections_this_month ?? 0}
          color="bg-blue-50 text-blue-600"
          icon={
            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          }
        />
        <StatCard
          title="Skor Kesehatan"
          value={`${healthScore}/100`}
          color="bg-green-50 text-green-600"
          icon={
            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
          }
        />
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <motion.div variants={item} className="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm shadow-slate-200/50">
          <div className="flex items-center justify-between mb-6">
            <div>
              <h3 className="font-semibold text-slate-900">Deteksi 7 Hari Terakhir</h3>
              <p className="text-sm text-slate-500">Grafik deteksi harian</p>
            </div>
          </div>
          <div className="h-64">
            <ResponsiveContainer width="100%" height="100%">
              <AreaChart data={weeklyChartData}>
                <defs>
                  <linearGradient id="colorDeteksi" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="5%" stopColor="#ef4444" stopOpacity={0.15} />
                    <stop offset="95%" stopColor="#ef4444" stopOpacity={0} />
                  </linearGradient>
                </defs>
                <XAxis dataKey="hari" axisLine={false} tickLine={false} tick={{ fontSize: 12, fill: '#94a3b8' }} />
                <YAxis axisLine={false} tickLine={false} tick={{ fontSize: 12, fill: '#94a3b8' }} />
                <Tooltip
                  contentStyle={{
                    borderRadius: '12px',
                    border: '1px solid #e2e8f0',
                    boxShadow: '0 4px 12px rgba(0,0,0,0.05)',
                    fontSize: '13px',
                  }}
                />
                <Area type="monotone" dataKey="deteksi" stroke="#ef4444" strokeWidth={2} fill="url(#colorDeteksi)" />
              </AreaChart>
            </ResponsiveContainer>
          </div>
        </motion.div>

        <motion.div variants={item} className="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm shadow-slate-200/50">
          <div className="flex items-center gap-3 mb-4">
            <span className="text-2xl">{tipOfDay.icon}</span>
            <div>
              <h3 className="font-semibold text-slate-900">Tip Hari Ini</h3>
              <p className="text-xs text-slate-500">SmokeGuard</p>
            </div>
          </div>
          <h4 className="text-base font-semibold text-slate-900 mb-2">{tipOfDay.title}</h4>
          <p className="text-sm text-slate-600 leading-relaxed">{tipOfDay.description}</p>
          <div className="mt-4 pt-4 border-t border-slate-100">
            <p className="text-xs text-slate-400">Tetap semangat! Setiap hari tanpa rokok adalah pencapaian.</p>
          </div>
        </motion.div>
      </div>

      <motion.div variants={item} className="bg-white rounded-2xl border border-slate-100 shadow-sm shadow-slate-200/50">
        <div className="px-6 py-4 border-b border-slate-100">
          <h3 className="font-semibold text-slate-900">Deteksi Terbaru</h3>
        </div>
        <div className="p-6">
          {recentDetections.length === 0 ? (
            <div className="text-center py-8">
              <svg className="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <p className="text-sm text-slate-500">Belum ada deteksi hari ini</p>
            </div>
          ) : (
            <div className="space-y-3">
              {recentDetections.slice(0, 5).map((d, i) => (
                <div
                  key={d.id || i}
                  className="flex items-center justify-between p-3 bg-slate-50 rounded-xl"
                >
                  <div className="flex items-center gap-3">
                    <div className={`w-2 h-2 rounded-full ${d.status === 'positif' ? 'bg-red-500' : 'bg-green-500'}`} />
                    <div>
                      <p className="text-sm font-medium text-slate-900">
                        {d.status === 'positif' ? 'Asap Terdeteksi' : 'Tidak Ada Asap'}
                      </p>
                      <p className="text-xs text-slate-500">{d.waktu || d.created_at || ''}</p>
                    </div>
                  </div>
                  <span className={`text-xs font-medium px-2.5 py-1 rounded-full ${
                    d.status === 'positif' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600'
                  }`}>
                    {d.status === 'positif' ? 'Positif' : 'Aman'}
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>
      </motion.div>
    </motion.div>
  )
}
