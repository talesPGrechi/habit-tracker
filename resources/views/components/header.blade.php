<header class="bg-white border-b-2 flex items-center justify-between p-4">
    <a href="{{ route('habits.index') }}" class="habit-btn habit-shadow-lg px-2 py-2 bg-habit-orange">
        Habit Tracker
    </a>

    <div class="">
        @auth
            <form class="inline" action="{{ route('auth.logout') }}" method="post">
                @csrf
                <button type="submit" class="habit-shadow-lg habit-btn p-2 border-2"> Sair </button>
            </form>
        @endauth

        @guest
            <div class=" flex gap-2">
                <a href="{{ route('site.register')}}" class="p-2 habit-shadow-lg bg-white">Cadastrar</a>
                <a href="{{ route('site.login')}}" class="p-2 habit-shadow-lg bg-habit-orange">Logar</a>
            </div>
        @endguest
    
    </div>

    
</header>