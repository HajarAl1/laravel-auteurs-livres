<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Auteur;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    
    public function index()
    {
        $livres = Livre::with('auteur')->get();
        return view('livres.index', compact('livres'));
    }

    
    public function create()
    {
        $auteurs = Auteur::all();
        return view('livres.create', compact('auteurs'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'     => 'required|string|max:150',
            'isbn'      => 'required|string|max:20|unique:livres,isbn',
            'auteur_id' => 'required|exists:auteurs,id',
        ]);

        Livre::create($validated);

        return redirect()->route('livres.index')->with('success', 'Livre ajouté !');
    }

    
    public function edit(Livre $livre)
    {
        $auteurs = Auteur::all();
        return view('livres.edit', compact('livre', 'auteurs'));
    }

   
    public function update(Request $request, Livre $livre)
    {
        $validated = $request->validate([
            'titre'     => 'required|string|max:150',
            'isbn'      => 'required|string|max:20|unique:livres,isbn,' . $livre->id,
            'auteur_id' => 'required|exists:auteurs,id',
        ]);

        $livre->update($validated);

        return redirect()->route('livres.index')->with('success', 'Livre modifié !');
    }

    
    public function destroy(Livre $livre)
    {
        $livre->delete();

        return redirect()->route('livres.index')->with('success', 'Livre supprimé !');
    }
}