
    <h2>Liste des Postes</h2>

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('postes.create') }}">➕ Ajouter un poste</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top:10px;">
        <tr>
            <th>ID</th>
            <th>Intitulé</th>
            <th>Entreprise</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        @foreach ($postes as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->intitule }}</td>
            <td>{{ $p->entreprise->nom ?? '-' }}</td>
            <td>{{ $p->description }}</td>
            <td>
                <a href="{{ route('postes.edit', $p->id) }}">✏️ Modifier</a> |
                <form action="{{ route('postes.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce poste ?')">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>