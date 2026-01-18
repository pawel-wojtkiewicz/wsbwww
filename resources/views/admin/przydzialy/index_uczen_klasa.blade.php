<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista powiązań: Uczeń ↔ Klasa
            </h2>
            <a href="{{ route('admin.uczen.klasa.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700 transition shadow">
                + Przypisz ucznia do klasy
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- === PRZYCISK POWROTU DO MENU PRZYDZIAŁÓW === --}}
            <div class="mb-6">
                <a href="{{ route('admin.przydzialy.menu') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Wróć do Menu Przydziałów
                </a>
            </div>
            {{-- ============================================ --}}

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('message'))
                    <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Uczeń</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Przypisana Klasa</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Akcje</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($uczniowie as $u)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 align-top">
                                        <div class="font-bold text-gray-900">{{ $u->imie }} {{ $u->nazwisko }}</div>
                                        <div class="text-sm text-gray-500">{{ $u->login }}</div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        @foreach($u->klasaUcznia as $klasa)
                                            <div class="flex items-center mb-2 last:mb-0">
                                                <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2 py-1 rounded">
                                                    {{ $klasa->nazwa }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3 text-right align-top">
                                        @foreach($u->klasaUcznia as $klasa)
                                            <div class="mb-2 last:mb-0">
                                                <a href="{{ route('admin.uczen.klasa.edit', [$u->id, $klasa->id]) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold mr-2">
                                                    Zmień
                                                </a>

                                                <form action="{{ route('admin.uczen.klasa.destroy', [$u->id, $klasa->id]) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno chcesz wypisać ucznia {{ $u->imie }} z klasy {{ $klasa->nazwa }}?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold">Wypisz</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">
                                        Brak przypisanych uczniów do klas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>