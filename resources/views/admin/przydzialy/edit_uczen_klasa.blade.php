<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edycja przypisania ucznia do klasy
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Informacja o edytowanym rekordzie --}}
                <div class="mb-6 p-4 bg-gray-50 rounded border border-gray-200">
                    <p class="mb-1"><strong class="text-gray-700">Uczeń:</strong> {{ $uczen->imie }} {{ $uczen->nazwisko }} ({{ $uczen->login }})</p>
                    <p><strong class="text-gray-700">Obecna klasa:</strong> <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2 py-0.5 rounded">{{ $klasa->nazwa }}</span></p>
                </div>

                <form action="{{ route('admin.uczen.klasa.update', [$uczen->id, $klasa->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nowa_klasa_id" class="block text-gray-700 text-sm font-bold mb-2">Wybierz nową klasę:</label>
                        <select name="nowa_klasa_id" id="nowa_klasa_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            @foreach($dostepneKlasy as $k)
                                <option value="{{ $k->id }}" {{ $k->id == $klasa->id ? 'selected' : '' }}>
                                    {{ $k->nazwa }}
                                </option>
                            @endforeach
                        </select>
                        @error('nowa_klasa_id') 
                            <div class="text-red-500 text-xs mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('admin.uczen.klasa.index') }}" class="text-gray-600 hover:underline">Anuluj</a>
                        
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                            Zapisz zmianę klasy
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>