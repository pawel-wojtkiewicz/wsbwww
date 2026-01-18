<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Powiąż Rodzica z Uczniem</h2></x-slot>
    <div class="py-12"><div class="max-w-md mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        @if($errors->any()) <div class="text-red-500 mb-4">{{ $errors->first() }}</div> @endif
        <form action="{{ route('admin.rodzic.powiaz') }}" method="POST">
            @csrf
            <label class="block font-bold mb-2">Rodzic:</label>
            <select name="rodzic_id" class="w-full border rounded mb-4 p-2">
                @foreach($rodzice as $r) <option value="{{ $r->id }}">{{ $r->imie }} {{ $r->nazwisko }}</option> @endforeach
            </select>
            <label class="block font-bold mb-2">Uczeń:</label>
            <select name="uczen_id" class="w-full border rounded mb-4 p-2">
                @foreach($uczniowie as $u) <option value="{{ $u->id }}">{{ $u->imie }} {{ $u->nazwisko }}</option> @endforeach
            </select>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Powiąż</button>
        </form>
    </div></div></div>
</x-app-layout>