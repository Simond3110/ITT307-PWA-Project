@extends('layout')

@section('content')
    <h1>Manage Staff</h1>
    <a href="{{ route('admin.staff.create') }}" class="btn">Add New Staff</a>
    <table>
        <tr><th>Name</th><th>Position</th><th>Email</th><th>Actions</th></tr>
        @foreach($staff as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->position }}</td>
                <td>{{ $member->email }}</td>
                <td>
                    <a href="{{ route('admin.staff.edit', $member) }}" class="btn">Edit</a>
                    <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" onclick="return confirm('Delete this staff member?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection