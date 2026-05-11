@extends('admin.layout')

@section('title')
Add Position
@endsection

@section('content')

<div>
    <form method="POST" action="{{ route('store_position') }}">
        @csrf
        <input type="text" name="position" placeholder="Position Title" />
        <select name="category">
            @foreach($categories as $category)
                <option value={{ $category->id }}>{{ $category->category }}</option>
            @endforeach
        </select>
        <textarea name="description" placeholder="Description"></textarea>
        <textarea name="qualifications" placeholder="Qualifications"></textarea>
        <button>Add Position</button>
    </form>
</div>

@endsection