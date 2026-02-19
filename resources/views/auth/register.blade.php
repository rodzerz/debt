@extends('layouts.app')
    <title>Reģistrēšanas</title>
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

   <form method="POST" action="/register" autocomplete="off">
    @csrf

    <label>Vārds</label>
    <input class="form-control" type="text" name="name" autocomplete="new-name">

    <label>Epasts</label>
    <input class="form-control" type="email" name="email" autocomplete="new-email">

    <label>Parole</label>
    <input class="form-control" type="password" name="password" autocomplete="new-password">

    <label>Apstiprini paroli</label>
    <input class="form-control" type="password" name="password_confirmation" autocomplete="new-password">

    <button class="btn btn-primary" type="submit">Reģistrēties</button>
</form>


    <a class="btn btn-outline inline mb-2" href="/login">Jau ir konts? Ielogoties</a>
@endsection
