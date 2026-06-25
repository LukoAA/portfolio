@extends('layouts.app')

@section('title', 'Contact')

@section('content')
@if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h1>Get In Touch</h1>
    <p>Have a question or want to work together? Send me a message.</p>

    <form action="/contact" method="POST">
        @csrf

        <p>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </p>

        <p>
            <label for="message">Message</label><br>
            <textarea id="message" name="message" rows="5">{{ old('message') }}</textarea>
        </p>
        <button type="submit">Send Message</button>
    </form>
@endsection