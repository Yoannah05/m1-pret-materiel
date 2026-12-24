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
                            <a class="nav-link" href="liste.php">Liste</a>
                            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="container my-4">
            <h2>Nouveau prêt</h2>
            <form action="#" method="post">

                <div class="mb-3">
                    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>

                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>

                    <label for="equipement" class="form-label">Équipement</label>
                    <select class="form-control" id="equipement" name="equipement">
                        <option value="VP-001">Vidéoprojecteur</option>
                        <option value="VP-002">Ordinateur portable</option>
                        <option value="VP-003">Écran</option>
                        <option value="VP-004">Tablette</option>
                    </select>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <label for="date_sortie" class="form-label">Date de sortie</label>
                            <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="date_retour" class="form-label">Retour prévu</label>
                            <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                        </div>
                    </div>
                    <label for="remarques" class="form-label">Remarques</label>
                    <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>

                    <button type="submit" class="btn btn-secondary">Enregistrer le prêt</button>
                </div>

            </form>
        </div>
    </main>

    <footer class="border-top mt-4 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
</body>
</html>