@extends('admin.layout')

@section('title')
Edit Career Page
@endsection

@section('content')

<div>
    <form method="POST" action="{{ route('update_position', $position->id) }}">
        @csrf
        @METHOD('PUT')
        <input type="text" value="{{ $position->position }}" name="position" />
        <select name="category">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $position->category == $category->id ? "selected" : "" }}>{{ $category->category }}</option>
            @endforeach
        </select>
        <textarea name="description">{{ $position->description }}</textarea>
        <textarea name="qualifications">{{ $position->qualifications }}</textarea>
        <button>Edit</button>
    </form>
    <form method="POST" action="{{ route('delete_position', $position->id) }}">
        @csrf
        @METHOD('DELETE')
        <button>Delete</button>
    </form>
</div>

@foreach($applications as $application)

<h3>{{ $application }}</h3>

@endforeach

@endsection