<h1>Tableau de bord</h1>

<p>Bienvenue dans l’application de gestion.</p>

<hr>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
        <h3>🏢 Entreprises</h3>
        <p style="font-size: 24px;">{{ $nbEntreprises }}</p>
        <a href="{{ route('entreprises.index') }}">Voir la liste</a>
    </div>

    <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
        <h3>👨‍💼 Employés</h3>
        <p style="font-size: 24px;">{{ $nbEmployes }}</p>
        <a href="{{ route('employes.index') }}">Voir la liste</a>
    </div>

    <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
        <h3>🧑‍💻 Gestionnaires</h3>
        <p style="font-size: 24px;">{{ $nbGestionnaires }}</p>
        <a href="{{ route('gestionnaires.index') }}">Voir la liste</a>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
        <h3>🧑‍💻 Services</h3>
        <p style="font-size: 24px;">{{ $nbServices }}</p>
        <a href="{{ route('services.index') }}">Voir la liste</a>
    </div>
     <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
        <h3>🧑‍💻 Postes</h3>
        <p style="font-size: 24px;">{{ $nbPostes }}</p>
        <a href="{{ route('postes.index') }}">Voir la liste</a>
    </div>
</div>