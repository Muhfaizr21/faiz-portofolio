@extends('layouts.app')

@section('content')
<section class="relative max-w-7xl mx-auto py-20 px-6">
    <!-- Heading -->
    <h2 class="text-5xl md:text-6xl font-extrabold text-center mb-16
               bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600
               bg-clip-text text-transparent">
        🚀 My Projects
    </h2>

    <!-- Grid Projects -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

        <!-- SIMADE -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=1" alt="SIMADE" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">SIMADE (Smart Village)</h3>
                <p class="text-gray-600 mt-2">Mobile & Web smart village management platform for digital governance.</p>
                <p class="mt-3 text-sm text-gray-500">Laravel · Flutter · MySQL</p>
            </div>
        </article>

        <!-- School Management App -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=2" alt="School Management" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">School Management App</h3>
                <p class="text-gray-600 mt-2">Web solution for student data, attendance, and announcements.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL</p>
            </div>
        </article>

        <!-- Asset Management System -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=3" alt="Asset Management" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Asset Management System</h3>
                <p class="text-gray-600 mt-2">Elegant platform for asset tracking, categorization, and maintenance.</p>
                <p class="mt-3 text-sm text-gray-500">Laravel · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Hotel Management System -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=4" alt="Hotel Management" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Hotel Management System</h3>
                <p class="text-gray-600 mt-2">Web system for hotel booking, room management, and customer records.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Laundry Service App -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=5" alt="Laundry Service" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Laundry Service App</h3>
                <p class="text-gray-600 mt-2">Digital laundry management for orders, transactions, and tracking.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Rental Mobil -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=6" alt="Rental Mobil" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Jasa Rental Mobil</h3>
                <p class="text-gray-600 mt-2">Company profile digital rent management for orders.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Sekolahku -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=7" alt="Sekolahku" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Sekolahku (Landing Page)</h3>
                <p class="text-gray-600 mt-2">Landing page sederhana untuk sekolah.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Neper Tech -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=8" alt="Neper Tech" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Neper Tech</h3>
                <p class="text-gray-600 mt-2">Web-based attendance management system.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · Bootstrap</p>
            </div>
        </article>

        <!-- Quran Online -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=9" alt="Quran Online" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Quran Online</h3>
                <p class="text-gray-600 mt-2">Website Quran online untuk membaca secara responsif.</p>
                <p class="mt-3 text-sm text-gray-500">PHP · MySQL · JS · Bootstrap</p>
            </div>
        </article>

        <!-- Film ReactJS -->
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="https://picsum.photos/600/400?random=10" alt="Film ReactJS" class="w-full h-44 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold">Film Website</h3>
                <p class="text-gray-600 mt-2">A simple online movie website from Dea Afrizal’s class.</p>
                <p class="mt-3 text-sm text-gray-500">React.JS</p>
            </div>
        </article>

    </div>
</section>
@endsection
