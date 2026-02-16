<link rel="stylesheet" href="{{ asset('css/custom.css') }}">

<nav class="w-full lg:max-w-4xl max-w-[335px] mx-auto mb-6 flex items-center justify-between text-sm">
    <div class="flex items-center gap-4">
        <a href="{{ url('/') }}" class="brand">Paradu App</a>
    </div>

    <div class="flex items-center gap-3">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-outline">Dashboard</a>
            <a href="{{ route('debts.index') }}" class="btn btn-outline">Mani parādi</a>
            <a href="{{ route('debts.create') }}" class="btn btn-primary">+ Pievienot</a>

            <form method="POST" action="/logout" class="inline">
                @csrf
                <button type="submit" class="btn btn-outline">Izlogoties</button>
            </form>
        @else
            @if(Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-outline">Ielogoties</a>
            @endif

            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline">Reģistrēties</a>
            @endif
        @endauth
    </div>
</nav>

@if(session('success'))
    <div class="flash">
        {{ session('success') }}
    </div>
@endif
