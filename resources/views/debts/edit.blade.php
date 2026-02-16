@extends('layouts.app')

@section('content')
    <h1>Rediģēt parādu</h1>

    <form action="{{ route('debts.update', $debt) }}" method="post">
        @csrf
        @method('PATCH')

        <label>Vārds</label>
        <input class="form-control" type="text" name="vards" value="{{ old('vards', $debt->vards) }}">

        <label>Summa</label>
        <input class="form-control" type="text" name="summa" value="{{ old('summa', $debt->summa) }}">

        <label>Valūta</label>
        <input class="form-control" type="text" name="valuta" value="{{ old('valuta', $debt->valuta) }}">

        <label>Datums līdz</label>
        <input class="form-control" type="date" name="datums_lidz" value="{{ old('datums_lidz', $debt->datums_lidz?->format('Y-m-d')) }}">

        <label>Apraksts</label>
        <textarea class="form-control" name="apraksts">{{ old('apraksts', $debt->apraksts) }}</textarea>

        <button type="submit" class="btn btn-primary">Saglabāt</button>
    </form>

    <a class="btn btn-outline" href="{{ route('debts.index') }}">Atpakaļ</a>
@endsection