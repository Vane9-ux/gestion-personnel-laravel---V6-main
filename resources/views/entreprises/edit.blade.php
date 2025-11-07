<h2>Modifier une entreprise</h2>

<form action="{{ route('entreprises.update', $entreprise) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom :</label>
    <input type="text" name="nom" value="{{ $entreprise->nom }}" required><br>

    <label>Email :</label>
    <input type="email" name="email" value="{{ $entreprise->email }}"><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone" value="{{ $entreprise->telephone }}"><br>

    <label>Adresse :</label>
    <input type="text" name="adresse" value="{{ $entreprise->adresse }}"><br>

    <button type="submit">Mettre à jour</button>
</form>