@extends('layout')

@section('content')
    <h1>Edit Course</h1>
    <form method="POST" action="{{ route('admin.courses.update', $course) }}">
        @csrf
        @method('PUT')
        <label>Code</label>
        <input type="text" name="code" value="{{ old('code', $course->code) }}">
        @error('code') <p class="error">{{ $message }}</p> @enderror

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $course->title) }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label>Prerequisites</label>
        <input type="text" name="prerequisites" value="{{ old('prerequisites', $course->prerequisites) }}">
        @error('prerequisites') <p class="error">{{ $message }}</p> @enderror

        <label>Credits</label>
        <input type="number" name="credits" value="{{ old('credits', $course->credits) }}">
        @error('credits') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Update</button>
    </form>
@endsection