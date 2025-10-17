@extends('layout')

@section('title', 'Extra Activities | Limu🦋 Portfolio')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-violet-100 via-white to-pink-100 py-16 px-6">
    <div class="max-w-4xl mx-auto">
        <!-- Page Title -->
        <h2 class="text-4xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-pink-500 mb-12 drop-shadow-sm">
            <span class="inline-block border-b-4 border-violet-400 pb-2">Extra Activities</span>
        </h2>

        <!-- Activity Cards -->
        <div class="space-y-6">
            <div class="bg-white/80 backdrop-blur-md border border-violet-100 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 flex items-start gap-4">
                <i class="fas fa-laptop-code text-pink-500 text-2xl mt-1"></i>
                <p class="text-gray-700 text-lg">
                    Engaged in <span class="font-semibold text-violet-700">tech seminars, coding contests</span>, and collaborative learning sessions to enhance technical and analytical skills.
                </p>
            </div>

            <div class="bg-white/80 backdrop-blur-md border border-violet-100 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 flex items-start gap-4">
                <i class="fas fa-chalkboard-teacher text-pink-500 text-2xl mt-1"></i>
                <p class="text-gray-700 text-lg">
                    Assisted in organizing <span class="font-semibold text-violet-700">programming workshops</span> and sessions on <span class="font-semibold text-violet-700">basic hardware maintenance</span>.
                </p>
            </div>

            <div class="bg-white/80 backdrop-blur-md border border-violet-100 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 flex items-start gap-4">
                <i class="fas fa-users text-pink-500 text-2xl mt-1"></i>
                <p class="text-gray-700 text-lg">
                    Gained valuable experience in <span class="font-semibold text-violet-700">teamwork</span>, <span class="font-semibold text-violet-700">event coordination</span>, and <span class="font-semibold text-violet-700">technical communication</span>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
