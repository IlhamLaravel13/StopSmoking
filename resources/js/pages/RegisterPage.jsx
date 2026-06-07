import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { motion } from 'framer-motion'
import useAuthStore from '../store/authStore'

function getPasswordStrength(password) {
  let score = 0
  if (password.length >= 8) score += 25
  if (/[a-z]/.test(password)) score += 15
  if (/[A-Z]/.test(password)) score += 20
  if (/[0-9]/.test(password)) score += 20
  if (/[^a-zA-Z0-9]/.test(password)) score += 20
  return score
}

function getStrengthLabel(score) {
  if (score === 0) return ''
  if (score < 30) return { label: 'Lemah', color: 'bg-red-500', textColor: 'text-red-600' }
  if (score < 60) return { label: 'Sedang', color: 'bg-amber-500', textColor: 'text-amber-600' }
  if (score < 80) return { label: 'Kuat', color: 'bg-lime-500', textColor: 'text-lime-600' }
  return { label: 'Sangat Kuat', color: 'bg-green-500', textColor: 'text-green-600' }
}

export default function RegisterPage() {
  const [form, setForm] = useState({ name: '', email: '', password: '', password_confirmation: '' })
  const [focused, setFocused] = useState({})
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const register = useAuthStore((s) => s.register)
  const login = useAuthStore((s) => s.login)
  const navigate = useNavigate()

  const handleChange = (e) => setForm({ ...form, [e.target.name]: e.target.value })

  const passwordStrength = getPasswordStrength(form.password)
  const strengthInfo = getStrengthLabel(passwordStrength)
  const passwordsMatch = form.password === form.password_confirmation
  const isFormValid = form.name && form.email && form.password && form.password_confirmation && passwordsMatch

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    if (form.password !== form.password_confirmation) {
      setError('Konfirmasi password tidak cocok.')
      return
    }
    setLoading(true)
    try {
      await register({
        name: form.name,
        email: form.email,
        password: form.password,
        password_confirmation: form.password_confirmation,
      })
      await login(form.email, form.password)
      navigate('/dashboard')
    } catch (err) {
      setError(typeof err === 'string' ? err : err?.error || err?.message || 'Registrasi gagal. Silakan coba lagi.')
    } finally {
      setLoading(false)
    }
  }

  const fields = [
    { name: 'name', label: 'Nama Lengkap', type: 'text' },
    { name: 'email', label: 'Email', type: 'email' },
    { name: 'password', label: 'Password', type: 'password' },
    { name: 'password_confirmation', label: 'Konfirmasi Password', type: 'password' },
  ]

  return (
    <div className="min-h-screen flex">
      <div className="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 relative overflow-hidden items-center justify-center">
        <div className="absolute inset-0">
          <div className="absolute top-20 right-10 w-72 h-72 bg-red-500/20 rounded-full blur-3xl" />
          <div className="absolute bottom-20 left-10 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl" />
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-600/5 rounded-full blur-3xl" />
        </div>
        <motion.div
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.8 }}
          className="relative z-10 text-center px-16"
        >
          <div className="w-20 h-20 bg-gradient-to-br from-red-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-red-500/20">
            <svg className="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
          </div>
          <h1 className="text-4xl font-bold text-white mb-4">Mulai Perjalananmu</h1>
          <p className="text-slate-400 text-lg leading-relaxed max-w-md mx-auto">
            Bergabung dengan ribuan lainnya yang telah berhasil meninggalkan kebiasaan merokok.
          </p>
          <div className="mt-12 grid grid-cols-1 gap-4 max-w-sm mx-auto">
            <div className="flex items-center gap-4 bg-white/5 rounded-xl p-4 backdrop-blur-sm">
              <div className="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center shrink-0">
                <svg className="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <p className="text-slate-300 text-sm text-left">Pantau kemajuan berhenti merokok</p>
            </div>
            <div className="flex items-center gap-4 bg-white/5 rounded-xl p-4 backdrop-blur-sm">
              <div className="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center shrink-0">
                <svg className="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <p className="text-slate-300 text-sm text-left">Dapatkan tips harian yang personal</p>
            </div>
            <div className="flex items-center gap-4 bg-white/5 rounded-xl p-4 backdrop-blur-sm">
              <div className="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center shrink-0">
                <svg className="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <p className="text-slate-300 text-sm text-left">Lacak deteksi asap rokok real-time</p>
            </div>
          </div>
        </motion.div>
      </div>

      <div className="flex-1 flex items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 p-4">
        <motion.div
          initial={{ opacity: 0, x: 20 }}
          animate={{ opacity: 1, x: 0 }}
          transition={{ duration: 0.6, delay: 0.2 }}
          className="w-full max-w-md"
        >
          <div className="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-slate-200/60 p-8 border border-white/50">
            <div className="text-center mb-8">
              <div className="w-14 h-14 bg-gradient-to-br from-red-500 to-amber-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-red-500/20">
                <svg className="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
              </div>
              <h2 className="text-2xl font-bold text-slate-900">Buat Akun Baru</h2>
              <p className="text-slate-500 mt-2">Isi data diri anda</p>
            </div>

            {error && (
              <motion.div
                initial={{ opacity: 0, y: -10 }}
                animate={{ opacity: 1, y: 0 }}
                className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2"
              >
                <svg className="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {error}
              </motion.div>
            )}

            <form onSubmit={handleSubmit} className="space-y-5">
              {fields.map(({ name, label, type }) => (
                <div className="relative" key={name}>
                  <input
                    type={type}
                    name={name}
                    id={name}
                    value={form[name]}
                    onChange={handleChange}
                    onFocus={() => setFocused((p) => ({ ...p, [name]: true }))}
                    onBlur={() => setFocused((p) => ({ ...p, [name]: false }))}
                    className="peer w-full px-4 pt-5 pb-2 border-2 border-slate-200 rounded-xl bg-white focus:outline-none focus:border-red-500 focus:ring-0 transition-colors"
                    placeholder=" "
                    required
                  />
                  <label
                    htmlFor={name}
                    className={`absolute left-4 transition-all pointer-events-none ${
                      focused[name] || form[name]
                        ? 'top-2 text-xs text-red-500 font-medium'
                        : 'top-1/2 -translate-y-1/2 text-sm text-slate-400'
                    }`}
                  >
                    {label}
                  </label>
                </div>
              ))}

              {form.password && (
                <div className="space-y-2">
                  <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <motion.div
                      initial={{ width: 0 }}
                      animate={{ width: `${passwordStrength}%` }}
                      transition={{ duration: 0.4 }}
                      className={`h-full rounded-full ${strengthInfo.color}`}
                    />
                  </div>
                  {strengthInfo.label && (
                    <p className={`text-xs font-medium ${strengthInfo.textColor}`}>
                      Kekuatan password: {strengthInfo.label}
                    </p>
                  )}
                </div>
              )}

              {form.password_confirmation && !passwordsMatch && (
                <p className="text-xs text-red-500 -mt-3">Password tidak cocok</p>
              )}

              <button
                type="submit"
                disabled={loading || !isFormValid}
                className="w-full py-3.5 bg-gradient-to-r from-red-600 to-red-500 text-white font-semibold rounded-xl hover:from-red-700 hover:to-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-red-500/20"
              >
                {loading ? (
                  <span className="flex items-center justify-center gap-2">
                    <svg className="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none">
                      <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                      <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    Memproses...
                  </span>
                ) : (
                  'Daftar'
                )}
              </button>
            </form>

            <p className="mt-6 text-sm text-center text-slate-500">
              Sudah punya akun?{' '}
              <Link to="/login" className="text-red-600 font-semibold hover:text-red-700 transition-colors">
                Masuk
              </Link>
            </p>
          </div>
        </motion.div>
      </div>
    </div>
  )
}
