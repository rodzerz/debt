@extends('layouts.app')

@section('content')
    <h1>Parāds</h1>

    <form method="POST" action="{{ route('debts.store') }}" onsubmit="disableButton(this)">
        @csrf
        <label>Vārds</label>
        <input class="form-control" type="text" name="vards" value="{{ old('vards') }}" required>

        <label>Summa</label>
        <input class="form-control" type="text" name="summa" value="{{ old('summa') }}" required>

        <label>Valūta</label>
        <input class="form-control" type="text" name="valuta" value="{{ old('valuta', 'EUR') }}" required>

        <label>Datums līdz</label>
        <input class="form-control" type="date" name="datums_lidz" value="{{ old('datums_lidz') }}" required>

        <label>Apraksts</label>
        <textarea class="form-control" name="apraksts">{{ old('apraksts') }}</textarea>
        <button type="submit" id="submitBtn">Pievienot</button>

    </form>

    <a class="btn btn-outline" href="{{ route('debts.index') }}">Atpakaļ</a>
@endsection
