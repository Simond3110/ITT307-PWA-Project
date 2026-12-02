@extends('layout')

@section('content')
    <h1>Edit Staff Member</h1>
    <form method="POST" action="{{ route('admin.staff.update', $staff) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $staff->name) }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>Position</label>
        <input type="text" name="position" value="{{ old('position', $staff->position) }}">
        @error('position') <p class="error">{{ $message }}</p> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $staff->email) }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}">
        @error('phone') <p class="error">{{ $message }}</p> @enderror

        <label>Photo</label>
        @if($staff->photo)
            <p>Current photo: <img src="{{ asset('storage/' . $staff->photo) }}" width="50"></p>
        @endif
        <input type="file" name="photo">
        @error('photo') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Update</button>
    </form>
@endsection