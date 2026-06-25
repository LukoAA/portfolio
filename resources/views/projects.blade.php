@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1>My Projects</h1>
    <p>A few things I've built while learning to develop for the web.</p>

    @foreach ($projects as $project)
        <div class="project">
            <h2>{{ $project['title'] }}</h2>
            <p>{{ $project['description'] }}</p>
            <p><strong>Built with:</strong> {{ $project['tech'] }}</p>
        </div>
    @endforeach
@endsection