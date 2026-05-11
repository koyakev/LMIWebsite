@extends('admin.layout')

@section('title')
Admin Messages
@endsection

@section('content')

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th>
    </tr>
    @foreach($messages as $message)
    <tr>
        <td>
            {{ $message->name }}
        </td>
        <td>
            {{ $message->email }}
        </td>
        <td>
            {{ $message->message }}
        </td>
    </tr>


    @endforeach
</table>
@endsection