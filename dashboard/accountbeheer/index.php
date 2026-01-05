<?php
    session_start();

    if (isset($_SESSION['klant_id'])) {
        $rol = 'klant';
    } elseif (isset($_SESSION['instructeur_id'])) {
        $rol = 'instructeur';
    } elseif (isset($_SESSION['admin_id'])) {
        $rol = 'admin';
    }
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Windkracht-12</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="/media/favicon.ico"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body>
  <?php include '../../dashboardnav.php'; ?>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php
                        if (isset($_SESSION['success'])) {
                            echo '<div class="alert alert-success text-center mt-3">' . htmlspecialchars($_SESSION['success']) . '</div>';
                            unset($_SESSION['success']);
                            header('Refresh:4; url=index.php');
                        } elseif (isset($_SESSION['error'])) {
                            echo '<div class="alert alert-danger text-center mt-3">' . htmlspecialchars($_SESSION['error']) . '</div>';
                            unset($_SESSION['error']);
                            header('Refresh:4; url=index.php');
                        }
                    ?>
                    <h1>Hallo, <?php echo isset($_SESSION['naam']) ? htmlspecialchars($_SESSION['naam']) : 'Gast'; ?></h1>

                    <?php if ($rol === 'klant'): ?>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/gegevenswijzigen/klant/"><h5 class="titel standaard-fontkleur">Gegevens Wijzigen</h5></a>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/accountverwijderen/klant/"><h5 class="titel standaard-fontkleur">Account Verwijderen</h5></a>
                    <?php elseif ($rol === 'instructeur'): ?>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/gegevenswijzigen/instructeur/"><h5 class="titel standaard-fontkleur">Gegevens Wijzigen</h5></a>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/accountverwijderen/instructeur/"><h5 class="titel standaard-fontkleur">Account Verwijderen</h5></a>
                    <?php elseif ($rol === 'admin'): ?>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/gegevenswijzigen/admin/"><h5 class="titel standaard-fontkleur">Gegevens Wijzigen</h5></a>
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/accountverwijderen/admin/"><h5 class="titel standaard-fontkleur">Account Verwijderen</h5></a>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php include '../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>