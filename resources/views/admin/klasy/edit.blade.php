<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edycja Klasy: {{ $klasa->nazwa }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('admin.klasa.update', $klasa->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nazwa Klasy</label>
                        <input type="text" name="nazwa" value="{{ old('nazwa', $klasa->nazwa) }}" required
                            class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        @error('nazwa') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wychowawca</label>
                        <select name="wychowawca_id" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                            <option value="">-- Brak --</option>
                            @foreach($nauczyciele as $n)
                                <option value="{{ $n->id }}" {{ old('wychowawca_id', $klasa->wychowawca_id) == $n->id ? 'selected' : '' }}>
                                    {{ $n->imie }} {{ $n->nazwisko }}
                                </option>
                            @endforeach
                        </select>
                        @error('wychowawca_id') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.klasy.index') }}" class="text-gray-600 hover:underline">Anuluj</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700">
                            Zapisz zmiany
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>