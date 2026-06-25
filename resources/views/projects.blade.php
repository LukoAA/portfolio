@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1>My Projects</h1>
    <p>A few things I've built while learning to develop for the web.</p>

    <div class="project">
        <h2>To-Do List App</h2>
        <p>
            A task manager built with Laravel covering full CRUD operations.
            It taught me Eloquent models, migrations, and the resource
            controller pattern.
        </p>
        <p><strong>Built with:</strong> Laravel, Blade, SQLite</p>
    </div>

    <div class="project">
        <h2>Simple Blog</h2>
        <p>
            A blog application with posts and categories. This project
            deepened my understanding of database relationships, form
            validation, and pagination.
        </p>
        <p><strong>Built with:</strong> Laravel, Blade, MySQL</p>
    </div>

    <div class="project">
        <h2>Personal Portfolio</h2>
        <p>
            This very website — built from scratch to practice routing,
            Blade layouts, and a clean Git workflow documented on GitHub.
        </p>
        <p><strong>Built with:</strong> Laravel, Blade</p>
    </div>
@endsection