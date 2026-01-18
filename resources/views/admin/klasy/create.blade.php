<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Utwórz nową klasę</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Wyświetlanie błędów --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.klasa.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nazwa klasy (np. 1A)</label>
                        <input type="text" name="nazwa" value="{{ old('nazwa') }}" required 
                            class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wychowawca</label>
                        <select name="wychowawca_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            <option value="">-- Wybierz nauczyciela --</option>
                            @foreach($nauczyciele as $n)
                                <option value="{{ $n->id }}" {{ old('wychowawca_id') == $n->id ? 'selected' : '' }}>
                                    {{ $n->imie }} {{ $n->nazwisko }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.klasy.index') }}" class="text-gray-600 hover:underline">Anuluj</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700">
                            Utwórz klasę
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>