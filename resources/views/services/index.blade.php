<h2>Liste des services</h2>

<a href="{{ route('services.create') }}">+ Ajouter un service</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Nom</th>
        <th>Entreprise</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    @foreach ($services as $service)
        <tr>
            <td>{{ $service->nom }}</td>
            <td>{{ $service->entreprise->nom }}</td>
            <td>{{ $service->description }}</td>
            <td>
                <a href="{{ route('services.edit', $service) }}">Modifier</a> |
                <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce service ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>