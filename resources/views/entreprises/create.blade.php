<h2>Ajouter une entreprise</h2>

<form action="{{ route('entreprises.store') }}" method="POST">
    @csrf
    <label>Nom :</label>
    <input type="text" name="nom" required><br>

    <label>Email :</label>
    <input type="email" name="email"><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone"><br>

    <label>Adresse :</label>
    <input type="text" name="adresse"><br>

    <button type="submit">Enregistrer</button>
</form>