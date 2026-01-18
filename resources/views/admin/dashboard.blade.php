<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Administratora') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2">Użytkownicy</h3>
                    <p class="text-gray-600 mb-4">Zarządzaj uczniami, nauczycielami i rodzicami.</p>
                    <a href="{{ route('admin.users.index') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                        Lista użytkowników
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2">Klasy</h3>
                    <p class="text-gray-600 mb-4">Dodawaj klasy i przypisuj wychowawców.</p>
                    <a href="{{ route('admin.klasy.index') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                        Zarządzaj klasami
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2">Przedmioty</h3>
                    <p class="text-gray-600 mb-4">Edytuj listę przedmiotów szkolnych.</p>
                    <a href="{{ route('admin.przedmioty.index') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                        Lista przedmiotów
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2">Zarządzanie Przydziałami</h3>
                    <p class="text-gray-600 mb-4">
                        Przypisz uczniów do klas, rodziców do dzieci oraz nauczycieli do przedmiotów.
                    </p>
                    <a href="{{ route('admin.przydzialy.menu') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                        Przejdź do przydziałów &rarr;
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>