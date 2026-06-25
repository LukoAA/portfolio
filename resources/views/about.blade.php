@extends('layouts.app')

@section('title', 'About')

@section('content')
    <h1 class="text-3xl font-bold text-gray-900">About Me</h1>

    <p class="mt-4 text-gray-600 leading-relaxed">
        I'm a computer science student with a growing passion for web
        development. I enjoy turning ideas into working software and I'm
        currently focused on building real, industry-ready applications
        with the Laravel framework.
    </p>

    <p class="mt-4 text-gray-600 leading-relaxed">
        My journey started with the fundamentals of programming, and I'm
        now deepening my skills in backend development, databases, and
        clean, maintainable code.
    </p>

    <h2 class="mt-8 text-2xl font-semibold text-gray-900">Skills</h2>
    <ul class="mt-4 list-disc list-inside space-y-1 text-gray-600">
        <li>PHP &amp; the Laravel framework</li>
        <li>HTML, CSS, and the basics of responsive design</li>
        <li>Git &amp; GitHub for version control</li>
        <li>Working with databases and SQL</li>
    </ul>
@endsection