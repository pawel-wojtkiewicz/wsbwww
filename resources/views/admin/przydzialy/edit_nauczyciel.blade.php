<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edycja Przydziału
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            
            {{-- === PRZYCISK POWROTU === --}}
            <div class="mb-6">
                <a href="{{ route('admin.przydzialy.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Wróć do listy przydziałów
                </a>
            </div>
            {{-- ======================== --}}

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.przydzial.update', $przydzial->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Edycja Klasy --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Klasa:</label>
                        <select name="klasa_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($klasy as $k)
                                <option value="{{ $k->id }}" {{ $k->id == $przydzial->klasa_id ? 'selected' : '' }}>
                                    {{ $k->nazwa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Edycja Przedmiotu --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Przedmiot:</label>
                        <select name="przedmiot_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($przedmioty as $p)
                                <option value="{{ $p->id }}" {{ $p->id == $przydzial->przedmiot_id ? 'selected' : '' }}>
                                    {{ $p->nazwa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Edycja Nauczyciela --}}
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nauczyciel:</label>
                        <select name="nauczyciel_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($nauczyciele as $n)
                                <option value="{{ $n->id }}" {{ $n->id == $przydzial->nauczyciel_id ? 'selected' : '' }}>
                                    {{ $n->imie }} {{ $n->nazwisko }} ({{ $n->login }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.przydzialy.index') }}" class="text-gray-600 hover:underline">Anuluj</a>
                        
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                            Zapisz zmiany
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>