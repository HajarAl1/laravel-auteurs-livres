@extends('layout')

@section('title', 'Ajouter un livre')

@section('content')
    <h1>Ajouter un livre</h1>

    <form action="{{ route('livres.store') }}" method="POST">
        @csrf
        <label>Titre</label><br>
        <input type="text" name="titre" value="{{ old('titre') }}" maxlength="150" required><br><br>

        <label>ISBN</label><br>
        <input type="text" name="isbn" value="{{ old('isbn') }}" maxlength="20" required><br><br>

        <label>Auteur</label><br>
        <select name="auteur_id" required>
            <option value="">-- Choisir --</option>
            @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}" {{ old('auteur_id') == $auteur->id ? 'selected' : '' }}>
                    {{ $auteur->nom }}
                </option>
            @endforeach
        </select><br><br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection