@extends('layout')

@section('title', 'Home | Limu🦋 Portfolio')

@section('content')
<div class="text-center">
    <!-- 🌸 Profile Image -->
    <div class="relative inline-block">
        <img id="profile-img"
             src="{{ asset('Lima.jpg') }}"
             alt="Sabikun Nahar Lima"
             class="mx-auto w-52 h-52 object-cover rounded-full border-4 border-pink-500 shadow-xl cursor-pointer transition-transform transform hover:scale-105 hover:shadow-2xl">
        <p class="text-sm text-gray-500 mt-2">Click the image to enlarge 👆</p>
    </div>

    <!-- 🖼️ Modal (Full Image Popup) -->
    <div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50">
        <div class="relative">
            <img src="{{ asset('Lima.jpg') }}"
                 alt="Sabikun Nahar Lima Large"
                 class="rounded-2xl shadow-2xl w-[380px] md:w-[450px] border-4 border-white">
            <button id="closeModal"
                    class="absolute top-2 right-2 bg-white text-gray-700 rounded-full px-3 py-1 font-bold hover:bg-indigo-100">
                ✕
            </button>
        </div>
    </div>

    <!-- 🪶 Info Section -->
    <h2 class="text-4xl font-extrabold mt-6 text-indigo-700 drop-shadow-md">Sabikun Nahar Lima</h2>
    <p class="text-lg text-gray-700 mt-2">Computer Science & Engineering Student at IUBAT</p>
    <p class="mt-5 text-gray-600 max-w-2xl mx-auto leading-relaxed">
        I’m a motivated and hardworking CSE student passionate about software development,
        data analysis, and emerging technologies like machine learning.
        I love learning, exploring new technologies, and building projects that solve real-world problems.
    </p>

    <!-- 🎯 Buttons -->
    <div class="mt-8 space-x-4">
        <a href="{{ route('contact') }}"
           class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-full shadow-md transition">
           Contact Me
        </a>
    </div>

    <!-- 🌐 Social Links -->
    <div class="mt-10 flex justify-center space-x-8">
        <!-- LinkedIn -->
        <a href="https://www.linkedin.com/in/sabikun-nahar-lima-a584342b5/" target="_blank"
           class="flex items-center space-x-2 text-indigo-700 hover:text-pink-500 transition transform hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-10h3v10zm-1.5-11.268c-.966 0-1.75-.787-1.75-1.754s.784-1.753 1.75-1.753 1.75.786 1.75 1.753-.784 1.754-1.75 1.754zm13.5 11.268h-3v-5.604c0-1.336-.027-3.055-1.861-3.055-1.863 0-2.148 1.454-2.148 2.958v5.701h-3v-10h2.879v1.367h.041c.402-.762 1.387-1.561 2.857-1.561 3.056 0 3.624 2.011 3.624 4.629v5.565z"/>
            </svg>
            <span class="font-medium">LinkedIn</span>
        </a>

        <!-- GitHub -->
        <a href="https://github.com/sabikunnaharlima" target="_blank"
           class="flex items-center space-x-2 text-indigo-700 hover:text-pink-500 transition transform hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577v-2.02c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.757-1.333-1.757-1.089-.744.083-.729.083-.729 1.205.084 1.84 1.237 1.84 1.237 1.07 1.835 2.809 1.305 3.495.998.108-.775.418-1.305.762-1.605-2.665-.305-5.466-1.334-5.466-5.933 0-1.312.469-2.383 1.236-3.223-.123-.303-.536-1.523.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.398 3.003-.403 1.02.005 2.047.137 3.006.403 2.291-1.552 3.297-1.23 3.297-1.23.654 1.653.241 2.873.118 3.176.77.84 1.234 1.911 1.234 3.223 0 4.609-2.803 5.625-5.475 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.218.694.825.576 4.765-1.586 8.2-6.082 8.2-11.385 0-6.627-5.373-12-12-12z"/>
            </svg>
            <span class="font-medium">GitHub</span>
        </a>
    </div>
</div>

<!-- 📜 JavaScript for Image Modal -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const profileImg = document.getElementById('profile-img');
        const modal = document.getElementById('imageModal');
        const closeModal = document.getElementById('closeModal');

        profileImg.addEventListener('click', () => modal.classList.remove('hidden'));
        closeModal.addEventListener('click', () => modal.classList.add('hidden'));
        modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });
    });
</script>
@endsection
