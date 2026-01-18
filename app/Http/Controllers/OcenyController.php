<?php

namespace App\Http\Controllers;

use App\Models\Ocena;
use App\Models\OcenaHistoria;
use App\Models\Klasa;
use App\Models\Przedmiot;
use App\Http\Requests\StoreOcenaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OcenyController extends Controller
{
    // ==========================================
    // SEKCJA NAUCZYCIELA
    // ==========================================

    // 1. WYŚWIETLANIE FORMULARZA ORAZ LISTY OCEN
    public function create($klasa_id, $przedmiot_id)
    {
        $klasa = Klasa::findOrFail($klasa_id);
        $przedmiot = Przedmiot::findOrFail($przedmiot_id);

        // Pobieramy uczniów, ale "doczytujemy" ich oceny
        // TYLKO z tego konkretnego przedmiotu.
        $uczniowie = $klasa->uczniowie()
            ->where('role', 'uczen')
            ->with(['ocenyOtrzymane' => function($query) use ($przedmiot_id) {
                $query->where('przedmiot_id', $przedmiot_id);
            }])
            ->get();

        return view('oceny.create', compact('klasa', 'przedmiot', 'uczniowie'));
    }

    // 2. WYSTAWIANIE OCENY / Zapis do bazy
    public function store(StoreOcenaRequest $request)
    {
        $validated = $request->validated();

        Ocena::create([
            'uczen_id' => $validated['uczen_id'],
            'nauczyciel_id' => Auth::id(),
            'przedmiot_id' => $validated['przedmiot_id'],
            'wartosc' => $validated['wartosc'],
            'opis' => $validated['opis'] ?? '',
            'data_wystawienia' => Carbon::now()
        ]);

        return redirect()->route('dashboard')->with('success', 'Ocena została wystawiona.');
    }

    // 3. EDYCJA OCENY / widok i historia
    public function edit($id)
    {
        // ładujemy 'uczen.klasa'
        $ocena = Ocena::with(['historia.nauczyciel', 'uczen.klasa', 'przedmiot'])->findOrFail($id);

        return view('oceny.edit', compact('ocena'));
    }

    // 4. AKTUALIZACJA OCENY / Zapis do historii przed zmianą
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'wartosc' => 'required|integer|min:1|max:6',
            // Regex wymuszający wielką literę na początku 
            'opis' => [
                'nullable', 
                'string', 
                'max:255', 
                'regex:/^[A-ZĄĆĘŁŃÓŚŹŻ].*$/'
            ],
        ], [
            // Komunikat błędu dla użytkownika
            'opis.regex' => 'Opis oceny musi zaczynać się od wielkiej litery.',
        ]);

        $ocena = Ocena::findOrFail($id);

        // === TWORZENIE HISTORII PRZED ZMIANĄ ===
        // Zabezpieczamy to, co było, zanim wprowadzimy nowe dane
        OcenaHistoria::create([
            'ocena_id' => $ocena->id,
            'poprzednia_wartosc' => $ocena->wartosc,
            'poprzedni_opis' => $ocena->opis, 
            'zmienil_id' => Auth::id(), // ID nauczyciela robiącego zmianę
            'data_zmiany' => Carbon::now(),
        ]);

        // === AKTUALIZACJA OCENY ===
        $ocena->update([
            'wartosc' => $validated['wartosc'],
            'opis' => $validated['opis'] ?? $ocena->opis, // Jeśli pole opisu jest w formularzu to zaktualizuj
        ]);

        return back()->with('success', 'Ocena zaktualizowana (stara wersja zapisana w historii).');
    }

    // 5. COFNIĘCIE ZMIANY 
    public function revert($historia_id)
    {
        // Pobieramy wpis historyczny do którego chcemy wrócić
        $wpisHistorii = OcenaHistoria::findOrFail($historia_id);
        
        // Pobieramy aktualną ocenę
        $aktualnaOcena = Ocena::findOrFail($wpisHistorii->ocena_id);

        OcenaHistoria::create([
            'ocena_id' => $aktualnaOcena->id,
            'poprzednia_wartosc' => $aktualnaOcena->wartosc,
            'poprzedni_opis' => $aktualnaOcena->opis,
            'zmienil_id' => Auth::id(), // Kto dokonuje przywrócenia
            'data_zmiany' => Carbon::now(),
        ]);

        // === PRZYWRACANIE DANYCH ===
        $aktualnaOcena->update([
            'wartosc' => $wpisHistorii->poprzednia_wartosc,
            'opis' => $wpisHistorii->poprzedni_opis,
        ]);

        // NIE usuwamy wpisu z historii ($wpisHistorii->delete()), aby zachować ślad, skąd wzięła się ta wartość.

        return back()->with('success', 'Przywrócono wybraną wersję oceny.');
    }

    // ==========================================
    // SEKCJA UCZNIA
    // ==========================================
    public function myGrades()
    {
        $user = Auth::user();
        
        $oceny = Ocena::with('przedmiot', 'nauczyciel')
                      ->where('uczen_id', $user->id)
                      ->get()
                      ->groupBy(function($data) {
                          return $data->przedmiot->nazwa;
                      });

        return view('uczen.oceny', ['oceny' => $oceny]);
    }

    // ==========================================
    // SEKCJA RODZICA
    // ==========================================
    public function childrenGrades()
    {
        $rodzic = Auth::user();
        
        $dzieci = $rodzic->dzieci()->with(['ocenyOtrzymane.przedmiot', 'ocenyOtrzymane.nauczyciel'])->get();

        return view('rodzic.dzieci', ['dzieci' => $dzieci]);
    }
}