@extends('layout')

@section('title', 'Auteurs')

@section('content')
    <div class="header">
        <h1>Liste des auteurs</h1>
        <a href="{{ route('auteurs.create') }}" class="btn btn-add">+ Ajouter un auteur</a>
    </div>

    <table>
        <tr>
            <th>Nom</th>
            <th>Biographie</th>
            <th>Nombre de livres</th>
            <th>Actions</th>
        </tr>
        @forelse($auteurs as $auteur)
            <tr>
                <td>{{ $auteur->nom }}</td>
                <td>{{ $auteur->biographie }}</td>
                <td>{{ $auteur->livres_count }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('auteurs.edit', $auteur) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('auteurs.destroy', $auteur) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cet auteur ?')">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">Aucun auteur.</td></tr>
        @endforelse
    </table>
@endsection