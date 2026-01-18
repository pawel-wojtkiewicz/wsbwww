<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel Rodzica</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h3 class="text-lg font-bold mb-4">Strefa Rodzica</h3>
                
                <a href="{{ route('oceny.rodzic') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-green-700 shadow transition">
                    Sprawdź postępy w nauce (Oceny dzieci)
                </a>
            </div>
        </div>
    </div>
</x-app-layout>