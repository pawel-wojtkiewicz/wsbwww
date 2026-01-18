<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Klasa;
use App\Models\Przedmiot;
use App\Models\NauczycielPrzedmiotKlasa;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Import Requestów
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\StoreKlasaRequest;
use App\Http\Requests\StorePrzedmiotRequest;
use App\Http\Requests\StorePrzydzialRequest;
use App\Http\Requests\StoreUczenKlasaRequest;
use App\Http\Requests\StoreRodzicUczenRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateKlasaRequest;
use App\Http\Requests\UpdatePrzedmiotRequest;
use App\Http\Requests\UpdateUczenKlasaRequest;
use App\Http\Requests\UpdateRodzicUczenRequest;
use App\Http\Requests\UpdatePrzydzialRequest;

class AdminController extends Controller
{
    // === 1. UŻYTKOWNICY ===
    public function indexUsers(Request $request) { // <--- ZMIANA: Dodano Request
        
        // 1. Startujemy budowanie zapytania
        $query = User::query();

        // 2. Obsługa wyszukiwarki
        if ($request->has('search')) {
            $search = $request->get('search');

            // Wyszukiwanie po imieniu, nazwisku LUB loginie
            $query->where(function($q) use ($search) {
                $q->where('imie', 'like', "%{$search}%")
                  ->orWhere('nazwisko', 'like', "%{$search}%")
                  ->orWhere('login', 'like', "%{$search}%");
            });
        }

        // 3. Pobieranie z paginacją + zachowanie frazy wyszukiwania przy zmianie strony
        $users = $query->paginate(7)->appends(['search' => $request->get('search')]);
        
        return view('admin.users.index', compact('users'));
    }

    public function createUser() { return view('admin.users.create'); }
    public function storeUser(StoreUserRequest $request) {
        User::create([
            'login' => $request->validated()['login'],
            'password' => Hash::make($request->validated()['password']),
            'role' => $request->validated()['role'],
            'imie' => $request->validated()['imie'],
            'nazwisko' => $request->validated()['nazwisko'],
        ]);
        return redirect()->route('admin.users.index')->with('success', 'Użytkownik dodany.');
    }
    public function editUser(User $user) { return view('admin.users.edit', compact('user')); }
    public function updateUser(UpdateUserRequest $request, User $user) {
        $data = $request->validated();
        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = Hash::make($data['password']);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Zaktualizowano.');
    }
    public function destroyUser(User $user) {
        $user->delete();
        return back()->with('success', 'Usunięto użytkownika.');
    }

    // === 2. KLASY ===
    public function indexKlasy() {
        $klasy = Klasa::with('wychowawca')->get();
        return view('admin.klasy.index', compact('klasy'));
    }
    public function createKlasa() {
        $nauczyciele = User::where('role', 'nauczyciel')->get();
        return view('admin.klasy.create', compact('nauczyciele'));
    }
    public function storeKlasa(StoreKlasaRequest $request) {
        Klasa::create($request->validated());
        return redirect()->route('admin.klasy.index')->with('success', 'Klasa utworzona.');
    }
    public function editKlasa(Klasa $klasa) {
        $nauczyciele = User::where('role', 'nauczyciel')->get();
        return view('admin.klasy.edit', compact('klasa', 'nauczyciele'));
    }
    public function updateKlasa(UpdateKlasaRequest $request, Klasa $klasa) {
        $klasa->update($request->validated());
        return redirect()->route('admin.klasy.index')->with('success', 'Zaktualizowano klasę.');
    }
    public function destroyKlasa(Klasa $klasa) {
        $klasa->delete();
        return back()->with('success', 'Usunięto klasę.');
    }

    // === 3. PRZEDMIOTY ===
    public function indexPrzedmioty() {
        $przedmioty = Przedmiot::all();
        return view('admin.przedmioty.index', compact('przedmioty'));
    }
    public function createPrzedmiot() { return view('admin.przedmioty.create'); }
    public function storePrzedmiot(StorePrzedmiotRequest $request) {
        Przedmiot::create($request->validated());
        return redirect()->route('admin.przedmioty.index')->with('success', 'Dodano przedmiot.');
    }
    public function editPrzedmiot(Przedmiot $przedmiot) { return view('admin.przedmioty.edit', compact('przedmiot')); }
    public function updatePrzedmiot(UpdatePrzedmiotRequest $request, Przedmiot $przedmiot) {
        $przedmiot->update($request->validated());
        return redirect()->route('admin.przedmioty.index')->with('success', 'Zaktualizowano przedmiot.');
    }
    public function destroyPrzedmiot(Przedmiot $przedmiot) {
        $przedmiot->delete();
        return back()->with('success', 'Usunięto przedmiot.');
    }

    // === 4. MENU PRZYDZIAŁÓW ===
    public function showPrzydzialyMenu() {
        
        return view('admin.przydzialy.menu');
    }

