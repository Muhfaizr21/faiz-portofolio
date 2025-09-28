@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="min-h-screen flex items-center bg-gradient-to-br from-white via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-black relative overflow-hidden">
    <!-- Background Glow Animated -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-10 left-1/4 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl animate-glow"></div>
        <div class="absolute bottom-10 right-1/4 w-[28rem] h-[28rem] bg-purple-500/20 rounded-full blur-3xl animate-glow delay-700"></div>
    </div>

    <div class="container max-w-6xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="text-left space-y-6">
                <p class="text-sm uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400 animate-slide-up delay-200">
                    Hello, I'm
                </p>
                <h1 class="text-4xl sm:text-6xl font-extrabold leading-tight
                           bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600
                           animate-slide-up delay-400">
                    Muhammad Faiz Ramadhan
                </h1>
                <p class="text-lg text-gray-700 dark:text-gray-300 max-w-xl animate-slide-up delay-600">
                    <span class="font-semibold">Technological Advancement & Future Excellence</span> —
                    Mahasiswa Teknik Informatika Prodi Rekayasa Perangkat Lunak di Politeknik Negeri Indramayu, berfokus pada pembuatan solusi web
                    modern, scalable, dan siap produksi 🚀.
                </p>

                <!-- Buttons -->
                <div class="flex flex-wrap gap-4 pt-4 animate-slide-up delay-800">
                    <a href="/projects"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600
                              text-white rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transition transform duration-300">
                        🚀 Lihat Project
                    </a>
                    <a href="/contact"
                       class="inline-flex items-center gap-2 px-6 py-3 border border-gray-300 dark:border-gray-700
                              rounded-xl text-gray-800 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800
                              hover:scale-105 transition transform duration-300">
                        📩 Hubungi Saya
                    </a>
                </div>

                <!-- Info -->
                <div class="flex items-center gap-6 text-gray-600 dark:text-gray-400 animate-slide-up delay-[1000ms]">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c1.657 0 3-1.343 3-3S13.657 2 12 2 9 3.343 9 5s1.343 3 3 3zM6 20a6 6 0 1112 0H6z"/>
                        </svg>
                        <span class="text-sm">Politeknik Negeri Indramayu</span>
                    </div>
                    <span aria-hidden class="inline-block w-px h-4 bg-gray-200 dark:bg-gray-700"></span>
                    <div class="text-sm">Muhammad Faiz Ramadhan · 21 tahun</div>
                </div>
            </div>

            <!-- Profile Image -->
            <div class="flex justify-center lg:justify-end animate-slide-up delay-700">
                <div class="relative">
                    <!-- Glow behind image -->
                    <div class="absolute inset-0 w-64 h-64 bg-gradient-to-r from-indigo-400 to-purple-500
                                rounded-full blur-3xl opacity-30 animate-pulse"></div>
                    <div class="w-64 h-64 rounded-full overflow-hidden ring-4 ring-indigo-200 dark:ring-indigo-800
                                shadow-2xl transform hover:scale-105 transition duration-500 animate-float">
                        <img src="{{ asset('image/pp.jpeg') }}" alt="Foto Faiz" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Animations -->
