<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel Ucznia</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h3 class="text-lg font-bold mb-4">Witaj w dzienniku!</h3>
                
                <a href="{{ route('oceny.uczen') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-700 shadow transition">
                    Zobacz swoje oceny
                </a>
            </div>
        </div>
    </div>
</x-app-layout>