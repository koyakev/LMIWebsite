@extends('user.layout')

@section('title')
Careers
@endsection

@section('content')

@foreach($careers as $career)

<h2>{{ $career->position }}</h2>
<h4>Description:</h4>
<p>{{ $career->description }}</p>
<h4>Qualifications:</h4>
<pre>{{ $career->qualifications }}</pre>

@endforeach

<form method="POST" action="{{ route('submit_application') }}" enctype="multipart/form-data">
    @csrf
    <input type="text" name="firstname" placeholder="First Name" />
    <input type="text" name="lastname" placeholder="Last Name" />
    <input type="email" name="email" placeholder="Email" />
    <input type="text" name="contact" placeholder="Contact" />
    <select name="position">
        @foreach($careers as $career)
            <option value={{ $career->id }}>{{ $career->position }}</option>
        @endforeach
    </select>
    <input type="file" name="resume" />
    <textarea name="introduction"></textarea>
    <button>Submit</button>
</form>

@endsection