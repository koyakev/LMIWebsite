@extends('user.layout')

@section('title')
Contact Us
@endsection

@section('content')

<div>
    <form method="POST" action="{{ route('send_message') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" required />
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="tel" name="phone" placeholder="Phone" required />
        <textarea name="message" placeholder="Message" required></textarea>
        <button>Submit</button>
    </form>
</div>

@endsection