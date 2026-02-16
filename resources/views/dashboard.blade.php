@extends('layouts.app')

@section('content')
    <h2>Dashboard</h2>

    <p>Sveiks, {{ auth()->user()->name }} 👋</p>
@endsection