@extends('layout')

@section('title', 'Modifier un auteur')

@section('content')
    <h1>Modifier l'auteur</h1>

    <form action="{{ route('auteurs.update', $auteur) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nom</label><br>
        <input type="text" name="nom" value="{{ old('nom', $auteur->nom) }}" maxlength="100" required><br><br>

        <label>Biographie</label><br>
        <textarea name="biographie">{{ old('biographie', $auteur->biographie) }}</textarea><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection