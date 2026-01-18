<x-layout c>
    <main class="py-10">
        
    </main>
    <h1 class="text-3xl font-bold underline">
        LOGIN
    </h1>

    <section class="mt-4">
        <form action="/login" method="POST">
            @csrf
            
            <div class="">
                @error('email')
                <p class="text-red-500 text-xl mt-1">{{ $message }}</p>
                @enderror
            
            </div>
            <input type="email" name="email" id="" placeholder="your@email.com" class="bg-white p-2 border-2">
            <input type="password" name="password" id="" placeholder="******" class="bg-white p-2 border-2">
            <button type="submit" class="bg-white p-2 border-2">Entrar</button>
        </form>
        
    </section>
</x-layout>