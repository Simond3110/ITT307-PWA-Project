@extends('layout')

@section('content')
    <h1>Staff Directory</h1>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        @foreach($staff as $member)
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center;">
                @if($member->photo)
                    <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                @else
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: #ccc; margin: 0 auto; display: flex; align-items: center; justify-content: center;">?</div>
                @endif
                <h3>{{ $member->name }}</h3>
                <p>{{ $member->position }}</p>
                <a href="tel:{{ $member->phone }}">Call</a> |
                <a href="mailto:{{ $member->email }}">Email</a>
            </div>
        @endforeach
    </div>
@endsection