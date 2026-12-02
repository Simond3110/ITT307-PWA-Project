@extends('layout')

@section('content')
    <h1>Courses</h1>
    <table>
        <tr><th>Code</th><th>Title</th><th>Credits</th><th>Details</th></tr>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->code }}</td>
                <td>{{ $course->title }}</td>
                <td>{{ $course->credits }}</td>
                <td><a href="/courses/{{ $course->id }}">View</a></td>
            </tr>
        @endforeach
    </table>
@endsection