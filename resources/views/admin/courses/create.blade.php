@extends('layout')

@section('content')
    <h1>Add Course</h1>
    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf
        <label>Code</label>
        <input type="text" name="code" value="{{ old('code') }}">
        @error('code') <p class="error">{{ $message }}</p> @enderror

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label>Prerequisites</label>
        <input type="text" name="prerequisites" value="{{ old('prerequisites') }}">
        @error('prerequisites') <p class="error">{{ $message }}</p> @enderror

        <label>Credits</label>
        <input type="number" name="credits" value="{{ old('credits') }}">
        @error('credits') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Save</button>
    </form>
@endsection