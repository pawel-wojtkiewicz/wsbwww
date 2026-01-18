<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Zarządzanie Przydziałami
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:underline">&larr; Wróć do Panelu Głównego</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Kafel 1 --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Uczeń ↔ Klasa</h3>
                    <p class="text-gray-600 mb-4">Przypisz uczniów do klas.</p>
                    <a href="{{ route('admin.uczen.klasa.index') }}" class="block text-center bg-indigo-600 text-white font-bold py-2 rounded hover:bg-indigo-700">
                        Zarządzaj
                    </a>
                </div>

                {{-- Kafel 2 --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Rodzic ↔ Uczeń</h3>
                    <p class="text-gray-600 mb-4">Powiąż rodziców z dziećmi.</p>
                    <a href="{{ route('admin.rodzic.uczen.index') }}" class="block text-center bg-green-600 text-white font-bold py-2 rounded hover:bg-green-700">
                        Zarządzaj
                    </a>
                </div>

                {{-- Kafel 3 --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Nauczyciel ↔ Przedmiot</h3>
                    <p class="text-gray-600 mb-4">Plan lekcji nauczycieli.</p>
                    <a href="{{ route('admin.przydzialy.index') }}" class="block text-center bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700">
                        Zarządzaj
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>