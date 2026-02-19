<link rel="stylesheet" href="{{ asset('css/custom.css') }}">

<nav class="w-full lg:max-w-4xl max-w-[335px] mx-auto mb-6 flex items-center justify-between text-sm">

  <div class="font-bold text-lg" style="font-size: 1.8rem; font-weight: 800;">
    <span style="color: red;">Paradu-</span><span style="color: blue;">app</span>
</div>


    <div class="flex items-center gap-3">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-outline">Dashboard</a>
            <a href="{{ route('debts.index') }}" class="btn btn-outline">Mani parādi</a>
            <a href="{{ route('debts.create') }}" class="btn btn-primary">+ Pievienot</a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
    @csrf
    <button type="submit" class="btn btn-outline">Izlogoties</button>
</form>


    @else
    @if (!request()->is('login') && !request()->is('register'))
        <a href="{{ route('login') }}" class="btn btn-outline">Ielogoties</a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn btn-outline">Reģistrēties</a>
        @endif
    @endif
@endauth

    </div>

</nav>


@if(session('success'))
    <div class="flash">
        {{ session('success') }}
    </div>
@endif
