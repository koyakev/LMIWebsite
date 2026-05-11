@extends('admin.layout')

@section('title')
Careers
@endsection

@section('content')

<div>
    <a href="{{ route('add_position') }}">Add Position</a>
</div>

<table>
    <tr>
        <th>Position</th>
        <th>Category</th>
        <th>Status</th>
        <th>Date Created</th>
    </tr>

    @foreach($careers as $career)

        <tr>
            <td><a href="{{ route('edit_position', $career->id) }}">{{ $career->position }}</a></td>
            <td>{{ $career->category_name }}</td>
            <td>{{ $career->status ? "Active" : "Inactive" }}</td>
            <td>{{ $career->created_at }}</td>
        </tr>

    @endforeach
</table>
@endsection