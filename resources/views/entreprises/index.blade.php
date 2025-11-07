<h2>Liste des entreprises</h2>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('entreprises.create') }}">➕ Ajouter une entreprise</a>

<table border="1" cellpadding="8" cellspacing="0" style="margin-top: 15px;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($entreprises as $entreprise)
            <tr>
                <td>{{ $entreprise->id }}</td>
                <td>{{ $entreprise->nom }}</td>
                <td>{{ $entreprise->email }}</td>
                <td>{{ $entreprise->telephone }}</td>
                <td>{{ $entreprise->adresse }}</td>
                <td>
                    <a href="{{ route('entreprises.edit', $entreprise) }}">✏️ Modifier</a>
                    <form action="{{ route('entreprises.destroy', $entreprise) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer cette entreprise ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>