<h1>Ajouter patient</h1>

<form method="POST" action="/patients">
    @csrf
    <input type="text" name="nom" placeholder="Nom"><br>
    <input type="text" name="prenom" placeholder="Prénom"><br>
    <input type="text" name="telephone" placeholder="Téléphone"><br><br>
    <input type="date" name="date_naissance"><br>
    <input type="text" name="adresse" placeholder="Adresse"><br>
    <button type="submit">Ajouter</button>
</form>