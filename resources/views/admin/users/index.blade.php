<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista Użytkowników
            </h2>
            <a href="{{ route('admin.user.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700 transition shadow">
                + Dodaj użytkownika
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- === PRZYCISK POWROTU === --}}
            <div class="mb-6 flex justify-between items-end">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Wróć do Panelu Głównego
                </a>
            </div>
            {{-- ======================== --}}

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- === WYSZUKIWARKA (DODANO) === --}}
                <div class="mb-6">
                    <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                        <div class="relative w-full max-w-sm">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Szukaj po nazwisku, imieniu lub loginie..." 
                                   class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pl-10">
                            
                            {{-- Ikonka lupy --}}
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">
                            Szukaj
                        </button>
                        
                        {{-- Przycisk czyszczenia (tylko gdy coś wyszukano) --}}
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}" class="flex items-center text-gray-500 hover:text-gray-700 underline text-sm ml-2">
                                Wyczyść filtry
                            </a>
                        @endif
                    </form>
                </div>
                {{-- ============================== --}}

                {{-- Komunikaty sukcesu --}}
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
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Imię i Nazwisko</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Login</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Rola</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Akcje</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $user->id }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $user->imie }} {{ $user->nazwisko }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $user->login }}</td>
                                <td class="px-4 py-3">
                                    {{-- Kolorowanie ról --}}
                                    <span class="px-2 py-1 text-xs rounded-full font-bold
                                        @if($user->role == 'admin') bg-red-100 text-red-800
                                        @elseif($user->role == 'nauczyciel') bg-blue-100 text-blue-800
                                        @elseif($user->role == 'uczen') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-medium">
                                    <a href="{{ route('admin.user.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edytuj</a>
                                    
                                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Czy na pewno chcesz usunąć użytkownika {{ $user->login }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Usuń</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        Nie znaleziono użytkowników pasujących do zapytania "<strong>{{ request('search') }}</strong>".
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- === PAGINACJA === --}}
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
                {{-- ================= --}}

            </div>
        </div>
    </div>
</x-app-layout>