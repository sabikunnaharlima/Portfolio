@extends('layout')

@section('title', 'Projects | Limu🦋 Portfolio')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-violet-100 via-white to-pink-100 py-16 px-6">
    <div class="max-w-5xl mx-auto">
        <!-- Page Title -->
        <h2 class="text-4xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-violet-600 to-pink-500 mb-12 drop-shadow-sm">
            <span class="inline-block border-b-4 border-violet-400 pb-2">My Projects</span>
        </h2>

        <!-- Projects Section -->
        <div class="grid gap-10 md:grid-cols-2">

            <!-- Project 1 -->
            <div class="group relative bg-white/80 backdrop-blur-md border border-violet-100 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 p-8">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-gradient-to-b from-pink-500 to-violet-500 rounded-l-xl"></div>
                <h3 class="text-2xl font-semibold text-violet-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-utensils text-pink-500"></i> Catering Management System
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    A MySQL-based database project designed for efficient catering service operations.
                    It manages customer orders, menus, and billing, while implementing CRUD operations,
                    ER diagrams, and relational schemas to ensure data integrity and scalability.
                </p>
                <div class="mt-4 flex items-center gap-3 text-sm text-gray-600">
                    <span class="px-3 py-1 bg-violet-100 text-violet-700 rounded-full font-medium">MySQL</span>
                    <span class="px-3 py-1 bg-pink-100 text-pink-600 rounded-full font-medium">Database Design</span>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="group relative bg-white/80 backdrop-blur-md border border-violet-100 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 p-8">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-gradient-to-b from-pink-500 to-violet-500 rounded-l-xl"></div>
                <h3 class="text-2xl font-semibold text-violet-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-dumbbell text-pink-500"></i> Gymnasium Management System
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    Developed using C++ and MongoDB for seamless backend storage.
                    This system handles member registration, trainer assignments, and payment tracking,
                    improving proficiency in object-oriented programming and database connectivity.
                </p>
                <div class="mt-4 flex items-center gap-3 text-sm text-gray-600">
                    <span class="px-3 py-1 bg-violet-100 text-violet-700 rounded-full font-medium">C++</span>
                    <span class="px-3 py-1 bg-pink-100 text-pink-600 rounded-full font-medium">MongoDB</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
