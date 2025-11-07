    <h2 class="mb-3">Liste des présences</h2>

    {{-- Messages de succès / info --}}
    @if (session('success'))
        <div style="color: green; font-weight: bold;">
            {{ session('success') }}
        </div>
    @elseif (session('info'))
        <div style="color: orange; font-weight: bold;">
            {{ session('info') }}
        </div>
    @endif

    <div style="margin: 10px 0;">
        <a href="{{ route('presences.create') }}" style="background: #007bff; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">
            + Nouvelle présence
        </a>
    </div>

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead style="background: #f2f2f2;">
            <tr>
                <th>Employé</th>
                <th>Date</th>
                <th>Heure d’arrivée</th>
                <th>Heure de départ</th>
                <th>Statut</th>
                <th>Observation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($presences as $p)
                <tr>
                    <td>{{ $p->employe->nom }}</td>
                    <td>{{ $p->date_presence }}</td>
                    <td>{{ $p->heure_arrivee ?? '-' }}</td>
                    <td>{{ $p->heure_depart ?? '-' }}</td>
                    <td>{{ $p->statut }}</td>
                    <td>{{ $p->observation ?? '-' }}</td>
                    <td>
                        {{-- Boutons de pointage automatique --}}
                        @if(!$p->heure_arrivee)
                            <form action="{{ route('presences.pointer.arrivee', $p->employe_id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" style="background: green; color: white; border: none; padding: 5px 10px; border-radius: 4px;">
                                    Pointer arrivée
                                </button>
                            </form>
                        @elseif(!$p->heure_depart)
                            <form action="{{ route('presences.pointer.depart', $p->employe_id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" style="background: orange; color: white; border: none; padding: 5px 10px; border-radius: 4px;">
                                    Pointer départ
                                </button>
                            </form>
                        @else
                            ✅ Terminé
                        @endif

                        {{-- Liens de modification / suppression --}}
                       
                        <form action="{{ route('presences.destroy', $p) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer cette présence ?')" style="color: red; background: none; border: none; cursor: pointer;">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Aucune présence enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>