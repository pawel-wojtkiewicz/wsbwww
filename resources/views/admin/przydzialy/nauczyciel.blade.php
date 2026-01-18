<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nowy Przydział (Nauczyciel ↔ Przedmiot)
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

                {{-- Wyświetlanie błędów walidacji --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.przydzial.store') }}" method="POST">
                    @csrf
                    
                    {{-- Wybór Klasy --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wybierz Klasę:</label>
                        <select name="klasa_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($klasy as $k)
                                <option value="{{ $k->id }}" {{ old('klasa_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nazwa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Wybór Przedmiotu --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wybierz Przedmiot:</label>
                        <select name="przedmiot_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($przedmioty as $p)
                                <option value="{{ $p->id }}" {{ old('przedmiot_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nazwa }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Wybór Nauczyciela --}}
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wybierz Nauczyciela:</label>
                        <select name="nauczyciel_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                            @foreach($nauczyciele as $n)
                                <option value="{{ $n->id }}" {{ old('nauczyciel_id') == $n->id ? 'selected' : '' }}>
                                    {{ $n->imie }} {{ $n->nazwisko }} ({{ $n->login }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition">
                        Przypisz nauczyciela
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>