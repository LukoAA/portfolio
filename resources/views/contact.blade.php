@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1>Get In Touch</h1>
    <p>Have a question or want to work together? Send me a message.</p>

    <form action="/contact" method="POST">
        @csrf

        <p>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name">
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email">
        </p>

        <p>
            <label for="message">Message</label><br>
            <textarea id="message" name="message" rows="5"></textarea>
        </p>

        <button type="submit">Send Message</button>
    </form>
@endsection