<style>
@keyframes slide-up {
    0% { opacity: 0; transform: translateY(40px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-slide-up {
    opacity: 0;
    animation: slide-up 1s ease-out forwards;
}
.delay-200 { animation-delay: .2s; }
.delay-400 { animation-delay: .4s; }
.delay-600 { animation-delay: .6s; }
.delay-700 { animation-delay: .7s; }
.delay-800 { animation-delay: .8s; }
.delay-[1000ms] { animation-delay: 1s; }

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}
.animate-float {
    animation: float 4s ease-in-out infinite;
}

@keyframes glow {
    0%, 100% { transform: scale(1); opacity: .6; }
    50% { transform: scale(1.1); opacity: .9; }
}
.animate-glow {
    animation: glow 6s ease-in-out infinite;
}
</style>

<!-- ABOUT -->
<section class="bg-gray-50 dark:bg-gray-800 py-16">
    <div class="container max-w-4xl mx-auto px-6">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Tentang Saya</h2>
        <p class="mt-3 text-gray-700 dark:text-gray-300 leading-relaxed">
            Saya Faiz — dengan latar belakang Teknik Informatika, saya menyukai perancangan aplikasi web
            yang fokus pada performa, UX, dan maintainability. Saya aktif mempelajari teknologi modern
            seperti Laravel, Tailwind CSS, dan praktik DevOps ringan untuk mempermudah deployment.
        </p>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-4 bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="font-medium text-gray-900 dark:text-white">Visi</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Menjadi pebisnis teknologi yang mendorong inovasi tanpa batas.</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="font-medium text-gray-900 dark:text-white">Fokus</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Web apps, automation, dan integrasi layanan sederhana namun efektif.</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="font-medium text-gray-900 dark:text-white">Nilai</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Kualitas, efisiensi, dan kolaborasi.</p>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS -->
<section class="py-16">
    <div class="container max-w-6xl mx-auto px-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Skill Utama</h2>
            <div class="text-sm text-gray-500 dark:text-gray-400">Level: Intermediate → Advanced</div>
        </div>

        <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Laravel -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/laravel-2.svg" alt="Laravel" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">Laravel</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">API & Backend</div>
            </div>

            <!-- Tailwind -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://www.vectorlogo.zone/logos/tailwindcss/tailwindcss-icon.svg" alt="Tailwind CSS" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">Tailwind CSS</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Design Systems</div>
            </div>

            <!-- JavaScript -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/javascript-1.svg" alt="JavaScript" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">JavaScript</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Modern ES & DOM</div>
            </div>

            <!-- Python -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/python-5.svg" alt="Python" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">Python</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Scripting & ML basics</div>
            </div>

            <!-- Flutter -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/flutter-logo.svg" alt="Flutter" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">Flutter</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Mobile Development</div>
            </div>

            <!-- Dart -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/dart.svg" alt="Dart" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">Dart</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">App Logic & Backend</div>
            </div>

            <!-- React JS -->
            <div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
                <img src="https://cdn.worldvectorlogo.com/logos/react-2.svg" alt="React" class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
                <div class="font-semibold text-gray-900 dark:text-white">React JS</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Frontend & UI</div>
            </div>
            <!-- Figma -->
<div class="group p-6 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center hover:shadow-lg transition">
    <img src="https://upload.wikimedia.org/wikipedia/commons/3/33/Figma-logo.svg"
         alt="Figma"
         class="w-12 h-12 mb-3 group-hover:scale-110 transition-transform" />
    <div class="font-semibold text-gray-900 dark:text-white">Figma</div>
    <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">UI/UX Design</div>
</div>


        </div>
    </div>
</section>

<!-- PROJECTS (LARGE GRID — many cards to increase length) -->
<section class="bg-gray-50 dark:bg-gray-800 py-16">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Selected Projects</h2>
            <a href="/projects" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
        </div>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Project Card 1 -->
            <article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="h-44 bg-gray-200 dark:bg-gray-800">
                    <img src="https://via.placeholder.com/800x300" alt="Project 1" class="w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Sistem Informasi Desa</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Aplikasi manajemen data desa dengan fitur pelayanan publik.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-xs text-gray-500">Laravel • Tailwind</div>
                        <a href="#" class="text-sm text-indigo-600 hover:underline">Detail</a>
                    </div>
                </div>
            </article>

 <!-- Project 6 - SIMADE -->
<article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="h-44 bg-gray-200 dark:bg-gray-800">
        <img src="https://cdn-icons-png.flaticon.com/512/3105/3105767.png" alt="SIMADE" class="w-full h-full object-contain p-6">
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-gray-900 dark:text-white">SIMADE (Smart Village)</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Mobile & Web smart village management platform for digital governance.</p>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-gray-500">Laravel • Flutter • MySQL</div>
            <a href="#" class="text-sm text-indigo-600 hover:underline">Detail</a>
        </div>
    </div>
</article>

<!-- Project 7 - School Management App -->
<article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="h-44 bg-gray-200 dark:bg-gray-800">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="School Management" class="w-full h-full object-contain p-6">
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-gray-900 dark:text-white">School Management App</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Web solution for student data, attendance, and announcements.</p>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-gray-500">PHP • MySQL</div>
            <a href="#" class="text-sm text-indigo-600 hover:underline">Detail</a>
        </div>
    </div>
</article>

<!-- Project 8 - Asset Management System -->
<article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="h-44 bg-gray-200 dark:bg-gray-800">
        <img src="https://cdn-icons-png.flaticon.com/512/3176/3176363.png" alt="Asset Management" class="w-full h-full object-contain p-6">
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-gray-900 dark:text-white">Asset Management System</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Elegant platform for asset tracking, categorization, and maintenance.</p>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-gray-500">Laravel • MySQL • Bootstrap</div>
            <a href="#" class="text-sm text-indigo-600 hover:underline">Detail</a>
        </div>
    </div>
</article>

<!-- Project 9 - Hotel Management System -->
<article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="h-44 bg-gray-200 dark:bg-gray-800">
        <img src="https://cdn-icons-png.flaticon.com/512/1046/1046857.png" alt="Hotel Management" class="w-full h-full object-contain p-6">
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-gray-900 dark:text-white">Hotel Management System</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Web system for hotel booking, room management, and customer records.</p>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-gray-500">PHP • MySQL • Bootstrap</div>
            <a href="#" class="text-sm text-indigo-600 hover:underline">Detail</a>
        </div>
    </div>
</article>


        </div>
    </div>
</section>



<!-- TESTIMONIALS (minimal) -->
<section class="bg-gray-50 dark:bg-gray-800 py-16">
    <div class="container max-w-4xl mx-auto px-6">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Rekomendasi Singkat</h2>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <blockquote class="p-4 bg-white dark:bg-gray-900 rounded-lg border border-gray-100 dark:border-gray-700">
                <p class="text-gray-700 dark:text-gray-300">“Faiz mengerjakan project dengan rapi, dokumentasinya jelas dan komunikasinya baik.”</p>
                <cite class="mt-3 block text-sm text-gray-500">— Dosen Pembimbing</cite>
            </blockquote>
            <blockquote class="p-4 bg-white dark:bg-gray-900 rounded-lg border border-gray-100 dark:border-gray-700">
                <p class="text-gray-700 dark:text-gray-300">“Cepat tanggap saat ada issue, dan solusi yang diusulkan efisien.”</p>
                <cite class="mt-3 block text-sm text-gray-500">— Teman Tim</cite>
            </blockquote>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-16">
    <div class="container max-w-3xl mx-auto px-6">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Kontak</h2>
        <p class="mt-2 text-gray-600 dark:text-gray-300">Tertarik berkolaborasi? Isi form singkat ini atau hubungi langsung via email.</p>

        <form class="mt-6 grid grid-cols-1 gap-4" action="/contact/send" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input name="name" type="text" required placeholder="Nama"
                       class="px-4 py-3 border rounded-lg bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 focus:outline-none">
                <input name="email" type="email" required placeholder="Email"
                       class="px-4 py-3 border rounded-lg bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 focus:outline-none">
            </div>
            <input name="subject" type="text" placeholder="Subjek" class="px-4 py-3 border rounded-lg bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 focus:outline-none">
            <textarea name="message" rows="6" placeholder="Pesan"
                      class="px-4 py-3 border rounded-lg bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 focus:outline-none"></textarea>

            <div class="flex items-center justify-between">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Kirim Pesan
                </button>
                <div class="text-sm text-gray-500 dark:text-gray-400">atau email langsung: <a href="mailto:faiz@example.com" class="text-indigo-600">faiz@example.com</a></div>
            </div>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 py-8">
    <div class="container max-w-5xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-sm text-gray-600 dark:text-gray-300">&copy; {{ date('Y') }} Muhammad Faiz Ramadhan. All rights reserved.</div>
        <div class="flex items-center gap-4">
            <a href="https://github.com/faiz" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">GitHub</a>
            <a href="https://linkedin.com/in/faiz" target="_blank" class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">LinkedIn</a>
            <a href="/privacy" class="text-gray-500 dark:text-gray-400 text-sm hover:underline">Privacy</a>
        </div>
    </div>
</footer>

<!-- SMALL INLINE STYLES & SCRIPTS -->
<style>
    /* Small helpers: focus styles and subtle transitions */
    input:focus, textarea:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
    }
    /* Dark-mode fallback for non-tailwind envs */
    @media (prefers-color-scheme: dark) {
        body { background-color: #0f172a; color: #e5e7eb; }
    }
</style>

<script>
    // Small script: basic form UX (no external libs)
    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('form[action="/contact/send"]');
        forms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                // Basic client-side validation UX
                var submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerText = 'Mengirim...';
                }
                // Let form submit normally (server handles it). Re-enable after 10s in case of error.
                setTimeout(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerText = 'Kirim Pesan';
                    }
                }, 10000);
            });
        });
    });
</script>
@endsection
