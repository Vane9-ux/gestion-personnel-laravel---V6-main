<h2>Nouvelle présence</h2>

<form action="{{ route('presences.store') }}" method="POST">
    @csrf
    <label>Employé :</label>
    <select name="employe_id" required>
        <option value="">-- Choisir --</option>
        @foreach($employes as $e)
            <option value="{{ $e->id }}">{{ $e->nom }}</option>
        @endforeach
    </select><br>

    <label>Date :</label>
    <input type="date" name="date_presence" required><br>

    <label>Heure d’arrivée :</label>
    <input type="time" name="heure_arrivee"><br>

    <label>Heure de départ :</label>
    <input type="time" name="heure_depart"><br>

    <label>Statut :</label>
    <select name="statut">
        <option value="Présent">Présent</option>
        <option value="Absent">Absent</option>
        <option value="En retard">En retard</option>
    </select><br>

    <label>Observation :</label>
    <textarea name="observation"></textarea><br>

    <button type="submit">Enregistrer</button>
</form>
