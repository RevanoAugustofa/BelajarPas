<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis — BelajarPas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-canvas text-ink font-sans antialiased min-h-screen flex flex-col">
    <header class="border-b border-gray-200 bg-white/80 backdrop-blur-md sticky top-0 z-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-display font-bold text-xl tracking-tight text-ink">
                Belajar<span class="text-cobalt-600">Pas</span>
            </a>
            <a href="{{ route('quiz.index') }}" class="text-sm font-medium text-cobalt-600 hover:text-cobalt-700">
                Ulangi Kuis
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 py-10 space-y-6">
        <!-- Kartu Hasil Utama -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-cobalt-50 text-cobalt-700 border border-cobalt-100">
                    {{ $result['badge'] }}
                </span>
                <span class="text-xs text-muted">
                    Peserta: <strong class="text-ink">{{ $name }}</strong> ({{ $email }})
                </span>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink mb-3">
                Halo {{ $name }}, kamu adalah {{ $result['title'] }}!
            </h1>
            <p class="text-muted text-base leading-relaxed">
                {{ $result['description'] }}
            </p>
        </section>

        <!-- Rincian Skor -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            <h2 class="font-display text-lg font-bold text-ink mb-4">Rincian Penilaian (dari {{ $totalQuestions }} pertanyaan)</h2>
            <div class="space-y-4">
                @php
                    $labels = [
                        'visual' => 'Visual',
                        'auditori' => 'Auditori',
                        'kinestetik' => 'Kinestetik',
                        'membaca' => 'Membaca & Menulis',
                    ];
                @endphp
                @foreach ($scores as $type => $score)
                    @php
                        $pct = $totalQuestions > 0 ? round(($score / $totalQuestions) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-ink">{{ $labels[$type] ?? ucfirst($type) }}</span>
                            <span class="text-muted">{{ $score }}/{{ $totalQuestions }} ({{ $pct }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $type === $topType ? 'bg-cobalt-600' : 'bg-gray-400' }} rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Tips Singkat -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            <h2 class="font-display text-lg font-bold text-ink mb-4">Tips Singkat Untukmu</h2>
            <ul class="space-y-3">
                @foreach ($result['tips'] as $tip)
                    <li class="flex items-start gap-3 text-sm sm:text-base text-ink">
                        <span class="mt-1 w-5 h-5 rounded-full bg-cobalt-50 text-cobalt-600 flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                        <span>{{ $tip }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <a href="{{ url('/') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm font-medium text-ink hover:bg-gray-50 transition">
                Kembali ke Beranda
            </a>
            <a href="{{ route('quiz.index') }}" class="px-6 py-2.5 rounded-xl bg-cobalt-600 text-white text-sm font-semibold hover:bg-cobalt-700 transition">
                Coba Kuis Lagi
            </a>
        </div>
    </main>
</body>
</html>
