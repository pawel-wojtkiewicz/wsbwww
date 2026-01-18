<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Oceny Twoich Dzieci
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- === NOWY PRZYCISK POWROTU === --}}
            <div class="mb-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Wróć do Panelu Głównego
                </a>
            </div>
            {{-- ============================== --}}

            @if($dzieci->isEmpty())
                <div class="bg-white p-6 rounded shadow text-gray-500">
                    Nie masz przypisanych dzieci w systemie.
                </div>
            @else
                @foreach($dzieci as $dziecko)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 border-l-4 border-indigo-500">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-2xl mb-4 text-gray-800">
                                Uczeń: <span class="text-indigo-600">{{ $dziecko->imie }} {{ $dziecko->nazwisko }}</span>
                            </h3>

                            @if($dziecko->ocenyOtrzymane->isEmpty())
                                <p class="text-gray-500 italic">Brak ocen.</p>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full mt-2">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Przedmiot</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ocena</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opis</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nauczyciel</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($dziecko->ocenyOtrzymane as $ocena)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 font-semibold text-gray-700">
                                                    {{ $ocena->przedmiot->nazwa }}
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span class="px-3 py-1 rounded-full text-white font-bold text-sm
                                                        {{ $ocena->wartosc < 2 ? 'bg-red-500' : ($ocena->wartosc >= 5 ? 'bg-green-500' : 'bg-blue-500') }}">
                                                        {{ $ocena->wartosc }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">{{ $ocena->opis }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-500">
                                                    {{ \Carbon\Carbon::parse($ocena->data_wystawienia)->format('d.m.Y') }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-500">
                                                    {{ $ocena->nauczyciel->imie }} {{ $ocena->nauczyciel->nazwisko }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </div>
</x-app-layout>