<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BelajarPas — Temukan Cara Belajar Paling Pas dalam 5 Menit</title>
    <meta name="description" content="Bingung mulai belajar dari mana? BelajarPas membantu kamu menemukan metode dan alur belajar paling pas dalam 5 menit.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Fraunces"', 'Georgia', 'serif'],
                        sans: ['"Inter"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        paper: '#FAF8F5',
                        sand: '#F2EFE9',
                        ink: '#141413',
                        muted: '#5C5A55',
                        line: '#E4E0D5',
                        forest: '#1E4D3B',
                        terracotta: '#C85A32',
                    }
                }
            }
        }
    </script>
    <style>
        .ruled-bg {
            background-image: linear-gradient(to bottom, transparent 31px, #EAE6DC 32px);
            background-size: 100% 32px;
        }
    </style>
</head>
<body class="bg-paper text-ink font-sans antialiased selection:bg-terracotta selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-paper/90 backdrop-blur-md border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="#" class="font-serif text-xl font-semibold tracking-tight text-ink flex items-center gap-1.5">
                BelajarPas<span class="w-1.5 h-1.5 rounded-full bg-terracotta inline-block mb-2"></span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm text-muted">
                <a href="#masalah" class="hover:text-ink transition-colors">Masalah</a>
                <a href="#manfaat" class="hover:text-ink transition-colors">Manfaat</a>
                <a href="#cara-kerja" class="hover:text-ink transition-colors">Cara Kerja</a>
            </nav>

            <a href="#mulai" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-paper bg-ink hover:bg-forest rounded-full transition-colors">
                Mulai Kuis
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </header>

    <!-- Hero -->
    <section class="pt-16 pb-20 lg:pt-24 lg:pb-28 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2.5 font-mono text-xs uppercase tracking-widest text-forest mb-6">
                        <span class="w-2 h-2 bg-terracotta rounded-full"></span>
                        Diagnostik Belajar Personal &bull; 5 Menit
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-normal text-ink leading-[1.1] tracking-tight mb-6">
                        Bingung Mulai Belajar dari Mana? <em class="italic text-forest">Temukan Cara Belajar Paling Pas</em> dalam 5 Menit.
                    </h1>

                    <p class="text-lg text-muted leading-relaxed max-w-xl mb-10">
                        Berhenti meniru metode orang lain yang membuatmu cepat bosan. BelajarPas menyusun alur dan strategi belajar yang sesuai dengan ritme serta targetmu.
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#mulai" class="inline-flex items-center gap-3 px-7 py-3.5 text-sm font-medium text-paper bg-terracotta hover:bg-ink rounded-full transition-colors">
                            Mulai Kuis Singkat
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#cara-kerja" class="inline-flex items-center px-6 py-3.5 text-sm font-medium text-ink border border-line hover:border-ink rounded-full transition-colors">
                            Pelajari Cara Kerja
                        </a>
                    </div>
                </div>

                <!-- Tactile Index Card Preview -->
                <div class="lg:col-span-5">
                    <div class="bg-white border border-line rounded-2xl shadow-[0_12px_40px_-15px_rgba(20,20,19,0.08)] overflow-hidden">
                        <div class="px-6 py-4 bg-sand/70 border-b border-line flex items-center justify-between">
                            <span class="font-mono text-xs text-muted uppercase tracking-wider">Kartu Rencana #01</span>
                            <span class="font-mono text-xs text-forest bg-forest/10 px-2.5 py-0.5 rounded-full">Siap Dipakai</span>
                        </div>
                        <div class="p-6 ruled-bg">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-muted mb-1">Profil Belajar</p>
                            <p class="font-serif text-xl text-ink mb-6">Fokus Terarah &bull; 25 Menit/Hari</p>

                            <p class="font-mono text-[11px] uppercase tracking-wider text-muted mb-3">Urutan Materi Prioritas</p>
                            <ol class="space-y-3 text-sm text-ink">
                                <li class="flex items-baseline gap-3">
                                    <span class="font-mono text-xs text-terracotta">01.</span>
                                    <span>Pahami konsep inti tanpa menghafal semua detail</span>
                                </li>
                                <li class="flex items-baseline gap-3">
                                    <span class="font-mono text-xs text-terracotta">02.</span>
                                    <span>Praktik langsung dengan 1 studi kasus kecil</span>
                                </li>
                                <li class="flex items-baseline gap-3">
                                    <span class="font-mono text-xs text-terracotta">03.</span>
                                    <span>Evaluasi target mingguan yang terukur</span>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Masalah yang Diselesaikan -->
    <section id="masalah" class="py-20 lg:py-24 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid lg:grid-cols-12 gap-10 mb-14">
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs uppercase tracking-widest text-terracotta mb-3">Masalah yang Diselesaikan</p>
                    <h2 class="font-serif text-3xl sm:text-4xl text-ink leading-tight">
                        Kenapa sering berhenti di tengah jalan?
                    </h2>
                </div>
                <div class="lg:col-span-7 flex items-end">
                    <p class="text-muted text-base sm:text-lg max-w-xl">
                        Sebagian besar hambatan belajar bukan soal kemampuan, melainkan tidak adanya peta jalan yang sesuai dengan kondisi diri sendiri.
                    </p>
                </div>
            </div>

            <div class="divide-y divide-line border-t border-b border-line">
                <!-- 1 -->
                <div class="py-8 grid md:grid-cols-12 gap-4 items-baseline">
                    <div class="md:col-span-2 font-mono text-sm text-terracotta">01 / MASALAH</div>
                    <h3 class="md:col-span-4 font-serif text-2xl text-ink">Materi Terlalu Menumpuk</h3>
                    <p class="md:col-span-6 text-muted leading-relaxed">Bingung memilih materi mana yang harus dipelajari lebih dulu.</p>
                </div>
                <!-- 2 -->
                <div class="py-8 grid md:grid-cols-12 gap-4 items-baseline">
                    <div class="md:col-span-2 font-mono text-sm text-terracotta">02 / MASALAH</div>
                    <h3 class="md:col-span-4 font-serif text-2xl text-ink">Metode Kurang Cocok</h3>
                    <p class="md:col-span-6 text-muted leading-relaxed">Ikut cara belajar orang lain, tapi malah cepat bosan atau sulit paham.</p>
                </div>
                <!-- 3 -->
                <div class="py-8 grid md:grid-cols-12 gap-4 items-baseline">
                    <div class="md:col-span-2 font-mono text-sm text-terracotta">03 / MASALAH</div>
                    <h3 class="md:col-span-4 font-serif text-2xl text-ink">Belajar Tanpa Arah</h3>
                    <p class="md:col-span-6 text-muted leading-relaxed">Tidak punya jadwal atau target terukur sehingga sering berhenti di tengah jalan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manfaat -->
    <section id="manfaat" class="py-20 lg:py-24 bg-sand/60 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl mb-14">
                <p class="font-mono text-xs uppercase tracking-widest text-forest mb-3">Manfaat</p>
                <h2 class="font-serif text-3xl sm:text-4xl text-ink leading-tight">
                    Dirancang agar kamu langsung bergerak, bukan sekadar merencanakan.
                </h2>
            </div>

            <div class="grid md:grid-cols-12 gap-6">
                <!-- Manfaat 1 (Highlight) -->
                <div class="md:col-span-6 bg-forest text-paper p-8 sm:p-10 rounded-2xl flex flex-col justify-between">
                    <span class="font-mono text-xs uppercase tracking-widest text-paper/70 mb-8 block">01 &mdash; Personal</span>
                    <div>
                        <h3 class="font-serif text-2xl sm:text-3xl mb-3">Rekomendasi Personal</h3>
                        <p class="text-paper/85 leading-relaxed">Materi dan metode belajar disesuaikan langsung dengan profil dan tujuanmu.</p>
                    </div>
                </div>

                <!-- Manfaat 2 & 3 -->
                <div class="md:col-span-6 grid gap-6">
                    <div class="bg-white border border-line p-8 rounded-2xl">
                        <span class="font-mono text-xs uppercase tracking-widest text-terracotta mb-4 block">02 &mdash; Efisien</span>
                        <h3 class="font-serif text-2xl text-ink mb-2">Hemat Waktu</h3>
                        <p class="text-muted leading-relaxed">Fokus hanya pada materi yang paling berdampak, bukan sekadar menghafal semuanya.</p>
                    </div>
                    <div class="bg-white border border-line p-8 rounded-2xl">
                        <span class="font-mono text-xs uppercase tracking-widest text-terracotta mb-4 block">03 &mdash; Aplikatif</span>
                        <h3 class="font-serif text-2xl text-ink mb-2">Terstruktur &amp; Praktis</h3>
                        <p class="text-muted leading-relaxed">Langsung dapat panduan langkah demi langkah yang siap dipraktikkan hari ini juga.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="py-20 lg:py-24 border-b border-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="max-w-2xl mb-14">
                <p class="font-mono text-xs uppercase tracking-widest text-terracotta mb-3">Cara Kerja</p>
                <h2 class="font-serif text-3xl sm:text-4xl text-ink leading-tight">
                    Tiga langkah dari bingung menjadi terarah.
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="border-t-2 border-ink pt-6">
                    <div class="flex items-center justify-between font-mono text-xs text-muted mb-4">
                        <span>LANGKAH 01</span>
                        <span>&lt; 2 MENIT</span>
                    </div>
                    <h3 class="font-serif text-xl text-ink mb-3">Jawab Kuis Singkat</h3>
                    <p class="text-muted text-sm leading-relaxed">Isi beberapa pertanyaan ringan seputar kebiasaan dan target belajarmu (kurang dari 2 menit).</p>
                </div>

                <div class="border-t-2 border-ink pt-6">
                    <div class="flex items-center justify-between font-mono text-xs text-muted mb-4">
                        <span>LANGKAH 02</span>
                        <span>OTOMATIS</span>
                    </div>
                    <h3 class="font-serif text-xl text-ink mb-3">Sistem Menganalisis</h3>
                    <p class="text-muted text-sm leading-relaxed">BelajarPas mencocokkan jawabanmu dengan metode dan alur belajar yang paling efektif.</p>
                </div>

                <div class="border-t-2 border-terracotta pt-6">
                    <div class="flex items-center justify-between font-mono text-xs text-terracotta mb-4">
                        <span>LANGKAH 03</span>
                        <span>HASIL INSTAN</span>
                    </div>
                    <h3 class="font-serif text-xl text-ink mb-3">Terima Rencana Belajarmu</h3>
                    <p class="text-muted text-sm leading-relaxed">Dapatkan hasil analisis beserta rekomendasi materi yang siap kamu ikuti.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section id="mulai" class="py-20 lg:py-24">
        <div class="max-w-4xl mx-auto px-5 sm:px-8 text-center">
            <p class="font-mono text-xs uppercase tracking-widest text-forest mb-4">Mulai Sekarang</p>
            <h2 class="font-serif text-3xl sm:text-5xl text-ink leading-tight mb-6">
                Siap menemukan cara belajar yang benar-benar pas untukmu?
            </h2>
            <p class="text-muted text-lg max-w-xl mx-auto mb-10">
                Hanya butuh 5 menit untuk mendapatkan panduan belajar yang terstruktur dan siap dipraktikkan hari ini.
            </p>
            <button type="button" onclick="alert('Kuis BelajarPas siap dihubungkan ke halaman kuis Anda!')" class="inline-flex items-center gap-3 px-8 py-4 text-sm font-medium text-paper bg-ink hover:bg-terracotta rounded-full transition-colors cursor-pointer">
                Mulai Kuis BelajarPas
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-line py-8">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-muted font-mono">
            <span>BelajarPas &copy; {{ date('Y') }}</span>
            <span>Belajar lebih terarah, dalam 5 menit.</span>
        </div>
    </footer>

</body>
</html>
