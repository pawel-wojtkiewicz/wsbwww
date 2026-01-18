<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edycja Powiązania</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4 p-4 bg-gray-50 rounded">
                    <strong>Rodzic:</strong> {{ $rodzic->imie }} {{ $rodzic->nazwisko }} <br>
                    <strong>Obecnie przypisane dziecko:</strong> {{ $uczen->imie }} {{ $uczen->nazwisko }}
                </div>

                <form action="{{ route('admin.rodzic.uczen.update', [$rodzic->id, $uczen->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label class="block text-gray-700 text-sm font-bold mb-2">Zmień na ucznia:</label>
                    <select name="nowy_uczen_id" required class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        @foreach($wszyscyUczniowie as $u)
                            <option value="{{ $u->id }}" {{ $u->id == $uczen->id ? 'selected' : '' }}>
                                {{ $u->imie }} {{ $u->nazwisko }} ({{ $u->login }})
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="mt-6 flex justify-between items-center">
                        <a href="{{ route('admin.rodzic.uczen.index') }}" class="text-gray-500 hover:underline">Anuluj</a>
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">Zapisz zmiany</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>