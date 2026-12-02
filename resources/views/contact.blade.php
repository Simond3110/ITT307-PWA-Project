@extends('layout')

@section('content')
    <h1>Contact the HOD</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/contact">
        @csrf
        <label>Name</label>
        <input type="text" name="sender_name" value="{{ old('sender_name') }}">
        @error('sender_name') <p class="error">{{ $message }}</p> @enderror

        <label>Email</label>
        <input type="email" name="sender_email" value="{{ old('sender_email') }}">
        @error('sender_email') <p class="error">{{ $message }}</p> @enderror

        <label>Subject</label>
        <input type="text" name="subject" value="{{ old('subject') }}">
        @error('subject') <p class="error">{{ $message }}</p> @enderror

        <label>Message</label>
        <textarea name="body" rows="5">{{ old('body') }}</textarea>
        @error('body') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Send Message</button>
    </form>
@endsection