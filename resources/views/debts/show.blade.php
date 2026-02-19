@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-8">

    <h1 class="text-2xl font-bold mb-4">
        Parāds — {{ $debt->vards }}
    </h1>

    <p><strong>Summa:</strong> {{ $debt->summa }} {{ $debt->valuta }}</p>
    <p><strong>Datums līdz:</strong> {{ $debt->datums_lidz ?? '-' }}</p>
    <p><strong>Apraksts:</strong> {{ $debt->apraksts ?? '-' }}</p>

    
    <div class="mt-6 flex items-center gap-3">

        <a href="{{ route('debts.edit', $debt) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Rediģēt
        </a>

        <form action="{{ route('debts.destroy', $debt) }}"
              method="POST"
              class="m-0">
            @csrf
            @method('DELETE')
            <button type="submit"
                onclick="return confirm('Vai tiešām dzēst?')"
                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                Dzēst
            </button>
        </form>

        <a href="{{ route('debts.index') }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Atpakaļ
        </a>

    </div>

 
    @if($debt->due_status)
        <div class="mt-6">
            <span class="px-4 py-2 rounded font-semibold
                @if($debt->due_color === 'blue') bg-blue-100 text-blue-700
                @elseif($debt->due_color === 'yellow') bg-yellow-100 text-yellow-700
                @elseif($debt->due_color === 'red') bg-red-100 text-red-700
                @endif">
                ⚠ {{ $debt->due_status }}
            </span>
        </div>
    @endif

</div>

@endsection




<style>
    .money-emoji {
        position: fixed;
        top: -50px;
        font-size: 24px;
        animation: fall linear forwards;
        z-index: 0;
        pointer-events: none;
    }

    @keyframes fall {
        to {
            transform: translateY(110vh);
            opacity: 0.8;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        function createMoney() {
            const money = document.createElement("div");
            money.classList.add("money-emoji");
            money.innerHTML = "💸";

            money.style.left = Math.random() * window.innerWidth + "px";
            money.style.animationDuration = (Math.random() * 3 + 2) + "s";
            money.style.fontSize = (Math.random() * 20 + 20) + "px";

            document.body.appendChild(money);

            setTimeout(() => {
                money.remove();
            }, 5000);
        }

        setInterval(createMoney, 400);
    });
</script>
