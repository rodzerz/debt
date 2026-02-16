@extends('layouts.app')

@section('content')
    <h2>Reģistrācija</h2>

    @if($errors->any())
        <div class="alert-danger">
            <ul style="margin:0;padding-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <label>Vārds</label>
        <input class="form-control" type="text" name="name" placeholder="Vārds" required value="{{ old('name') }}">

        <label>Epasts</label>
        <input class="form-control" type="email" name="email" placeholder="Epasts" required value="{{ old('email') }}">

        <label>Parole</label>
        <input class="form-control" type="password" name="password" placeholder="Parole" required>

        <label>Apstiprini paroli</label>
        <input class="form-control" type="password" name="password_confirmation" placeholder="Apstiprini paroli" required>

        <button class="btn btn-primary" type="submit">Reģistrēties</button>
    </form>

    <a class="btn btn-outline inline mb-2" href="/login">Jau ir konts? Ielogoties</a>
@endsection
