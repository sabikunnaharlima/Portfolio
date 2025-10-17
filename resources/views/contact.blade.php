@extends('layout')

@section('title', 'Contact | Limu🦋 Portfolio')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 px-4">
    <div class="w-full max-w-2xl bg-white shadow-xl rounded-2xl p-10 border border-indigo-100 animate-fadeIn">
        <h2 class="text-4xl font-bold text-center text-indigo-700 mb-2">Get in Touch 💌</h2>
        <p class="text-center text-gray-600 mb-8">I’d love to hear from you! Whether you have a project in mind or just want to say hello.</p>

        @if(session('success'))
        <div class="bg-green-100 text-green-800 border border-green-300 p-4 rounded-md mb-6 text-center">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('contact.post') }}" method="POST" class="space-y-6">
            @csrf
            <div class="relative">
                <input type="text" name="name" id="name" required
                    class="peer w-full border border-gray-300 rounded-lg px-3 pt-5 pb-2 placeholder-transparent focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200"
                    placeholder="Your Name">
                <label for="name"
                    class="absolute left-3 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm peer-focus:text-indigo-600">
                    Name
                </label>
            </div>

            <div class="relative">
                <input type="email" name="email" id="email" required
                    class="peer w-full border border-gray-300 rounded-lg px-3 pt-5 pb-2 placeholder-transparent focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200"
                    placeholder="Your Email">
                <label for="email"
                    class="absolute left-3 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm peer-focus:text-indigo-600">
                    Email
                </label>
            </div>

            <div class="relative">
                <textarea name="message" id="message" rows="5" required
                    class="peer w-full border border-gray-300 rounded-lg px-3 pt-5 pb-2 placeholder-transparent focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200"
                    placeholder="Your Message"></textarea>
                <label for="message"
                    class="absolute left-3 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm peer-focus:text-indigo-600">
                    Message
                </label>
            </div>

            <div class="text-center">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-full shadow-md transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                    Send Message ✨
                </button>
            </div>
        </form>
    </div>
</section>

{{-- Simple fade-in animation --}}
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 0.8s ease-in-out;
}
</style>
@endsection
