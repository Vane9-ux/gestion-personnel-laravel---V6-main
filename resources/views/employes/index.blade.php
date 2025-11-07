<h2>Liste des employés</h2>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('employes.create') }}">➕ Ajouter un employé</a>

<table border="1" cellpadding="8" cellspacing="0" style="margin-top: 15px;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom complet</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Entreprise</th>
            <th>Date embauche</th>
            <th>Service</th>
            <th>Poste</th>
            <th>Présences</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($employes as $employe)
            <tr>
                <td>{{ $employe->id }}</td>
                <td>{{ $employe->prenom }} {{ $employe->nom }}</td>
                <td>{{ $employe->email }}</td>
                <td>{{ $employe->telephone ?? '-' }}</td>
                <td>{{ $employe->entreprise ? $employe->entreprise->nom : '—' }}</td>

                {{-- Protection si date_embauche est null --}}
                <td>{{ optional($employe->date_embauche)->format('d/m/Y') ?? '-' }}</td>

                <td>{{ $employe->service ? $employe->service->nom : '-' }}</td>

                {{-- Éviter error si poste est null --}}
                <td>{{ $employe->poste ? $employe->poste->intitule : '-' }}</td>

                {{-- Utilise bien $employe (et non $e) --}}
                <td><a href="{{ route('presences.index', ['employe' => $employe->id]) }}">Voir présences</a></td>

                <td>
                    <a href="{{ route('employes.edit', $employe) }}">✏️ Modifier</a>
                    <form action="{{ route('employes.destroy', $employe) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer cet employé ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
