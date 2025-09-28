@extends('layouts.app')

@section('content')
<section class="relative py-20 px-6 bg-gradient-to-br from-indigo-50 via-white to-indigo-100 overflow-hidden">
    <!-- Background Glow -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-20 left-1/4 w-72 h-72 bg-indigo-300/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-1/4 w-72 h-72 bg-purple-300/30 rounded-full blur-3xl"></div>
    </div>

    <!-- Heading -->
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-5xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">
            Contact Me
        </h2>
        <p class="text-lg text-gray-600 mb-12">Mari berkolaborasi atau berdiskusi lebih lanjut 🚀</p>
    </div>

    <!-- Contact Cards -->
    <div class="grid gap-8 max-w-3xl mx-auto">

        <!-- Email -->
        <a href="mailto:faizramadhan021104@gmail.com" target="_blank"
           class="group flex items-center gap-5 bg-white/70 backdrop-blur-md shadow-lg rounded-2xl p-6
                  hover:shadow-indigo-300/50 hover:-translate-y-2 transition duration-300">
            <div class="w-16 h-16 flex items-center justify-center rounded-xl bg-gradient-to-br from-red-100 to-red-200 group-hover:scale-110 transition">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Email" class="w-8 h-8">
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-xl font-semibold text-indigo-700">faizramadhan021104@gmail.com</p>
            </div>
        </a>

        <!-- LinkedIn -->
        <a href="https://www.linkedin.com/in/muhammad-faiz-ramadhan-215a3625b/" target="_blank"
           class="group flex items-center gap-5 bg-white/70 backdrop-blur-md shadow-lg rounded-2xl p-6
                  hover:shadow-blue-300/50 hover:-translate-y-2 transition duration-300">
            <div class="w-16 h-16 flex items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 group-hover:scale-110 transition">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="LinkedIn" class="w-8 h-8">
            </div>
            <div>
                <p class="text-sm text-gray-500">LinkedIn</p>
                <p class="text-xl font-semibold text-blue-700">linkedin.com/in/Muhammad-Faiz-Ramadhan</p>
            </div>
        </a>

        <!-- GitHub -->
        <a href="https://github.com/Muhfaizr21" target="_blank"
           class="group flex items-center gap-5 bg-white/70 backdrop-blur-md shadow-lg rounded-2xl p-6
                  hover:shadow-gray-400/50 hover:-translate-y-2 transition duration-300">
            <div class="w-16 h-16 flex items-center justify-center rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 group-hover:scale-110 transition">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733553.png" alt="GitHub" class="w-8 h-8">
            </div>
            <div>
                <p class="text-sm text-gray-500">GitHub</p>
                <p class="text-xl font-semibold text-gray-800">github.com/Muhfaizr21</p>
            </div>
        </a>

    </div>
</section>
@endsection
