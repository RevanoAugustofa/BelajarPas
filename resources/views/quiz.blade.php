<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Gaya Belajar — BelajarPas</title>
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
            <span class="text-xs font-medium px-3 py-1 rounded-full bg-cobalt-50 text-cobalt-700 border border-cobalt-100">
                8 Pertanyaan
            </span>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Progress Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between text-sm font-medium text-muted mb-2">
                    <span id="step-label">Pertanyaan 1 dari {{ count($questions) }}</span>
                    <span id="step-percent">11%</span>
                </div>
                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div id="progress-bar" class="h-full bg-cobalt-600 transition-all duration-300 rounded-full" style="width: 11%"></div>
                </div>
            </div>

            <form id="quiz-form" action="{{ route('quiz.submit') }}" method="POST">
                @csrf

                <!-- 8 Pertanyaan -->
                @foreach ($questions as $index => $q)
                    <div class="quiz-step {{ $index === 0 ? '' : 'hidden' }}" data-step="{{ $index }}">
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ink mb-6 leading-snug">
                            {{ $q['id'] }}. {{ $q['question'] }}
                        </h2>

                        <div class="space-y-3">
                            @foreach ($q['options'] as $key => $label)
                                <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-cobalt-500 hover:bg-cobalt-50/40 transition has-[:checked]:border-cobalt-600 has-[:checked]:bg-cobalt-50">
                                    <input
                                        type="radio"
                                        name="answers[{{ $q['id'] }}]"
                                        value="{{ $key }}"
                                        class="mt-1 text-cobalt-600 focus:ring-cobalt-500"
                                        {{ old('answers.' . $q['id']) === $key ? 'checked' : '' }}
                                    >
                                    <span class="text-sm sm:text-base text-ink">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Step Terakhir: Formulir Nama & Email sebelum hasil ditampilkan -->
                <div class="quiz-step hidden" data-step="{{ count($questions) }}">
                    <div class="mb-6">
                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-cobalt-600 mb-2">
                            Langkah Terakhir
                        </span>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ink mb-2">
                            Isi Nama & Email untuk Melihat Hasilmu
                        </h2>
                        <p class="text-sm text-muted">
                            Hanya untuk personalisasi halaman hasil (dummy, tanpa login dan tidak disimpan ke database).
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-ink mb-1.5">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Budi Santoso"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-cobalt-500 focus:border-cobalt-500 text-sm sm:text-base"
                                required
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-ink mb-1.5">Alamat Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-cobalt-500 focus:border-cobalt-500 text-sm sm:text-base"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between gap-4">
                    <button
                        type="button"
                        id="prev-btn"
                        class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm font-medium text-ink hover:bg-gray-50 transition hidden"
                    >
                        Sebelumnya
                    </button>

                    <div class="ml-auto flex items-center gap-3">
                        <button
                            type="button"
                            id="next-btn"
                            class="px-6 py-2.5 rounded-xl bg-cobalt-600 text-white text-sm font-semibold hover:bg-cobalt-700 transition"
                        >
                            Selanjutnya
                        </button>

                        <button
                            type="submit"
                            id="submit-btn"
                            class="px-6 py-2.5 rounded-xl bg-cobalt-600 text-white text-sm font-semibold hover:bg-cobalt-700 transition hidden"
                        >
                            Lihat Hasil Kuis
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const steps = Array.from(document.querySelectorAll('.quiz-step'));
            const totalQuestions = {{ count($questions) }};
            const totalSteps = steps.length; // 8 questions + 1 form step
            let currentStep = 0;

            const stepLabel = document.getElementById('step-label');
            const stepPercent = document.getElementById('step-percent');
            const progressBar = document.getElementById('progress-bar');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');

            function updateUI() {
                steps.forEach((el, idx) => {
                    el.classList.toggle('hidden', idx !== currentStep);
                });

                const percent = Math.round(((currentStep + 1) / totalSteps) * 100);
                progressBar.style.width = percent + '%';
                stepPercent.textContent = percent + '%';

                if (currentStep < totalQuestions) {
                    stepLabel.textContent = `Pertanyaan ${currentStep + 1} dari ${totalQuestions}`;
                } else {
                    stepLabel.textContent = 'Data Diri';
                }

                prevBtn.classList.toggle('hidden', currentStep === 0);
                nextBtn.classList.toggle('hidden', currentStep === totalSteps - 1);
                submitBtn.classList.toggle('hidden', currentStep !== totalSteps - 1);
            }

            nextBtn.addEventListener('click', function () {
                const currentEl = steps[currentStep];
                if (currentStep < totalQuestions) {
                    const checked = currentEl.querySelector('input[type="radio"]:checked');
                    if (!checked) {
                        alert('Silakan pilih salah satu jawaban terlebih dahulu.');
                        return;
                    }
                }
                if (currentStep < totalSteps - 1) {
                    currentStep++;
                    updateUI();
                }
            });

            prevBtn.addEventListener('click', function () {
                if (currentStep > 0) {
                    currentStep--;
                    updateUI();
                }
            });

            updateUI();
        })();
    </script>
</body>
</html>
