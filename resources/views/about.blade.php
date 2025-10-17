@extends('layout')

@section('title', 'About | Limu🦋 Portfolio')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-10 mt-10 border border-indigo-100 transition-all duration-300 hover:shadow-2xl">
    <!-- Title -->
    <h2 class="text-4xl font-bold text-indigo-700 text-center mb-8 tracking-wide">
        About Me
    </h2>

    <!-- Personal Info -->
    <div class="space-y-4 text-gray-700 leading-relaxed">
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-user text-indigo-600"></i>
            <p><strong>Name:</strong> Sabikun Nahar Lima</p>
        </div>
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-envelope text-indigo-600"></i>
            <p><strong>Email:</strong> <a href="mailto:sabikunnaharlimaa@gmail.com" class="text-indigo-600 hover:underline">sabikunnaharlimaa@gmail.com</a></p>
        </div>
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-phone text-indigo-600"></i>
            <p><strong>Phone:</strong> 01630075237</p>
        </div>
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-location-dot text-indigo-600"></i>
            <p><strong>Location:</strong> Sector-9, Uttara, Dhaka 1230</p>
        </div>
    </div>

    <!-- Education -->
    <div class="mt-10">
        <h3 class="text-2xl font-semibold text-indigo-600 mb-4 border-l-4 border-indigo-400 pl-3">
            Education
        </h3>
        <ul class="space-y-3 ml-3 text-gray-700">
            <li class="bg-indigo-50 p-3 rounded-lg hover:bg-indigo-100 transition">
                🎓 <strong>B.Sc. in CSE</strong> (Running) – IUBAT-International University of Business Agriculture & Technology (Final Year) <span class="text-indigo-700"></span>
            </li>
            <li class="bg-indigo-50 p-3 rounded-lg hover:bg-indigo-100 transition">
                🏫 <strong>HSC:</strong> Comilla Government Women’s College (2020) <span class="text-indigo-700"></span>
            </li>
            <li class="bg-indigo-50 p-3 rounded-lg hover:bg-indigo-100 transition">
                🏫 <strong>SSC:</strong> Armed Police Battalion School & College (2017) <span class="text-indigo-700"></span>
            </li>
        </ul>
    </div>

    <!-- Profile -->
    <div class="mt-10">
        <h3 class="text-2xl font-semibold text-indigo-600 mb-4 border-l-4 border-indigo-400 pl-3">
            Profile
        </h3>
        <p class="text-gray-700 leading-relaxed bg-gradient-to-r from-indigo-50 to-white p-5 rounded-xl shadow-sm hover:shadow-md transition">
            I’m passionate about building creative and efficient software solutions that make a difference.
            I enjoy collaborating with teams, exploring new technologies, and applying my technical knowledge
            to real-world challenges. I also take part in coding contests, workshops, and projects that help
            me grow as a developer and problem solver.
        </p>
    </div>

    <!-- Decorative Line -->
    <div class="mt-10 text-center">
        <hr class="border-t-2 border-indigo-200 w-1/3 mx-auto mb-3">
        <p class="text-sm text-gray-500 italic">"Code with creativity, grow with passion 🌸"</p>
    </div>
</div>

<!-- FontAwesome CDN (add in layout if not already included) -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
