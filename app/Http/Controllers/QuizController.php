<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * 8 pertanyaan kuis gaya belajar (dummy).
     */
    private function getQuestions(): array
    {
        return [
            [
                'id' => 1,
                'question' => 'Saat mempelajari hal baru yang cukup rumit, cara apa yang paling cepat membuatmu paham?',
                'options' => [
                    'visual' => 'Melihat diagram, grafik, atau video penjelasan',
                    'auditori' => 'Mendengarkan penjelasan langsung atau diskusi',
                    'kinestetik' => 'Langsung mencoba praktik atau simulasi sendiri',
                    'membaca' => 'Membaca artikel, buku, atau catatan terstruktur',
                ],
            ],
            [
                'id' => 2,
                'question' => 'Ketika harus mengingat informasi penting untuk ujian atau presentasi, kamu biasanya...',
                'options' => [
                    'visual' => 'Membuat mind map, highlight warna, atau sketsa',
                    'auditori' => 'Mengulanginya dengan suara keras atau merekamnya',
                    'kinestetik' => 'Menulis ulang sambil berjalan atau memperagakan',
                    'membaca' => 'Membuat ringkasan poin-poin di buku catatan',
                ],
            ],
            [
                'id' => 3,
                'question' => 'Suasana belajar seperti apa yang paling membuatmu fokus?',
                'options' => [
                    'visual' => 'Meja rapi dengan pencahayaan bagus dan bebas gangguan visual',
                    'auditori' => 'Ada musik instrumental pelan atau suasana diskusi',
                    'kinestetik' => 'Bisa bergerak bebas, tidak harus duduk diam terus',
                    'membaca' => 'Tenang dan sunyi agar bisa fokus membaca teks',
                ],
            ],
            [
                'id' => 4,
                'question' => 'Jika mendapat tugas proyek baru, langkah pertamamu adalah...',
                'options' => [
                    'visual' => 'Mencari referensi desain, contoh hasil jadi, atau flowchart',
                    'auditori' => 'Berdiskusi dengan teman atau mentor untuk tukar pikiran',
                    'kinestetik' => 'Langsung membuat prototipe atau eksperimen kecil',
                    'membaca' => 'Membaca panduan, dokumentasi, atau instruksi tertulis secara detail',
                ],
            ],
            [
                'id' => 5,
                'question' => 'Saat sedang bosan di tengah sesi belajar, apa yang paling ampuh mengembalikan semangatmu?',
                'options' => [
                    'visual' => 'Menonton video singkat yang menarik terkait materi',
                    'auditori' => 'Mendengarkan podcast atau mengobrol sebentar',
                    'kinestetik' => 'Peregangan fisik, jalan sebentar, atau ganti posisi',
                    'membaca' => 'Membaca kutipan inspiratif atau studi kasus singkat',
                ],
            ],
            [
                'id' => 6,
                'question' => 'Bagaimana caramu memahami petunjuk arah menuju tempat baru?',
                'options' => [
                    'visual' => 'Melihat peta atau rute di layar secara visual',
                    'auditori' => 'Mendengarkan instruksi suara dari navigasi atau orang lain',
                    'kinestetik' => 'Langsung jalan dan mengandalkan insting arah di lapangan',
                    'membaca' => 'Membaca daftar nama jalan dan patokan tertulis',
                ],
            ],
            [
                'id' => 7,
                'question' => 'Format materi belajar mana yang paling kamu sukai di platform online?',
                'options' => [
                    'visual' => 'Infografis, slide presentasi, dan video animasi',
                    'auditori' => 'Rekaman audio, webinar, atau sesi tanya jawab',
                    'kinestetik' => 'Kuis interaktif, studi kasus praktik, dan tantangan proyek',
                    'membaca' => 'E-book, modul PDF, dan rangkuman teks lengkap',
                ],
            ],
            [
                'id' => 8,
                'question' => 'Setelah selesai belajar, bagaimana kamu mengecek apakah kamu sudah benar-benar paham?',
                'options' => [
                    'visual' => 'Membayangkan kembali gambaran besar atau alurnya di kepala',
                    'auditori' => 'Mencoba menjelaskan ulang materi tersebut ke orang lain',
                    'kinestetik' => 'Mengerjakan latihan soal atau mempraktikkannya langsung',
                    'membaca' => 'Membaca ulang catatan dan memastikan tidak ada poin terlewat',
                ],
            ],
        ];
    }

    /**
     * Profil hasil dan tips singkat berdasarkan kategori dominan.
     */
    private function getResultProfiles(): array
    {
        return [
            'visual' => [
                'title' => 'Pembelajar Visual',
                'badge' => 'Visual Learner',
                'description' => 'Kamu paling cepat menyerap informasi melalui gambar, warna, diagram, dan tampilan visual yang terstruktur.',
                'tips' => [
                    'Gunakan mind map atau diagram alur saat merangkum materi baru.',
                    'Pakai stabilo atau kode warna berbeda untuk membedakan konsep penting.',
                    'Tonton video animasi atau infografis sebelum membaca teks panjang.',
                ],
            ],
            'auditori' => [
                'title' => 'Pembelajar Auditori',
                'badge' => 'Auditory Learner',
                'description' => 'Kamu lebih mudah memahami dan mengingat materi ketika mendengarkan penjelasan, berdiskusi, atau mengucapkannya.',
                'tips' => [
                    'Jelaskan ulang materi yang baru dipelajari dengan suaramu sendiri.',
                    'Manfaatkan podcast, rekaman kuliah, atau diskusi kelompok kecil.',
                    'Putar musik instrumental tenang tanpa lirik jika butuh fokus ekstra.',
                ],
            ],
            'kinestetik' => [
                'title' => 'Pembelajar Kinestetik',
                'badge' => 'Kinesthetic Learner',
                'description' => 'Kamu belajar paling efektif lewat praktik langsung, eksperimen, simulasi, dan aktivitas fisik.',
                'tips' => [
                    'Terapkan metode belajar sambil praktik (learning by doing) sesegera mungkin.',
                    'Gunakan teknik Pomodoro (25 menit belajar, 5 menit bergerak/istirahat).',
                    'Buat proyek mini atau latihan soal nyata daripada hanya membaca teori.',
                ],
            ],
            'membaca' => [
                'title' => 'Pembelajar Membaca & Menulis',
                'badge' => 'Read/Write Learner',
                'description' => 'Kamu sangat nyaman dengan teks, daftar poin, catatan rapi, dan referensi tertulis yang mendalam.',
                'tips' => [
                    'Tulis ulang ringkasan materi dengan bahasamu sendiri di buku catatan.',
                    'Buat daftar poin (bullet points) dan glosarium untuk istilah penting.',
                    'Baca dokumentasi, artikel, atau buku referensi secara bertahap.',
                ],
            ],
        ];
    }

    public function index()
    {
        return view('quiz', [
            'questions' => $this->getQuestions(),
        ]);
    }

    public function submit(Request $request)
    {
        $questions = $this->getQuestions();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'answers' => ['required', 'array', 'size:' . count($questions)],
        ];

        foreach ($questions as $q) {
            $rules['answers.' . $q['id']] = ['required', 'in:visual,auditori,kinestetik,membaca'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi sebelum melihat hasil.',
            'email.required' => 'Alamat email wajib diisi sebelum melihat hasil.',
            'email.email' => 'Format email tidak valid.',
            'answers.required' => 'Silakan jawab semua pertanyaan terlebih dahulu.',
            'answers.size' => 'Pastikan semua 8 pertanyaan sudah dijawab.',
        ]);

        $scores = [
            'visual' => 0,
            'auditori' => 0,
            'kinestetik' => 0,
            'membaca' => 0,
        ];

        foreach ($validated['answers'] as $answer) {
            if (isset($scores[$answer])) {
                $scores[$answer]++;
            }
        }

        arsort($scores);
        $topType = array_key_first($scores);
        $profiles = $this->getResultProfiles();
        $result = $profiles[$topType];

        return view('quiz-result', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'scores' => $scores,
            'totalQuestions' => count($questions),
            'topType' => $topType,
            'result' => $result,
        ]);
    }
}
