
<div class="container">
    <h2>Modifier le Poste</h2>

    <form action="{{ route('postes.update', $poste->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Intitulé :</label>
        <input type="text" name="intitule" value="{{ $poste->intitule }}" required><br>

        <label>Entreprise :</label>
        <select name="entreprise_id" required>
            @foreach ($entreprises as $e)
                <option value="{{ $e->id }}" {{ $e->id == $poste->entreprise_id ? 'selected' : '' }}>
                    {{ $e->nom }}
                </option>
            @endforeach
        </select><br>

        <label>Description :</label><br>
        <textarea name="description" rows="3">{{ $poste->description }}</textarea><br><br>

        <button type="submit">💾 Mettre à jour</button>
    </form>

    <br>
    <a href="{{ route('postes.index') }}">⬅️ Retour à la liste</a>
