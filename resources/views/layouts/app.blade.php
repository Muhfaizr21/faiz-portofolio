<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Muhammad Faiz Ramadhan - Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
    <!-- Navbar -->
    <nav class="fixed w-full z-20 top-0 left-0 bg-white/70 dark:bg-gray-900/70 backdrop-blur-md shadow-sm">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 h-16">
        <!-- Logo / Nama -->
        <a href="" class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent">
            Muhammad Faiz Ramadhan
        </a>

        <!-- Menu Desktop -->
        <div class="hidden md:flex space-x-8 font-medium">
            <a href="/" class="relative text-gray-700 dark:text-gray-300 hover:text-indigo-600 transition">
                Home
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all group-hover:w-full"></span>
            </a>
            <a href="/projects" class="relative text-gray-700 dark:text-gray-300 hover:text-indigo-600 transition">
                Projects
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all group-hover:w-full"></span>
            </a>
            <a href="/contact" class="relative text-gray-700 dark:text-gray-300 hover:text-indigo-600 transition">
                Contact
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all group-hover:w-full"></span>
            </a>
        </div>

        <!-- Hamburger (Mobile) -->
        <button class="md:hidden flex items-center text-gray-700 dark:text-gray-300 focus:outline-none" id="menu-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden md:hidden flex-col space-y-4 bg-white dark:bg-gray-900 px-6 py-4 shadow-md" id="menu">
        <a href="/" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600">Home</a>
        <a href="/projects" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600">Projects</a>
        <a href="/contact" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600">Contact</a>
    </div>
</nav>

<script>
    // Script toggle menu mobile
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    menuBtn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>


    <!-- Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-12 py-6">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; {{ date('Y') }} Muhammad Faiz Ramadhan. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
