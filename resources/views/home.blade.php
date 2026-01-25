<x-layout>
    <main class="py-10">
        <h1>
            Veja seus hábitos ganhando vida!
        </h1>
    @auth
        <p>
            Bem vindo {{ auth()->user()->name }}!
        </p>
    @endauth
    </main>
    
</x-layout>