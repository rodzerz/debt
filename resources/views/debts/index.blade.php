@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6">Mani parādi</h2>

    @if($debts->isEmpty())
        <p>Tev vēl nav parādu.</p>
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
                    <td class="p-2">{{ number_format($debt->summa, 2) }}</td>
                    <td class="p-2">{{ $debt->valuta }}</td>
                    <td class="p-2">
                        {{ $debt->datums_lidz ? $debt->datums_lidz->format('d.m.Y') : '-' }}
                    </td>

                  
                    <td class="p-2">
                        @if($debt->due_status)

                            <span class="px-3 py-1 rounded text-sm font-semibold
                                @if($debt->due_color === 'blue')
                                    bg-blue-100 text-blue-700
                                @elseif($debt->due_color === 'yellow')
                                    bg-yellow-100 text-yellow-700
                                @elseif($debt->due_color === 'red')
                                    bg-red-100 text-red-700
                                @endif
                            ">
                                ⚠ {{ $debt->due_status }}
                            </span>

                        @endif
                    </td>

                    <td class="p-2 space-x-2">
                        <a href="{{ route('debts.show', $debt) }}"
                           class="text-blue-600 hover:underline">
                            Skatīt
                        </a>

                        <a href="{{ route('debts.edit', $debt) }}"
                           class="text-green-600 hover:underline">
                            Rediģēt
                        </a>

                        <form action="{{ route('debts.destroy', $debt) }}"
                              method="POST"
                              class="inline">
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
