<x-layout c>
    <main class="py-10">
        
    </main>
    <h1 class="text-3xl font-bold underline">
        Hello
    </h1>
    @auth
        <p>
            Bem vindo {{ auth()->user()->name }}!
        </p>
    @endauth
</x-layout>