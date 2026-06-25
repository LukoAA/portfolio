@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="py-16 text-center">
        <h1 class="text-5xl font-bold tracking-tight text-gray-900">
            Hi, I'm Alpha Luko Akwe
        </h1>
        <p class="mt-4 text-xl text-gray-600">
            A computer science student and aspiring web developer.
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="/projects" class="rounded-lg bg-gray-900 px-6 py-3 text-white font-medium hover:bg-gray-700">
                View My Work
            </a>
            <a href="/contact" class="rounded-lg border border-gray-300 px-6 py-3 text-gray-900 font-medium hover:bg-gray-100">
                Get In Touch
            </a>
        </div>
    </div>
@endsection