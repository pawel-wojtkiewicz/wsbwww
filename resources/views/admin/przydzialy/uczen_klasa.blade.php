<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Przypisz Ucznia do Klasy</h2></x-slot>
    <div class="py-12"><div class="max-w-md mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        @if($errors->any()) <div class="text-red-500 mb-4">{{ $errors->first() }}</div> @endif
        <form action="{{ route('admin.uczen.przypisz') }}" method="POST">
            @csrf
            <label class="block font-bold mb-2">Klasa:</label>
            <select name="klasa_id" class="w-full border rounded mb-4 p-2">
                @foreach($klasy as $k) <option value="{{ $k->id }}">{{ $k->nazwa }}</option> @endforeach
            </select>
            <label class="block font-bold mb-2">Uczniowie (Ctrl+Click dla wielu):</label>
            <select name="uczniowie_ids[]" multiple class="w-full border rounded mb-4 p-2 h-40">
                @foreach($uczniowie as $u) <option value="{{ $u->id }}">{{ $u->imie }} {{ $u->nazwisko }}</option> @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded w-full">Zapisz</button>
        </form>
    </div></div></div>
</x-app-layout>