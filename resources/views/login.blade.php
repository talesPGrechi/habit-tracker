<x-layout c>
    <main class="py-10">
        
    </main>
    <h1 class="text-3xl font-bold underline">
        LOGIN
    </h1>

    <section class="bg-white max-w-[600px] mx-auto p-10 border-2 mt-4">

        <h1 class="font-bold text-3xl mb-4">Faça Login</h1>

        <p>Insira seus dados para acessar</p>


        <form action="{{ route('auth.login') }}" method="POST" class="flex flex-col gap-4 mt-4">
            @csrf
            
            <div class="flex flex-col gap-2 mb-4">
                <label for="email">Email </label>
                <input  type="email" name="email" id="" value="{{ old('email','') }}" 
                        placeholder="your@email.com" 
                        class="bg-white p-2 border-2 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
                
                <label for="password">Senha </label>
                <input  type="password" name="password" id="" 
                        placeholder="******" 
                        class="bg-white p-2 border-2 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            
            <button type="submit" class="bg-white p-2 border-2">Entrar</button>
        </form>
        
    </section>
</x-layout>