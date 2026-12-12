<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BelajarPas — Temukan Cara Belajar Paling Pas dalam 5 Menit</title>
    <meta name="description" content="Bingung mulai belajar dari mana? BelajarPas membantu kamu menemukan metode dan alur belajar paling pas dalam 5 Menit.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Outfit"', 'sans-serif'],
                        sans: ['"DM Sans"', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#F7F8FA',
                        ink: '#111827',
                        muted: '#4B5563',
                        cobalt: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        },
                        amber: {
                            50: '#FFFBEB',
                            400: '#FBBF24',
                            500: '#F59E0B',
                        },
                        emerald: {
                            50: '#ECFDF5',
                            500: '#10B981',
                            600: '#059669',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-canvas text-ink font-sans antialiased selection:bg-cobalt-600 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="#" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-cobalt-600 text-white font-display font-bold text-lg flex items-center justify-center border-b-4 border-cobalt-700">
                    B
                </div>
                <span class="font-display font-bold text-xl tracking-tight text-ink">Belajar<span class="text-cobalt-600">Pas</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-muted">
                <a href="#masalah" class="hover:text-cobalt-600 transition-colors">Masalah</a>
                <a href="#manfaat" class="hover:text-cobalt-600 transition-colors">Manfaat</a>
                <a href="#cara-kerja" class="hover:text-cobalt-600 transition-colors">Cara Kerja</a>
            </nav>

            <a href="#mulai" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white bg-cobalt-600 hover:bg-cobalt-700 rounded-xl border-b-4 border-cobalt-700 active:border-b-0 active:translate-y-1 transition-all">
                Mulai Kuis
            </a>
        </div>
    </header>

    <!-- Hero -->
    <section class="pt-14 pb-20 lg:pt-20 lg:pb-28 bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 text-center lg:text-left">
                    {{-- <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-400/40 text-amber-500 text-xs font-bold uppercase tracking-wider mb-6">
                        <span>&#9889;</span> Kuis Gaya Belajar &bull; 5 Menit
                    </div> --}}

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-ink leading-[1.15] tracking-tight mb-6">
                        Bingung Mulai Belajar dari Mana? Temukan Cara Belajar Paling Pas dalam <span class="text-cobalt-600">5 Menit.</span>
                    </h1>

                    <p class="text-lg text-muted leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                        Jawab beberapa pertanyaan singkat, dan dapatkan rekomendasi metode serta alur belajar yang paling cocok dengan kebiasaan dan targetmu.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="#mulai" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 text-base font-bold text-white bg-cobalt-600 hover:bg-cobalt-700 rounded-2xl border-b-4 border-cobalt-700 active:border-b-0 active:translate-y-1 transition-all">
                            Mulai Kuis Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="#cara-kerja" class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-4 text-base font-bold text-ink bg-canvas hover:bg-gray-100 border-2 border-gray-200 rounded-2xl transition-colors">
                            Lihat Cara Kerja
                        </a>
                    </div>
                </div>

                <!-- Interactive Quiz Card Preview -->
                <div class="lg:col-span-6">
                    <div class="bg-canvas border-2 border-gray-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                        <!-- Quiz Progress Bar -->
                        <div class="flex items-center justify-between text-xs font-bold text-muted mb-2">
                            <span>PERTANYAAN 1 DARI 5</span>
                            <span class="text-cobalt-600">20%</span>
                        </div>
                        <div class="w-full h-2.5 bg-gray-200 rounded-full overflow-hidden mb-6">
                            <div class="w-1/5 h-full bg-cobalt-600 rounded-full"></div>
                        </div>

                        <h3 class="font-display text-xl font-bold text-ink mb-5">
                            Saat mulai mempelajari topik baru, mana yang paling sering kamu rasakan?
                        </h3>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3.5 p-4 bg-white border-2 border-cobalt-600 rounded-2xl shadow-sm">
                                <span class="w-8 h-8 rounded-lg bg-cobalt-600 text-white font-display font-bold text-sm flex items-center justify-center shrink-0">A</span>
                                <span class="text-sm font-medium text-ink">Materi terlalu menumpuk, bingung mulai dari mana</span>
                            </div>
                            <div class="flex items-center gap-3.5 p-4 bg-white border-2 border-gray-200 rounded-2xl hover:border-gray-300 transition-colors">
                                <span class="w-8 h-8 rounded-lg bg-gray-100 text-muted font-display font-bold text-sm flex items-center justify-center shrink-0">B</span>
                                <span class="text-sm font-medium text-muted">Cepat bosan karena metode belajar kurang cocok</span>
                            </div>
                            <div class="flex items-center gap-3.5 p-4 bg-white border-2 border-gray-200 rounded-2xl hover:border-gray-300 transition-colors">
                                <span class="w-8 h-8 rounded-lg bg-gray-100 text-muted font-display font-bold text-sm flex items-center justify-center shrink-0">C</span>
                                <span class="text-sm font-medium text-muted">Sering berhenti di tengah jalan karena tanpa arah</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Masalah yang Diselesaikan -->
    <section id="masalah" class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-cobalt-600 uppercase tracking-widest">Masalah yang Diselesaikan</span>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl font-extrabold text-ink">Kenapa Belajar Sering Gagal Konsisten?</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-2xl border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 font-display font-extrabold text-lg flex items-center justify-center mb-5">1</div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Materi Terlalu Menumpuk</h3>
                    <p class="text-muted text-sm leading-relaxed">Bingung memilih materi mana yang harus dipelajari lebih dulu.</p>
                </div>

                <div class="bg-white p-7 rounded-2xl border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 font-display font-extrabold text-lg flex items-center justify-center mb-5">2</div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Metode Kurang Cocok</h3>
                    <p class="text-muted text-sm leading-relaxed">Ikut cara belajar orang lain, tapi malah cepat bosan atau sulit paham.</p>
                </div>

                <div class="bg-white p-7 rounded-2xl border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 font-display font-extrabold text-lg flex items-center justify-center mb-5">3</div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Belajar Tanpa Arah</h3>
                    <p class="text-muted text-sm leading-relaxed">Tidak punya jadwal atau target terukur sehingga sering berhenti di tengah jalan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manfaat -->
    <section id="manfaat" class="py-20 bg-white border-y border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Manfaat BelajarPas</span>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl font-extrabold text-ink">Apa yang Kamu Dapatkan?</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="p-7 rounded-2xl bg-canvas border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">1. Rekomendasi Personal</h3>
                    <p class="text-muted text-sm leading-relaxed">Materi dan metode belajar disesuaikan langsung dengan profil dan tujuanmu.</p>
                </div>

                <div class="p-7 rounded-2xl bg-canvas border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">2. Hemat Waktu</h3>
                    <p class="text-muted text-sm leading-relaxed">Fokus hanya pada materi yang paling berdampak, bukan sekadar menghafal semuanya.</p>
                </div>

                <div class="p-7 rounded-2xl bg-canvas border-2 border-gray-200">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">3. Terstruktur &amp; Praktis</h3>
                    <p class="text-muted text-sm leading-relaxed">Langsung dapat panduan langkah demi langkah yang siap dipraktikkan hari ini juga.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-cobalt-600 uppercase tracking-widest">Cara Kerja</span>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl font-extrabold text-ink">3 Langkah Mudah Memulai</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-2xl border-2 border-gray-200">
                    <span class="inline-block px-3 py-1 rounded-lg bg-cobalt-50 text-cobalt-600 font-display font-bold text-xs mb-4">LANGKAH 1</span>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Jawab Kuis Singkat</h3>
                    <p class="text-muted text-sm leading-relaxed">Isi beberapa pertanyaan ringan seputar kebiasaan dan target belajarmu (kurang dari 2 menit).</p>
                </div>

                <div class="bg-white p-7 rounded-2xl border-2 border-gray-200">
                    <span class="inline-block px-3 py-1 rounded-lg bg-cobalt-50 text-cobalt-600 font-display font-bold text-xs mb-4">LANGKAH 2</span>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Sistem Menganalisis</h3>
                    <p class="text-muted text-sm leading-relaxed">BelajarPas mencocokkan jawabanmu dengan metode dan alur belajar yang paling efektif.</p>
                </div>

                <div class="bg-white p-7 rounded-2xl border-2 border-cobalt-600">
                    <span class="inline-block px-3 py-1 rounded-lg bg-cobalt-600 text-white font-display font-bold text-xs mb-4">LANGKAH 3</span>
                    <h3 class="font-display text-xl font-bold text-ink mb-2">Terima Rencana Belajarmu</h3>
                    <p class="text-muted text-sm leading-relaxed">Dapatkan hasil analisis beserta rekomendasi materi yang siap kamu ikuti.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section id="mulai" class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto bg-cobalt-600 rounded-3xl p-8 sm:p-14 text-center text-white border-b-8 border-cobalt-700">
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold mb-4">Siap Menemukan Cara Belajar Paling Pas?</h2>
            <p class="text-cobalt-100 text-lg max-w-xl mx-auto mb-8">
                Ikuti kuis singkat kurang dari 2 menit dan dapatkan rencana belajarmu sekarang juga.
            </p>
            <button type="button" onclick="alert('Kuis BelajarPas siap dimulai!')" class="inline-flex items-center gap-2 px-8 py-4 text-base font-bold text-cobalt-700 bg-white hover:bg-cobalt-50 rounded-2xl border-b-4 border-gray-200 active:border-b-0 active:translate-y-1 transition-all cursor-pointer">
                Mulai Kuis Sekarang
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-muted">
            <span class="font-display font-bold text-ink">BelajarPas</span>
            <span>&copy; {{ date('Y') }} BelajarPas. Semua hak dilindungi.</span>
        </div>
    </footer>

</body>
</html>
