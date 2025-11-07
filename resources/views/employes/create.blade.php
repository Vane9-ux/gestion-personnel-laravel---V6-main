<h2>Ajouter un employé</h2>

<form action="{{ route('employes.store') }}" method="POST">
    @csrf
    <label>Prénom :</label>
    <input type="text" name="prenom" required><br>

    <label>Nom :</label>
    <input type="text" name="nom" required><br>

    <label>Email :</label>
    <input type="email" name="email" required><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone"><br>

    <label>Adresse :</label>
    <input type="text" name="adresse"><br>

    <label>Date de naissance :</label>
    <input type="date" name="date_naissance"><br>

    <label>Date d’embauche :</label>
    <input type="date" name="date_embauche" required><br>

   <label>Entreprise :</label>
<select name="entreprise_id" id="entreprise_id" required>
    <option value="">-- Choisir une entreprise --</option>
    @foreach ($entreprises as $e)
        <option value="{{ $e->id }}">{{ $e->nom }}</option>
    @endforeach
</select><br>

<label>Service :</label>
<select name="service_id" id="service_id">
    <option value="">-- Choisir un service --</option>
</select><br>
<label>Poste :</label>
<select name="poste_id" id="poste_id">
    <option value="">-- Choisir un poste --</option>
    @foreach ($postes as $p)
        <option value="{{ $p->id }}" {{ isset($employe) && $employe->poste_id == $p->id ? 'selected' : '' }}>
            {{ $p->intitule }}
        </option>
    @endforeach
</select><br>

    <button type="submit">Enregistrer</button>
</form>
<script>
document.getElementById('entreprise_id').addEventListener('change', function() {
    var entrepriseId = this.value;

    // service
    fetch('/entreprises/' + entrepriseId + '/services')
        .then(response => response.json())
        .then(data => {
            var serviceSelect = document.getElementById('service_id');
            serviceSelect.innerHTML = '<option value="">-- Choisir un service --</option>';
            data.forEach(function(service) {
                var option = document.createElement('option');
                option.value = service.id;
                option.text = service.nom;
                serviceSelect.appendChild(option);
            });
        });

    // poste
    fetch('/entreprises/' + entrepriseId + '/postes')
        .then(response => response.json())
        .then(data => {
            var posteSelect = document.getElementById('poste_id');
            posteSelect.innerHTML = '<option value="">-- Choisir un poste --</option>';
            data.forEach(function(poste) {
                var option = document.createElement('option');
                option.value = poste.id;
                option.text = poste.intitule;
                posteSelect.appendChild(option);
            });
        });
});
</script>