@extends('layouts.admin')

@section('content')
    <h1>Visitor Details</h1>
    <p>IP: {{ $visitor->ip_address }}</p>
    <p>User Agent: {{ $visitor->user_agent }}</p>
    <p>Visited At: {{ $visitor->visited_at }}</p>
@endsection
