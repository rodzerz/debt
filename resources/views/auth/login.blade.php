@extends('layouts.app')

@section('content')
    <h2>Ielogošanās</h2>

    @if($errors->any())
        <div class="alert-danger">
            <ul style="margin:0;padding-left:1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Email</label>
        <input class="form-control" type="email" name="email" placeholder="Epasts" required value="{{ old('email') }}">

        <label>Parole</label>
        <input class="form-control" type="password" name="password" placeholder="Parole" required>

        <button class="btn btn-primary" type="submit">Ielogoties</button>
    </form>

    <a class="btn btn-outline inline mb-2" href="/register">Nav konta? Reģistrēties</a>
@endsection
