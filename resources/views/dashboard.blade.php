@extends('layout')

@section('title', 'Dashboard | Limu🦋 Portfolio')

@section('content')
<section class="min-h-screen bg-gray-50 py-10 px-6">
    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-xl p-8">
        <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center">📨 Contact Messages</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($contacts->isEmpty())
            <p class="text-center text-gray-500">No messages yet.</p>
        @else
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">#</th>
                        <th class="py-3 px-4 text-left">Name</th>
                        <th class="py-3 px-4 text-left">Email</th>
                        <th class="py-3 px-4 text-left">Message</th>
                        <th class="py-3 px-4 text-left">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($contacts as $contact)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="py-3 px-4">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-700">{{ $contact->name }}</td>
                            <td class="py-3 px-4 text-indigo-600">{{ $contact->email }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $contact->message }}</td>
                            <td class="py-3 px-4 text-sm text-gray-500">{{ $contact->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</section>
@endsection
