<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy 23rd Birthday! 🐾</title>
    <!-- Menggunakan Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts untuk font yang bulat dan imut -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            /* Background pattern tapak kucing imut menggunakan SVG inline (Tanpa Import File) */
            background-color: #ffeef2;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill='%23fbcfe8' fill-opacity='0.4'%3E%3Cpath d='M10 20c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm6-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-12 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm6 6c2.2 0 4-1.8 4-4s-1.8-4-4-4-4 1.8-4 4 1.8 4 4 4z'/%3E%3C/g%3E%3C/svg%3E");
        }
        .floating-cat {
            animation: float 4s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(3deg); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Container Utama dengan tema warna pastel imut -->
    <div class="max-w-2xl w-full bg-white/95 rounded-3xl shadow-2xl border-4 border-pink-200 p-8 text-center md:p-12 relative overflow-hidden">
        

        <!-- Karakter Kucing Utama (Floating) -->
        <div class="floating-cat text-7xl mb-4 select-none drop-shadow-md">🐱</div>

        <!-- Judul Ulang Tahun -->
        <h1 class="text-3xl md:text-4xl font-extrabold text-pink-600 mb-1 tracking-wide">
            Happy Birthday Qistina Aisya! 🎉
        </h1>
        <p class="text-gray-500 font-bold text-lg mb-6 bg-pink-100/60 inline-block px-4 py-1 rounded-full">
            ✨ Wish You All The Best at 23 ✨
        </p>

        <!-- Garis Pembatas Imut -->
        <div class="flex justify-center items-center gap-2 mb-6 text-pink-300">
            <span>───</span>
            <span class="text-xl">🐾</span>
            <span>───</span>
        </div>

        <!-- Isi Doa & Harapan -->
        <div class="space-y-4 text-gray-700 text-left text-sm md:text-base leading-relaxed">
            
            <!-- Doa Karir -->
            <div class="flex gap-4 bg-amber-50 p-4 rounded-2xl border-2 border-amber-100 hover:shadow-md transition-shadow">
                <div class="text-3xl flex items-center">💼</div>
                <div>
                    <h3 class="text-amber-700 font-bold text-base md:text-lg mb-0.5">Karier Cemerlang</h3>
                    <p class="text-gray-600">Semoga di usiamu yang ke-23 ini, jalan kariermu semakin terbuka lebar. Segala usaha, kerja keras, dan target kerjaanmu bisa terwujud dengan lancar!</p>
                </div>
            </div>

            <!-- Doa Kuliah -->
            <div class="flex gap-4 bg-sky-50 p-4 rounded-2xl border-2 border-sky-100 hover:shadow-md transition-shadow">
                <div class="text-3xl flex items-center">🎓</div>
                <div>
                    <h3 class="text-sky-700 font-bold text-base md:text-lg mb-0.5">Kelancaran Kuliah</h3>
                    <p class="text-gray-600">Untuk urusan kuliah, semoga selalu diberikan kemudahan, dilancarkan segala tugas akhir, ujian, sampai hari kelulusan nanti. Semangat terus!</p>
                </div>
            </div>

            <!-- Doa Tetap Orang Baik -->
            <div class="flex gap-4 bg-emerald-50 p-4 rounded-2xl border-2 border-emerald-100 hover:shadow-md transition-shadow">
                <div class="text-3xl flex items-center">✨</div>
                <div>
                    <h3 class="text-emerald-700 font-bold text-base md:text-lg mb-0.5">Tetap Menjadi Orang Baik</h3>
                    <p class="text-gray-600">Di mana pun kamu berada, aku berharap kamu tetap menjadi pribadi yang baik, tulus, penyayang kucing, dan hangat seperti yang aku kenal selama ini.</p>
                </div>
            </div>

            <!-- Doa Jodoh -->
            <div class="flex gap-4 bg-pink-50 p-4 rounded-2xl border-2 border-pink-100 hover:shadow-md transition-shadow">
                <div class="text-3xl flex items-center">💖</div>
                <div>
                    <h3 class="text-pink-700 font-bold text-base md:text-lg mb-0.5">Semoga Cepat Dapat Pacar!</h3>
                    <p class="text-gray-600">Nah ini yang penting! Semoga tahun ini kamu secepatnya dipertemukan sama pacar yang perhatian, peka, baik, dan pastinya sesuai dengan kriteria kemauan kamu, ya!</p>
                </div>
            </div>

        </div>

        <!-- Penutup -->
        <div class="mt-8 pt-6 border-t-2 border-dashed border-pink-100 text-xs md:text-sm text-pink-400 font-medium">
            Dibuat khusus dengan penuh keimutan 🐱 untuk sahabatku Qistina Aisya!
        </div>

    </div>

</body>
</html>