<?php

namespace App\Http\Controllers;

use App\Models\Produktua;
use Illuminate\Http\Request;

class ProduktuaController extends Controller
{
    /**
     * Produktu guztien zerrenda erakutsi
     */
    public function index()
    {
        $produktuak = Produktua::all();

        return view('produktuak.index', compact('produktuak'));
    }

    /**
     * Produktu berri bat sortzeko formularioa erakutsi
     */
    public function create()
    {
        return view('produktuak.create');
    }

    /**
     * Produktu berria gorde datu-basean
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'izena' => 'required|max:255',
            'deskribapena' => 'nullable',
            'prezioa' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $validated['aktibo'] = $request->boolean('aktibo');

        Produktua::create($validated);

        return redirect()->route('produktuak.index')
            ->with('success', 'Produktua ondo sortu da.');
    }

    /**
     * Produktu zehatz baten informazioa erakutsi
     */
    public function show(Produktua $produktua)
    {
        return view('produktuak.show', compact('produktua'));
    }

    /**
     * Produktua editatzeko formularioa erakutsi
     */
    public function edit(Produktua $produktua)
    {
        return view('produktuak.edit', compact('produktua'));
    }

    /**
     * Produktuaren eguneraketa gorde
     */
    public function update(Request $request, Produktua $produktua)
    {
        $validated = $request->validate([
            'izena' => 'required|max:255',
            'deskribapena' => 'nullable',
            'prezioa' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $produktua->update($validated);

        return redirect()->route('produktuak.index')
            ->with('success', 'Produktua ondo eguneratu da.');
    }

    /**
     * Produktua ezabatu
     */
    public function destroy(Produktua $produktua)
    {
        $produktua->delete();

        return redirect()->route('produktuak.index')
            ->with('success', 'Produktua ondo ezabatu da.');
    }
}
