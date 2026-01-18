<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista powiązań: Rodzic ↔ Uczeń
            </h2>
            <a href="{{ route('admin.rodzic.uczen.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700 transition shadow">
                + Powiąż rodzica z uczniem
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
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Rodzic</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Przypisane Dzieci (Uczniowie)</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Akcje</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($rodzice as $rodzic)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 align-top">
                                        <div class="font-bold text-gray-900">{{ $rodzic->imie }} {{ $rodzic->nazwisko }}</div>
                                        <div class="text-sm text-gray-500">{{ $rodzic->login }}</div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        @foreach($rodzic->dzieci as $dziecko)
                                            <div class="flex items-center mb-2 last:mb-0">
                                                <span class="text-gray-800 font-medium mr-2">• {{ $dziecko->imie }} {{ $dziecko->nazwisko }}</span>
                                                <span class="text-xs text-gray-500">({{ $dziecko->login }})</span>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3 text-right align-top">
                                        @foreach($rodzic->dzieci as $dziecko)
                                            <div class="mb-2 last:mb-0">
                                                <a href="{{ route('admin.rodzic.uczen.edit', [$rodzic->id, $dziecko->id]) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold mr-2">
                                                    Edytuj
                                                </a>

                                                <form action="{{ route('admin.rodzic.uczen.destroy', [$rodzic->id, $dziecko->id]) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno chcesz odłączyć ucznia {{ $dziecko->imie }} od tego rodzica?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold">Odłącz</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">
                                        Brak powiązań w systemie.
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