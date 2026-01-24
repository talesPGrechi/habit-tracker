<x-layout>
	<main class="py-10 min-h-[calc(100vh-160px)] px-4">

        <x-navbar/>

		
        

		@session('success')
			<div class="flex mt-5">
				<p class="bg-green-100 border-2 border-green-400 text-green-700 p-3 mb-4">
					{{ session('success') }}
				</p>
			</div>
		@endsession

		<div>
			<h2 class="text-lg mt-8 mb-2">{{ date('d/m/Y') }}</h2>
			<ul class="flex flex-col gap-2">
				@forelse ($habits as $key => $item)
                
					<li class="habit-shadow-lg p-2 bg-[#FFDAAC]">
						<form action="{{ route('habits.toggle',$item) }}" method="POST" id="form-{{ $key }}" class="flex gap-2 items-center">
                            @csrf
                            <input  type="checkbox" 
                                    name="" 
                                    id="" 
                                    class="w-5 h-5" {{ $item->is_completed ? 'checked' : '' }} 
                                    {{ $item->wasCompletedToday() ? 'checked' : '' }}
                                    onchange="document.getElementById('form-{{ $key }}').submit()">
							<p class="font-bold text-lg"> {{ $item->name }}</p>
						</form>
					</li>
				@empty
					<p> Ainda não tem nenhum hábito cadastrado </p>
					<a href="{{ route('habits.create') }}" class="bg-white p-2 border-2">Cadastre um novo hábito</a>
				@endforelse

			</ul>
		</div>
	</main>
</x-layout>