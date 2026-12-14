<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    
    public function index()
    {
        $auteurs = Auteur::withCount('livres')->get();
        return view('auteurs.index', compact('auteurs'));
    }

   
    public function create()
    {
        return view('auteurs.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:100',
            'biographie' => 'nullable|string',
        ]);

        Auteur::create($validated);

        return redirect()->route('auteurs.index')->with('success', 'Auteur ajouté !');
    }

    
    public function edit(Auteur $auteur)
    {
        return view('auteurs.edit', compact('auteur'));
    }

    
    public function update(Request $request, Auteur $auteur)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:100',
            'biographie' => 'nullable|string',
        ]);

        $auteur->update($validated);

        return redirect()->route('auteurs.index')->with('success', 'Auteur modifié !');
    }

    
    public function destroy(Auteur $auteur)
    {
        if ($auteur->livres()->exists()) {
            return redirect()->route('auteurs.index')
                ->with('error', 'Impossible de supprimer : cet auteur a encore des livres.');
        }

        $auteur->delete();

        return redirect()->route('auteurs.index')->with('success', 'Auteur supprimé !');
    }
}