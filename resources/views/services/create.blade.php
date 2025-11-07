<h2>Ajouter un service</h2>

<form action="{{ route('services.store') }}" method="POST">
    @csrf
    <label>Nom du service :</label>
    <input type="text" name="nom" required><br>

    <label>Entreprise :</label>
    <select name="entreprise_id" required>
        <option value="">-- Choisir --</option>
        @foreach ($entreprises as $e)
            <option value="{{ $e->id }}">{{ $e->nom }}</option>
        @endforeach
    </select><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea><br>

    <button type="submit">Enregistrer</button>
</form>