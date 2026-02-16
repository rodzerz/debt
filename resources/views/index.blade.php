@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6">Mani parādi</h2>

    <a href="{{ route('debts.create') }}"
       class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Pievienot parādu
    </a>

    @if($debts->isEmpty())
        <p>Tev vēl nav neviena parāda.</p>
    @else

    <table class="w-full bg-white shadow rounded border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 text-left">Kam</th>
                <th class="p-2 text-left">Summa</th>
                <th class="p-2 text-left">Valūta</th>
                <th class="p-2 text-left">Datums</th>
                <th class="p-2 text-left">Brīdinājums</th>
                <th class="p-2 text-left">Darbības</th>
            </tr>
        </thead>
        <tbody>
            @foreach($debts as $debt)
                <tr class="border-t">
                    <td class="p-2">{{ $debt->vards }}</td>
                    <td class="p-2">{{ $debt->summa }}</td>
                    <td class="p-2">{{ $debt->valuta }}</td>
                    <td class="p-2">{{ $debt->datums_lidz ?? '-' }}</td>
                    <td class="p-2">
                        @if($debt->is_due_soon)
                            <span class="due-alert">⚠ Termiņš tuvojas!</span>
                        @endif
                    </td>
                    <td class="p-2 space-x-2">
                        <a href="{{ route('debts.show', $debt) }}" class="text-blue-600 hover:underline">Skatīt</a>
                        <a href="{{ route('debts.edit', $debt) }}" class="text-green-600 hover:underline">Rediģēt</a>
                        <form action="{{ route('debts.destroy', $debt) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Vai tiešām dzēst?')"
                                    class="text-red-600 hover:underline">
                                Dzēst
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @endif
</div>

@endsection
