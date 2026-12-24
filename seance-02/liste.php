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
            <h2>Équipements</h2>
            <div class="table-responsive">


                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>VP-001</td>
                            <td>Vidéoprojecteur</td>
                            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                        </tr>
                        <tr>
                            <td>VP-002</td>
                            <td>Ordinateur portable</td>
                            <td><span class="badge rounded-pill text-bg-warning">En prêt</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                        </tr>
                        <tr>
                            <td>VP-003</td>
                            <td>Écran</td>
                            <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                        </tr>
                        <tr>
                            <td>VP-004</td>
                            <td>Tablette</td>
                            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="border-top mt-4 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
</body>

</html>