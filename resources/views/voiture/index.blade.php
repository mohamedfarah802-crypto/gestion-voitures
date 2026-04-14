<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des voitures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Gestion des voitures</h1>
                <p class="mb-0 text-muted">Liste des voitures et formulaire d’ajout</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Ajouter une voiture</div>
            <div class="card-body">
                <form action="{{ route('voitures.ajouter') }}" method="POST">
                    @csrf
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row gy-3">
                        <div class="col-md-4">
                            <label for="matricule" class="form-label">Matricule</label>
                            <input type="text" id="matricule" name="matricule" class="form-control" value="{{ old('matricule') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="marque" class="form-label">Marque</label>
                            <input type="text" id="marque" name="marque" class="form-control" value="{{ old('marque') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="modele" class="form-label">Modèle</label>
                            <input type="text" id="modele" name="modele" class="form-control" value="{{ old('modele') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="couleur" class="form-label">Couleur</label>
                            <input type="text" id="couleur" name="couleur" class="form-control" value="{{ old('couleur') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="annee" class="form-label">Année</label>
                            <input type="number" id="annee" name="annee" class="form-control" value="{{ old('annee') }}" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Liste des voitures</div>
            <div class="card-body p-0">
                @if ($voitures->isEmpty())
                    <div class="p-4 text-center text-muted">Aucune voiture enregistrée.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Matricule</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Couleur</th>
                                    <th>Année</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($voitures as $voiture)
                                    <tr>
                                        <td>{{ $voiture->matricule }}</td>
                                        <td>{{ $voiture->marque }}</td>
                                        <td>{{ $voiture->modele }}</td>
                                        <td>{{ $voiture->couleur }}</td>
                                        <td>{{ $voiture->annee }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('voitures.supprimer', $voiture->matricule) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette voiture ?')">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
