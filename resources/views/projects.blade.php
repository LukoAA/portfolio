@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1 class="text-3xl font-bold text-gray-900">My Projects</h1>
    <p class="mt-2 text-gray-600">A few things I've built while learning to develop for the web.</p>

    <div class="mt-8 grid gap-6">
        @foreach ($projects as $project)
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                <h2 class="text-xl font-semibold text-gray-900">{{ $project['title'] }}</h2>
                <p class="mt-2 text-gray-600">{{ $project['description'] }}</p>
                <p class="mt-4 text-sm font-medium text-gray-500">
                    Built with: {{ $project['tech'] }}
                </p>
            </div>
        @endforeach
    </div>
@endsection