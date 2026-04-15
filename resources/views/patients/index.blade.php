<h1>Liste des patients</h1>

<a href="/patients/create">Ajouter patient</a>
<ul>
@foreach($patients as $patient)
    <li>{{ $patient->nom }} {{ $patient->prenom }}</li>
@endforeach
</ul>