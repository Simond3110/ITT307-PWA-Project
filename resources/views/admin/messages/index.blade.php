@extends('layout')

@section('content')
    <h1>Contact Messages</h1>
    <table>
        <tr><th>Date</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th></tr>
        @foreach($messages as $msg)
            <tr>
                <td>{{ $msg->created_at->format('Y-m-d') }}</td>
                <td>{{ $msg->sender_name }}</td>
                <td>{{ $msg->sender_email }}</td>
                <td>{{ $msg->subject }}</td>
                <td>{{ $msg->body }}</td>
            </tr>
        @endforeach
    </table>
@endsection
