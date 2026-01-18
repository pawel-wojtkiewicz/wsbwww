<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista Przydziałów (Nauczyciel ↔ Przedmiot)
            </h2>
            <a href="{{ route('admin.przydzial.nauczyciel') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
                + Nowy przydział
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Link powrotu do Menu Przydziałów --}}
            <div class="mb-4">
                <a href="{{ route('admin.przydzialy.menu') }}" class="text-indigo-600 hover:underline font-bold">
                    &larr; Wróć do Menu Przydziałów
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('message'))
                    <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                        {{ session('message') }}
                    </div>
                @endif

                <table class="min-w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-3 text-left font-medium text-gray-600">Klasa</th>
                            <th class="border p-3 text-left font-medium text-gray-600">Przedmiot</th>
                            <th class="border p-3 text-left font-medium text-gray-600">Nauczyciel</th>
                            <th class="border p-3 text-right font-medium text-gray-600">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($przydzialy as $p)
                            <tr class="hover:bg-gray-50 border-t">
                                <td class="border p-3 font-bold text-indigo-700">{{ $p->klasa->nazwa }}</td>
                                <td class="border p-3 font-semibold">{{ $p->przedmiot->nazwa }}</td>
                                <td class="border p-3">
                                    {{ $p->nauczyciel->imie }} {{ $p->nauczyciel->nazwisko }}
                                    <span class="text-gray-400 text-xs block">{{ $p->nauczyciel->login }}</span>
                                </td>
                                <td class="border p-3 text-right">
                                    <a href="{{ route('admin.przydzial.edit', $p->id) }}" class="text-blue-600 hover:text-blue-900 mr-3 font-semibold">
                                        Edytuj
                                    </a>
                                    
                                    <form action="{{ route('admin.przydzial.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno usunąć ten przydział?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Usuń</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-500 italic">
                                    Brak zdefiniowanych przydziałów. Kliknij "+ Nowy przydział", aby dodać pierwszy.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>