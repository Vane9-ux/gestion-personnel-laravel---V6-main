
    <h2>Ajouter un Poste</h2>

    <form action="{{ route('postes.store') }}" method="POST">
        @csrf

        <label>Intitulé :</label>
        <input type="text" name="intitule" required><br>

        <label>Entreprise :</label>
        <select name="entreprise_id" required>
            <option value="">-- Choisir une entreprise --</option>
            @foreach ($entreprises as $e)
                <option value="{{ $e->id }}">{{ $e->nom }}</option>
            @endforeach
        </select><br>

        <label>Description :</label><br>
        <textarea name="description" rows="3"></textarea><br><br>

        <button type="submit">✅ Enregistrer</button>
    </form>

    <br>
    <a href="{{ route('postes.index') }}">⬅️ Retour à la liste</a>
