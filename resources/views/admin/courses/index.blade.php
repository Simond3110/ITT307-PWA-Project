@extends('layout')

@section('content')
    <h1>Manage Courses</h1>
    <a href="{{ route('admin.courses.create') }}" class="btn">Add New Course</a>
    <table>
        <tr><th>Code</th><th>Title</th><th>Credits</th><th>Actions</th></tr>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->code }}</td>
                <td>{{ $course->title }}</td>
                <td>{{ $course->credits }}</td>
                <td>
                    <a href="{{ route('admin.courses.edit', $course) }}" class="btn">Edit</a>
                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection