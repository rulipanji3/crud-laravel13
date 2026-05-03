<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me | My Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-300 antialiased">

    <nav class="p-6 bg-gray-800/50 border-b border-gray-700 shadow-sm sticky top-0 backdrop-blur-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-400">Rully Panji</h1>
            <a href="/mobil" class="text-gray-400 hover:text-indigo-400 transition">Kembali ke Projek ME</a>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12">
        <div class="max-w-4xl mx-auto">
            
            <section class="flex flex-col md:flex-row items-center gap-12 mb-16">
                <div class="w-48 h-48 rounded-full overflow-hidden shadow-2xl flex-shrink-0 border-4 border-gray-700">
                    <img src="{{ asset('images/rully.jpg') }}" alt="Profile Picture" class="w-full h-full object-cover">
                </div>
                <div>
                    <h2 class="text-4xl font-extrabold mb-4 text-white">Halo, Saya <span class="text-indigo-400">Rully Panji Mustiko Pamungkas</span></h2>
                    <p class="text-lg text-gray-400 leading-relaxed">
                        Saya adalah seorang pemula pengembang web yang antusias menciptakan solusi digital yang elegan dan fungsional. 
                        Dengan fokus pada performa dan pengalaman pengguna, saya mengubah ide kompleks menjadi aplikasi yang mudah digunakan.
                    </p>
                </div>
            </section>

            <hr class="border-gray-800 mb-16">

            <div class="grid md:grid-cols-2 gap-12">
                
                <section>
                    <h3 class="text-2xl font-bold mb-6 flex items-center text-white">
                        <span class="bg-indigo-900/50 text-indigo-400 p-2 rounded-lg mr-3">💼</span>
                        Pengalaman & Pendidikan
                    </h3>
                    <div class="space-y-6">
                        <div class="border-l-4 border-indigo-500 pl-4">
                            <h4 class="font-bold text-lg text-white">Account Excecutive</h4>
                            <p class="text-sm text-gray-500">PT Eka Mas Republik. • 2026 - Sekarang</p>
                        </div>
                        <div class="border-l-4 border-gray-700 pl-4">
                            <h4 class="font-bold text-lg text-white">Diploma 3 Teknik Komputer</h4>
                            <p class="text-sm text-gray-500">Universitas Bina Sarana Informatika • Graduated November 2025</p>
                        </div>
                    </div>
                </section>

                <section>
                    <h3 class="text-2xl font-bold mb-6 flex items-center text-white">
                        <span class="bg-indigo-900/50 text-indigo-400 p-2 rounded-lg mr-3">🛠️</span>
                        Keahlian Teknis
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        @php
                            $skills = ['Laravel', 'Vue.js', 'MySQL', 'Tailwind CSS', 'Git', 'Flutter', 'Cisco'];
                        @endphp

                        @foreach($skills as $skill)
                            <span class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-full text-sm font-medium text-gray-300 shadow-sm hover:border-indigo-400 hover:text-indigo-400 transition">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </section>

            </div>

            <section class="mt-20 p-8 bg-indigo-700 rounded-3xl text-center text-white shadow-2xl">
                <h3 class="text-2xl font-bold mb-4">Ingin berkolaborasi?</h3>
                <p class="mb-6 opacity-90">Saya selalu terbuka untuk diskusi proyek baru atau sekadar menyapa.</p>
                <a href="https://www.tiktok.com/@sirepanji600" class="bg-white text-indigo-700 px-8 py-3 rounded-xl font-bold hover:bg-gray-100 transition shadow-lg">
                    Hubungi Saya
                </a>
            </section>

        </div>
    </main>

    <footer class="text-center py-10 text-gray-600 text-sm">
        &copy; {{ date('Y') }} Rullypanjie. Dibuat dengan Laravel &mdash; All Rights Reserved 🤣🤣🤣.
    </footer>

</body>
</html>