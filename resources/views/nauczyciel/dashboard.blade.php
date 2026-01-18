<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Nauczyciela
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Twoje Lekcje</h3>

                @if($przydzialy->isEmpty())
                    <p class="text-gray-500">Nie masz jeszcze przypisanych żadnych klas.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($przydzialy as $przydzial)
                        <div class="border p-4 rounded shadow hover:bg-gray-50 transition">
                            <h4 class="text-xl font-bold text-indigo-700">{{ $przydzial->klasa->nazwa }}</h4>
                            <p class="text-gray-700 font-semibold">{{ $przydzial->przedmiot->nazwa }}</p>
                            
                            <a href="{{ route('ocena.create', ['klasa_id' => $przydzial->klasa_id, 'przedmiot_id' => $przydzial->przedmiot_id]) }}" 
                               class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">
                                Wystaw Oceny &rarr;
                            </a>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>