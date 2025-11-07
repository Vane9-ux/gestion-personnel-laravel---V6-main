<h2>Modifier un employé</h2>

<form action="{{ route('employes.update', $employe) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Prénom :</label>
    <input type="text" name="prenom" value="{{ $employe->prenom }}" required><br>

    <label>Nom :</label>
    <input type="text" name="nom" value="{{ $employe->nom }}" required><br>

    <label>Email :</label>
    <input type="email" name="email" value="{{ $employe->email }}" required><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone" value="{{ $employe->telephone }}"><br>

    <label>Adresse :</label>
    <input type="text" name="adresse" value="{{ $employe->adresse }}"><br>

    <label>Date de naissance :</label>
    <input type="date" name="date_naissance" value="{{ $employe->date_naissance }}"><br>


    <label>Entreprise :</label>
<select name="entreprise_id" id="entreprise_id" required>
    <option value="">-- Choisir une entreprise --</option>
    @foreach ($entreprises as $e)
        <option value="{{ $e->id }}" {{ $e->id == $employe->entreprise_id ? 'selected' : '' }}>
            {{ $e->nom }}
        </option>
    @endforeach
</select><br>

<label>Service :</label>
<select name="service_id" id="service_id">
    <option value="">-- Choisir un service --</option>
    @foreach ($services as $s)
        <option value="{{ $s->id }}" {{ $s->id == $employe->service_id ? 'selected' : '' }}>
            {{ $s->nom }}
        </option>
    @endforeach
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

    <button type="submit">Mettre à jour</button>
</form>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const entrepriseSelect = document.getElementById('entreprise_id');
    const serviceSelect = document.getElementById('service_id');
    const posteSelect = document.getElementById('poste_id');

    const selectedServiceId = "{{ $employe->service_id }}";
    const selectedPosteId = "{{ $employe->poste_id }}";

    entrepriseSelect.addEventListener('change', function() {
        const entrepriseId = this.value;

        // 🔹 Charger les services
        fetch('/entreprises/' + entrepriseId + '/services')
            .then(response => response.json())
            .then(data => {
                serviceSelect.innerHTML = '<option value="">-- Choisir un service --</option>';
                data.forEach(service => {
                    const option = document.createElement('option');
                    option.value = service.id;
                    option.text = service.nom;
                    if (service.id == selectedServiceId) option.selected = true;
                    serviceSelect.appendChild(option);
                });
            });

        // 🔹 Charger les postes
        fetch('/entreprises/' + entrepriseId + '/postes')
            .then(response => response.json())
            .then(data => {
                posteSelect.innerHTML = '<option value="">-- Choisir un poste --</option>';
                data.forEach(poste => {
                    const option = document.createElement('option');
                    option.value = poste.id;
                    option.text = poste.intitule;
                    if (poste.id == selectedPosteId) option.selected = true;
                    posteSelect.appendChild(option);
                });
            });
    });
});
</script>
