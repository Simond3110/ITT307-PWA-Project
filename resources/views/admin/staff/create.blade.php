@extends('layout')

@section('content')
    <h1>Add Staff Member</h1>
    <form method="POST" action="{{ route('admin.staff.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>Position</label>
        <input type="text" name="position" value="{{ old('position') }}">
        @error('position') <p class="error">{{ $message }}</p> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
        @error('phone') <p class="error">{{ $message }}</p> @enderror

        <label>Photo</label>
        <input type="file" name="photo">
        @error('photo') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Save</button>
    </form>
@endsection