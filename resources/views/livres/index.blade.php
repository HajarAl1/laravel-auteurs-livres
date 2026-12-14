@extends('layout')

@section('title', 'Livres')

@section('content')
    <div class="header">
        <h1>Liste des livres</h1>
        <a href="{{ route('livres.create') }}" class="btn btn-add">+ Ajouter un livre</a>
    </div>

    <table>
        <tr>
            <th>Titre</th>
            <th>ISBN</th>
            <th>Auteur</th>
            <th>Actions</th>
        </tr>
        @forelse($livres as $livre)
            <tr>
                <td>{{ $livre->titre }}</td>
                <td>{{ $livre->isbn }}</td>
                <td>{{ $livre->auteur->nom }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('livres.edit', $livre) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('livres.destroy', $livre) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">Aucun livre.</td></tr>
        @endforelse
    </table>
@endsection