    // === 5. NAUCZYCIEL -> PRZEDMIOT (PLAN) ===
    public function indexPrzydzialy() {
        $przydzialy = NauczycielPrzedmiotKlasa::with(['klasa', 'przedmiot', 'nauczyciel'])->get();
        return view('admin.przydzialy.index', compact('przydzialy'));
    }
    public function createPrzydzial() {
        $klasy = Klasa::all();
        $przedmioty = Przedmiot::all();
        $nauczyciele = User::where('role', 'nauczyciel')->get();
        // widok formularz nauczyciela
        return view('admin.przydzialy.nauczyciel', compact('klasy', 'przedmioty', 'nauczyciele'));
    }
    public function storePrzydzial(StorePrzydzialRequest $request) {
        NauczycielPrzedmiotKlasa::create($request->validated());
        return redirect()->route('admin.przydzialy.index')->with('success', 'Przypisano nauczyciela.');
    }
    public function editPrzydzial(NauczycielPrzedmiotKlasa $przydzial) {
        $klasy = Klasa::all();
        $przedmioty = Przedmiot::all();
        $nauczyciele = User::where('role', 'nauczyciel')->get();
        return view('admin.przydzialy.edit_nauczyciel', compact('przydzial', 'klasy', 'przedmioty', 'nauczyciele'));
    }
    public function updatePrzydzial(UpdatePrzydzialRequest $request, NauczycielPrzedmiotKlasa $przydzial) {
        $przydzial->update($request->validated());
        return redirect()->route('admin.przydzialy.index')->with('success', 'Zaktualizowano przydział.');
    }
    public function destroyPrzydzial(NauczycielPrzedmiotKlasa $przydzial) {
        $przydzial->delete();
        return back()->with('success', 'Usunięto przydział.');
    }

    // === 6. UCZEŃ -> KLASA ===
    public function indexUczenKlasa() {
        $uczniowie = User::where('role', 'uczen')->has('klasaUcznia')->with('klasaUcznia')->get();
        return view('admin.przydzialy.index_uczen_klasa', compact('uczniowie'));
    }
    public function createUczenKlasa() {
        $klasy = Klasa::all();
        $uczniowie = User::where('role', 'uczen')->get();
        // widok formularz uczeń-klasa
        return view('admin.przydzialy.uczen_klasa', compact('klasy', 'uczniowie'));
    }
    public function storeUczenKlasa(StoreUczenKlasaRequest $request) {
        $klasa = Klasa::findOrFail($request->validated()['klasa_id']);
        $klasa->uczniowie()->syncWithoutDetaching($request->validated()['uczniowie_ids']);
        return redirect()->route('admin.uczen.klasa.index')->with('success', 'Przypisano uczniów.');
    }
    public function editUczenKlasa(User $uczen, Klasa $klasa) {
        $dostepneKlasy = Klasa::all();
        return view('admin.przydzialy.edit_uczen_klasa', compact('uczen', 'klasa', 'dostepneKlasy'));
    }
    public function updateUczenKlasa(UpdateUczenKlasaRequest $request, User $uczen, Klasa $klasa) {
        $uczen->klasaUcznia()->detach($klasa->id);
        $uczen->klasaUcznia()->attach($request->nowa_klasa_id);
        return redirect()->route('admin.uczen.klasa.index')->with('success', 'Zmieniono klasę.');
    }
    public function destroyUczenKlasa(User $uczen, Klasa $klasa) {
        $uczen->klasaUcznia()->detach($klasa->id);
        return back()->with('success', 'Wypisano ucznia z klasy.');
    }

    // === 7. RODZIC -> UCZEŃ ===
    public function indexRodzicUczen() {
        $rodzice = User::where('role', 'rodzic')->has('dzieci')->with('dzieci')->get();
        return view('admin.przydzialy.index_rodzic_uczen', compact('rodzice'));
    }
    public function createRodzicUczen() {
        $rodzice = User::where('role', 'rodzic')->get();
        $uczniowie = User::where('role', 'uczen')->get();
        return view('admin.przydzialy.rodzic_uczen', compact('rodzice', 'uczniowie'));
    }
    public function storeRodzicUczen(StoreRodzicUczenRequest $request) {
        $rodzic = User::findOrFail($request->rodzic_id);
        $rodzic->dzieci()->syncWithoutDetaching([$request->uczen_id]);
        return redirect()->route('admin.rodzic.uczen.index')->with('success', 'Powiązano rodzica z uczniem.');
    }
    public function editRodzicUczen(User $rodzic, User $uczen) {
        $wszyscyUczniowie = User::where('role', 'uczen')->get();
        return view('admin.przydzialy.edit_rodzic_uczen', compact('rodzic', 'uczen', 'wszyscyUczniowie'));
    }
    public function updateRodzicUczen(UpdateRodzicUczenRequest $request, User $rodzic, User $uczen) {
        $rodzic->dzieci()->detach($uczen->id);
        $rodzic->dzieci()->attach($request->nowy_uczen_id);
        return redirect()->route('admin.rodzic.uczen.index')->with('success', 'Zaktualizowano powiązanie.');
    }
    public function destroyRodzicUczen(User $rodzic, User $uczen) {
        $rodzic->dzieci()->detach($uczen->id);
        return back()->with('success', 'Usunięto powiązanie.');
    }
}