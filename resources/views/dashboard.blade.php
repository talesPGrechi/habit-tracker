<x-layout >
    <main class="py-10">
        
    </main>
    <h1 class="font-bold text-4xl text-center">
        dashboard
    </h1>
    
    <a href="{{ route('habits.create') }}" class="p-2 border-2 bg-white font-bold"> Cadastrar Hábito</a>

    @session('success')
        <div class="flex mt-5">
            <p class="bg-green-100 border-2 border-green-400 text-green-700 p-3 mb-4">
                {{ session('success') }}
            </p>
        </div>
    @endsession

    <div>
        <h2 class="text-xl mt-4">Listagem dos Hábitos</h2>
        <ul class="flex flex-col gap-2">
            @forelse ($habits as $item)
                <li class="pl-4">
                    <div class="flex gap-2 items-center">
                        <p class="font-bold text-xl"> - {{ $item->name }}</p>
                        <p class="font-bold text-xl"> [{{ $item->habitLogs == null ? 0 : $item->habitLogs->count() }}]</p>
                        
                        <a href="{{ route('habits.edit',$item->id) }}" class="bg-white p-1 hover:opacity-50 cursor-pointer">
                            <x-icons.edit/>
                        </a>

                        <form action="{{ route('habits.destroy',$item) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button class="bg-red-500 text-white p-1 hover:opacity-50 cursor-pointer">
                                <x-icons.trash/>
                            </button>
                        </form>
                    </div>
                    
                </li>    
            @empty
            <p> Ainda não tem nenhum hábito cadastrado </p>
            <a href="{{ route('habits.create') }}" class="bg-white p-2 border-2">Cadastre um novo hábito</a>
            @endforelse
            
        </ul>
    </div>
</x-layout>