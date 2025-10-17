@extends('layout')

@section('title', 'Skills | Limu🦋 Portfolio')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-violet-100 via-white to-pink-100 py-16 px-6">
    <div class="max-w-5xl mx-auto">
        <!-- Page Title -->
        <h2 class="text-4xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-pink-500 mb-12 drop-shadow-sm">
            <span class="inline-block border-b-4 border-violet-400 pb-2">My Skills</span>
        </h2>

        <!-- Skill Cards -->
        <div class="grid md:grid-cols-2 gap-10">

            <!-- Programming Languages -->
            <div class="backdrop-blur-md bg-white/80 border border-violet-100 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8">
                <h3 class="text-2xl font-semibold mb-5 text-violet-700 flex items-center gap-3">
                    <i class="fas fa-code text-pink-500"></i> Programming Languages
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> C</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> C++</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Java</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Python</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Basic C#</li>
                </ul>
            </div>

            <!-- Tools & Technologies -->
            <div class="backdrop-blur-md bg-white/80 border border-violet-100 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-8">
                <h3 class="text-2xl font-semibold mb-5 text-violet-700 flex items-center gap-3">
                    <i class="fas fa-tools text-pink-500"></i> Tools & Technologies
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> MySQL</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Microsoft Excel, PowerPoint, Word</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Machine Learning</li>
                    <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Git & GitHub</li>
                </ul>
            </div>
        </div>

        <!-- Languages Section -->
        <div class="mt-16 backdrop-blur-md bg-white/80 border border-violet-100 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 max-w-lg mx-auto p-8">
            <h3 class="text-2xl font-semibold mb-5 text-violet-700 flex items-center gap-3">
                <i class="fas fa-language text-pink-500"></i> Languages
            </h3>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> English</li>
                <li class="flex items-center gap-2"><i class="fas fa-circle text-xs text-pink-400"></i> Bangla</li>
            </ul>
        </div>
    </div>
</div>
@endsection
