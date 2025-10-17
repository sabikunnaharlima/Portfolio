<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Limu🦋 Portfolio')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        .gradient-bg {
            background: linear-gradient(90deg, #6366F1, #8B5CF6, #EC4899);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0%;
            height: 2px;
            background-color: white;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-indigo-100 text-gray-800 min-h-screen flex flex-col">

    <!-- 🌈 Navbar -->
    <nav class="gradient-bg text-white py-4 shadow-lg fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto flex flex-wrap justify-between items-center px-6">
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide drop-shadow-lg">
                <span class="text-pink-200">Limu🦋</span> Portfolio
            </h1>
            <ul class="flex flex-wrap space-x-4 md:space-x-8 mt-2 md:mt-0">
                <li><a href="{{ route('home') }}" class="nav-link hover:text-pink-200 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="nav-link hover:text-pink-200 transition">About</a></li>
                <li><a href="{{ route('skills') }}" class="nav-link hover:text-pink-200 transition">Skills</a></li>
                <li><a href="{{ route('activities') }}" class="nav-link hover:text-pink-200 transition">Activities</a></li>
                <li><a href="{{ route('projects') }}" class="nav-link hover:text-pink-200 transition">Projects</a></li>
                <li><a href="{{ route('contact') }}" class="nav-link hover:text-pink-200 transition">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- 🧩 Main Content -->
    <main class="container mx-auto flex-1 py-28 px-6 animate-fade-in">
        @yield('content')
    </main>

    <!-- 💫 Footer -->
    <footer class="bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 text-white text-center py-5 mt-10 shadow-inner">
        <p class="text-sm md:text-base font-medium tracking-wide">
            &copy; 2025 <span class="font-semibold">🌸Sabikun Nahar Lima🌸</span>
        </p>
    </footer>

</body>
</html>
