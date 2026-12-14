@extends('layout')

@section('title', 'Ajouter un auteur')

@section('content')
    <h1>Ajouter un auteur</h1>

    <form action="{{ route('auteurs.store') }}" method="POST">
        @csrf
        <label>Nom</label><br>
        <input type="text" name="nom" value="{{ old('nom') }}" maxlength="100" required><br><br>

        <label>Biographie</label><br>
        <textarea name="biographie">{{ old('biographie') }}</textarea><br><br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection