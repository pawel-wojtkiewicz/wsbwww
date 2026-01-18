<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edycja Oceny i Historia Zmian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 1. Komunikat sukcesu --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                    <strong class="font-bold">Sukces!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- === SEKCJA NAGŁÓWKA Z PRZYCISKIEM POWROTU (NAPRAWIONA) === --}}
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-lg font-bold text-gray-900">Edycja aktualnej oceny</h3>
                    
                    {{-- Logika: Jeśli znamy klasę, wracamy do listy ocen. Jeśli nie - do dashboardu --}}
                    @if($ocena->uczen->klasa)
                        <a href="{{ route('ocena.create', ['klasa_id' => $ocena->uczen->klasa->id, 'przedmiot_id' => $ocena->przedmiot_id]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            &larr; Wróć do listy ocen
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            &larr; Wróć do Panelu
                        </a>
                    @endif
                </div>
                {{-- ========================================================== --}}

                {{-- 2. Formularz edycji --}}
                <form method="POST" action="{{ route('ocena.update', $ocena->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Informacja o uczniu, przedmiocie i klasie (tylko do odczytu) --}}
                    <div class="mb-6 bg-gray-50 p-4 rounded border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="block font-medium text-xs text-gray-500 uppercase tracking-wide">Uczeń</span>
                            <span class="text-lg font-semibold text-gray-800">
                                {{ $ocena->uczen->imie }} {{ $ocena->uczen->nazwisko }}
                            </span>
                        </div>
                        <div>
                            <span class="block font-medium text-xs text-gray-500 uppercase tracking-wide">Przedmiot</span>
                            <span class="text-lg font-semibold text-gray-800">
                                {{ $ocena->przedmiot->nazwa }}
                            </span>
                        </div>
                        <div>
                            <span class="block font-medium text-xs text-gray-500 uppercase tracking-wide">Klasa</span>
                            <span class="text-lg font-semibold text-gray-800">
                                {{-- Bezpieczne pobranie klasy --}}
                                {{ $ocena->uczen->klasa->nazwa ?? 'Brak przypisanej klasy' }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        {{-- Pole: Wartość --}}
                        <div>
                            <label for="wartosc" class="block font-medium text-sm text-gray-700 mb-1">Wartość oceny</label>
                            <select name="wartosc" id="wartosc" 
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm @error('wartosc') border-red-500 @enderror">
                                @foreach([1, 2, 3, 4, 5, 6] as $ocenaWartosc)
                                    <option value="{{ $ocenaWartosc }}" {{ old('wartosc', $ocena->wartosc) == $ocenaWartosc ? 'selected' : '' }}>
                                        {{ $ocenaWartosc }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('wartosc')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pole: Opis --}}
                        <div>
                            <label for="opis" class="block font-medium text-sm text-gray-700 mb-1">Opis (opcjonalnie)</label>
                            <input type="text" 
                                   name="opis" 
                                   id="opis"
                                   value="{{ old('opis', $ocena->opis) }}" 
                                   class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @error('opis')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition ease-in-out duration-150">
                            Zapisz zmiany
                        </button>
                    </div>
                </form>

                <hr class="my-8 border-gray-200">

                {{-- 3. Sekcja Historii Zmian --}}
                <h3 class="text-lg font-bold mb-4 text-gray-800">Historia zmian tej oceny</h3>
                
                @if($ocena->historia->isEmpty())
                    <div class="text-center py-6 bg-gray-50 rounded border border-gray-100 text-gray-500 italic">
                        Ta ocena nie była jeszcze edytowana.
                    </div>
                @else
                    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-200">
                        <table class="min-w-full bg-white text-sm">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs leading-normal">
                                <tr>
                                    <th class="py-3 px-4 text-left">Poprzednia ocena</th>
                                    <th class="py-3 px-4 text-left">Poprzedni opis</th>
                                    <th class="py-3 px-4 text-left">Zmienił</th>
                                    <th class="py-3 px-4 text-left">Data zmiany</th>
                                    <th class="py-3 px-4 text-center">Akcja</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 font-light">
                                @foreach($ocena->historia->sortByDesc('data_zmiany') as $wpis)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 font-bold text-gray-800">
                                            {{ $wpis->poprzednia_wartosc }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ $wpis->poprzedni_opis ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ $wpis->nauczyciel ? $wpis->nauczyciel->imie . ' ' . $wpis->nauczyciel->nazwisko : 'Nieznany' }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ \Carbon\Carbon::parse($wpis->data_zmiany)->format('d.m.Y H:i') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <form method="POST" action="{{ route('ocena.revert', $wpis->id) }}" 
                                                  onsubmit="return confirm('UWAGA: Czy na pewno chcesz przywrócić tę wersję?\n\nObecna wartość zostanie zarchiwizowana, a przywrócona zostanie ocena: {{ $wpis->poprzednia_wartosc }}.');">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs uppercase hover:underline">
                                                    Przywróć
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>