<x-layout>
	<main class="max-w-5xl mx-auto py-10 px-4 min-h-[80vh] w-full">

		<x-navbar />


		<div class="flex flex-col gap-4 items-start">
        
            <x-title>
                {{ \Carbon\Carbon::now()->locale('pt_BR')->translatedFormat('l, d \d\e F') }}
            </x-title>
			
			
            <ul class="flex flex-col gap-2 w-full">
				@forelse ($habits as $key => $item)
					<li class="habit-shadow-lg p-2 bg-[#FFDAAC]">
						<form action="{{ route('habits.toggle', $item) }}" method="POST" id="form-{{ $key }}" class="flex gap-2 items-center">
							@csrf
							<input type="checkbox" name="" id="" class="w-5 h-5" {{ $item->is_completed ? 'checked' : '' }} {{ $item->wasCompletedToday() ? 'checked' : '' }} onchange="document.getElementById('form-{{ $key }}').submit()">
							<p class="font-bold text-lg"> {{ $item->name }}</p>
						</form>
					</li>
				@empty
					<p> Ainda não tem nenhum hábito cadastrado </p>
					<a href="{{ route('habits.create') }}" class="bg-white p-2 border-2">Cadastre um novo hábito</a>
				@endforelse

			</ul>

            <a href="{{ route('habits.create') }}" class="p-2 habit-shadow-lg bg-habit-orange">+ Adicionar</a>
		</div>
	</main>
</x-layout>
