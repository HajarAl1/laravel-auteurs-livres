@extends('layout')

@section('title', 'Modifier un livre')

@section('content')
    <h1>Modifier le livre</h1>

    <form action="{{ route('livres.update', $livre) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Titre</label><br>
        <input type="text" name="titre" value="{{ old('titre', $livre->titre) }}" maxlength="150" required><br><br>

        <label>ISBN</label><br>
        <input type="text" name="isbn" value="{{ old('isbn', $livre->isbn) }}" maxlength="20" required><br><br>

        <label>Auteur</label><br>
        <select name="auteur_id" required>
            @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}" {{ old('auteur_id', $livre->auteur_id) == $auteur->id ? 'selected' : '' }}>
                    {{ $auteur->nom }}
                </option>
            @endforeach
        </select><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection