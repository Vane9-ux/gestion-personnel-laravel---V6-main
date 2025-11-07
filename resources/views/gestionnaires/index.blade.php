<!DOCTYPE html>
<html>
<head>
    <title>Liste des gestionnaires</title>
</head>
<body>
    <h1>Liste des gestionnaires</h1>

    <form action="{{ route('gestionnaires.store') }}" method="POST">
        @csrf
        <input type="text" name="prenom" placeholder="Prénom">
        <input type="text" name="nom" placeholder="Nom">
        <input type="email" name="email" placeholder="Email">
        <input type="date" name="date_embauche">
        <button type="submit">Ajouter</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Date d'embauche</th>
        </tr>
        @foreach ($gestionnaires as $g)
        <tr>
            <td>{{ $g->id }}</td>
            <td>{{ $g->prenom }}</td>
            <td>{{ $g->nom }}</td>
            <td>{{ $g->email }}</td>
            <td>{{ $g->date_embauche }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des gestionnaires</title>
</head>
<body>
    <h1>Liste des gestionnaires</h1>

    <form action="{{ route('gestionnaires.store') }}" method="POST">
        @csrf
        <input type="text" name="prenom" placeholder="Prénom">
        <input type="text" name="nom" placeholder="Nom">
        <input type="email" name="email" placeholder="Email">
        <input type="date" name="date_embauche">
        <button type="submit">Ajouter</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Date d'embauche</th>
        </tr>
        @foreach ($gestionnaires as $g)
        <tr>
            <td>{{ $g->id }}</td>
            <td>{{ $g->prenom }}</td>
            <td>{{ $g->nom }}</td>
            <td>{{ $g->email }}</td>
            <td>{{ $g->date_embauche }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
