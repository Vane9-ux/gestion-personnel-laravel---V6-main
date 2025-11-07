<h2>Modifier le service</h2>

<form action="{{ route('services.update', $service) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom du service :</label>
    <input type="text" name="nom" value="{{ $service->nom }}" required><br>

    <label>Entreprise :</label>
    <select name="entreprise_id" required>
        @foreach ($entreprises as $e)
            <option value="{{ $e->id }}" @if($e->id == $service->entreprise_id) selected @endif>
                {{ $e->nom }}
            </option>
        @endforeach
    </select><br>

    <label>Description :</label><br>
    <textarea name="description">{{ $service->description }}</textarea><br>

    <button type="submit">Mettre à jour</button>
</form>