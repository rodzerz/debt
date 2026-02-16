@extends('layouts.app')

@section('content')

    @if(!empty($debt->is_due_soon) && $debt->is_due_soon)
        <div class="alert-danger">⚠ Termiņš tuvojas — rīkojies!</div>
    @endif

    <h1>Parāds — {{ $debt->vards }}</h1>

    <p><strong>Summa:</strong> {{ $debt->summa }} {{ $debt->valuta }}</p>
    <p><strong>Datums līdz:</strong> {{ $debt->datums_lidz ?? '-' }}</p>
    <p><strong>Apraksts:</strong> {{ $debt->apraksts ?? '-' }}</p>

    <div class="mt-4">
        <a class="btn btn-outline" href="{{ route('debts.edit', $debt) }}">Rediģēt</a>

        <form action="{{ route('debts.destroy', $debt) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Vai tiešām dzēst?')">Dzēst</button>
        </form>

        <a class="btn btn-outline" href="{{ route('debts.index') }}">Atpakaļ</a>
    </div>

@endsection