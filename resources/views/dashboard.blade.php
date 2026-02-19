@extends('layouts.app')

@section('content')
    <h2>Dashboard</h2>

    <p>Sveiks, {{ auth()->user()->name }} 👋</p>
     <p>Šeit tu vari apskatīt kam tu esi parada😡💸 </p>

     <img src="{{ asset('images/money.png') }}" alt="Money" width="300">

@endsection