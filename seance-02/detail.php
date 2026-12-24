<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>
    <header>
        <nav class="navbar navbar-dark bg-primary navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Pret de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end text-bg-primary" tabindex="-1" id="offcanvasDarkNavbar"
                    aria-labelledby="offcanvasDarkNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menu</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <div class="navbar-nav flex-grow-1 pe-3">
                            <a class="nav-link active" aria-current="page" href="liste.php">Liste</a>
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>


    <main>
        <div class="container-fluid my-4">
            <a href="liste.php">&larr; Retour à la liste</a>
            <h2>Détails de l'équipement</h2>
            <div class="card">
                <div class="card-header">
                    VP-001
                    <span class="badge rounded-pill text-bg-success">Disponible</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Vidéoprojecteur</h5>
                    <p class="card-text">Salle B12 · acheté en 2023 </p>
                    <a href="formulaire.php" class="btn btn-secondary">Emprunter</a>
                </div>
            </div>
            <h2>Historique des prêts</h2>
            <ul>
                <li>Rakoto · 12/11 → 14/11</li>
                <li>Rasoa · 03/11 → 05/11</li>
            </ul>
        </div>
    </main>

    <footer class="border-top mt-4 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
</body>

</html>