<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Répartition des Candidats</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        ul { margin: 0; padding-left: 15px; }
        .header { text-align: center; margin-bottom: 20px; }
        .vague { font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Répartition des Candidats - Examen de Conduite</h2>
        <p>Auto-école : Exemple Auto</p>
        <p>Date : {{ now()->format('d/m/Y') }}</p>
    </div>

    @foreach($jurys as $jury)
        <p class="vague">Vague {{ $jury->vague }} - Jury : {{ $jury->nom }} - Examinateur : {{ $jury->examinateur->nom ?? 'Non assigné' }}</p>

        <table>
            <thead>
                <tr>
                    <th>NPI</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Catégorie</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jury->candidats as $c)
                    <tr>
                        <td>{{ $c->npi }}</td>
                        <td>{{ $c->nom }}</td>
                        <td>{{ $c->prenom }}</td>
                        <td>{{ $c->categorie->code }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <?php $total_candidats = $jurys->sum(fn($j) => $j->candidats->count()); ?>
    <p><strong>Total de candidats :</strong> {{ $total_candidats }}</p>

</body>
</html>
