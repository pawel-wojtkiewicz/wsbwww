<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dziennik: {{ $przedmiot->nazwa }} - Klasa {{ $klasa->nazwa }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- PRZYCISK POWROTU --}}
            <div class="mb-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                    &larr; Wróć do Panelu
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- LEWA KOLUMNA: Formularz wystawiania nowej oceny --}}
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 sticky top-6">
                        <h3 class="text-lg font-bold mb-4 text-gray-900 border-b pb-2">Dodaj nową ocenę</h3>

                        @if ($errors->any())
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('ocena.store') }}">
                            @csrf
                            <input type="hidden" name="przedmiot_id" value="{{ $przedmiot->id }}">

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Uczeń</label>
                                <select name="uczen_id" class="border-gray-300 rounded-md shadow-sm w-full focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach($uczniowie as $uczen)
                                        <option value="{{ $uczen->id }}">{{ $uczen->imie }} {{ $uczen->nazwisko }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Ocena</label>
                                <select name="wartosc" class="border-gray-300 rounded-md shadow-sm w-full focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="1">1 (Niedostateczny)</option>
                                    <option value="2">2 (Dopuszczający)</option>
                                    <option value="3">3 (Dostateczny)</option>
                                    <option value="4">4 (Dobry)</option>
                                    <option value="5">5 (Bardzo dobry)</option>
                                    <option value="6">6 (Celujący)</option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Opis</label>
                                <input type="text" name="opis" class="border-gray-300 rounded-md shadow-sm w-full focus:border-indigo-500 focus:ring-indigo-500" placeholder="np. Kartkówka">
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700 transition">
                                Wystaw ocenę
                            </button>
                        </form>
                    </div>
                </div>

                {{-- PRAWA KOLUMNA: Lista uczniów i ich oceny (TUTAJ JEST KLUCZ DO EDYCJI) --}}
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4 text-gray-900 border-b pb-2">Dziennik Ocen</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full border-collapse">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-2 px-4 border-b text-left text-sm font-medium text-gray-500">Uczeń</th>
                                        <th class="py-2 px-4 border-b text-left text-sm font-medium text-gray-500">Oceny (kliknij, aby edytować)</th>
                                        <th class="py-2 px-4 border-b text-center text-sm font-medium text-gray-500">Średnia</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($uczniowie as $uczen)
                                        <tr class="hover:bg-gray-50 border-b last:border-0">
                                            <td class="py-3 px-4 font-medium text-gray-900">
                                                {{ $uczen->imie }} {{ $uczen->nazwisko }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="flex flex-wrap gap-2">
                                                    @forelse($uczen->ocenyOtrzymane as $ocena)
                                                        {{-- TO JEST PRZYCISK EDYCJI --}}
                                                        <a href="{{ route('ocena.edit', $ocena->id) }}" 
                                                           class="w-8 h-8 flex items-center justify-center rounded-full text-sm font-bold transition
                                                           {{ $ocena->wartosc == 1 ? 'bg-red-100 text-red-700 hover:bg-red-200' : 
                                                              ($ocena->wartosc >= 5 ? 'bg-green-100 text-green-700 hover:bg-green-200' : 
                                                              'bg-blue-50 text-blue-700 hover:bg-blue-100') }}"
                                                           title="Opis: {{ $ocena->opis }} | Data: {{ $ocena->created_at->format('d.m.Y') }}">
                                                            {{ $ocena->wartosc }}
                                                        </a>
                                                    @empty
                                                        <span class="text-gray-400 text-xs italic">Brak ocen</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-center font-bold text-gray-700">
                                                @if($uczen->ocenyOtrzymane->count() > 0)
                                                    {{ number_format($uczen->ocenyOtrzymane->avg('wartosc'), 2) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>