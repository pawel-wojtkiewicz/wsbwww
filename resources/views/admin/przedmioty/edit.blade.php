<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edycja Przedmiotu
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.przedmiot.update', $przedmiot->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nazwa Przedmiotu --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nazwa przedmiotu:</label>
                        <input type="text" name="nazwa" 
                               value="{{ old('nazwa', $przedmiot->nazwa) }}" 
                               class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        @error('nazwa') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Opis Przedmiotu --}}
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Opis (opcjonalnie):</label>
                        <textarea name="opis" rows="4"
                                  class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('opis', $przedmiot->opis) }}</textarea>
                        @error('opis') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Przyciski --}}
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.przedmioty.index') }}" class="text-gray-600 hover:underline">Anuluj</a>
                        
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                            Zapisz zmiany
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>