@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1 class="text-3xl font-bold text-gray-900">Get In Touch</h1>
    <p class="mt-2 text-gray-600">Have a question or want to work together? Send me a message.</p>

    @if (session('success'))
        <div class="mt-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/contact" method="POST" class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-gray-900 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-gray-900 focus:outline-none">
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea id="message" name="message" rows="5"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-gray-900 focus:outline-none">{{ old('message') }}</textarea>
        </div>

        <button type="submit"
            class="rounded-lg bg-gray-900 px-6 py-3 text-white font-medium hover:bg-gray-700">
            Send Message
        </button>
    </form>
@endsection