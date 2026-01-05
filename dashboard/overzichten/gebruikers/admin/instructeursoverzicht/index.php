<?php
    session_start();
    require_once '../../../../../app/config/config.php';
    require_once '../../../../../models/admin/admin.php';

    $adminModel = new admin();

    //haalt alle klanten op
    $instructeurs = [];
    if (isset($_SESSION['admin_id'])) {
        $instructeurs = $adminModel->instructeursOphalen($_SESSION['admin_id']);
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
    <link rel="stylesheet" href="/css/dashboard/lessenoverzichtstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
<body>
  <?php include '../../../../../dashboardnav.php'; ?>  

    <div class="container mt-5">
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
                <h1 class="titel standaard-fontkleur text-center">Instructeurs</h1>
                <p class="paragraaf standaard-fontkleur text-center mb-5">alle instructeurs in dienst vindt je hier</p>
                <!-- <div class="mb-3">
                    <h5 class="titel standaard-fontkleur">Filters</h5>
                    <a href="?filter=vandaag" class="btn paragraaf standaard-fontkleur">Vandaag</a>
                    <a href="?filter=deze_week" class="btn paragraaf standaard-fontkleur">Deze week</a>
                    <a href="?filter=deze_maand" class="btn paragraaf standaard-fontkleur">Deze maand</a>
                    <a href="index.php" class="btn paragraaf standaard-fontkleur">Alle</a>
                </div> -->
                <div class="custom-card">
                    <?php if (!empty($instructeurs)): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="titel">Naam</th>
                                    <th class="titel">E-mailadres</th>
                                    <th class="titel">Telefoonnummer</th>
                                    <th class="titel desktop-only">Woonplaats</th>
                                    <th class="titel desktop-only">Adres</th>
                                    <th class="titel">Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($instructeurs as $instrctr): ?>
                                    <tr>
                                        <td class="paragraaf"><?= htmlspecialchars($instrctr->naam) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($instrctr->emailadres) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($instrctr->telefoonnummer) ?></td>
                                        <td class="paragraaf desktop-only"><?= htmlspecialchars($instrctr->woonplaats) ?></td>                              
                                        <td class="paragraaf desktop-only"><?= htmlspecialchars($instrctr->adres) ?></td>                                                                                          
                                        <td class="paragraaf">
                                            <a class="nav-link dropdown-toggle titel standaard-fontkleur" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">actie kiezen</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="/dashboard/overzichten/gebruikers/admin/instructeursoverzicht/reserveringen_inzien.php?Id=<?= $instrctr->Id ?>">Reserveringen Inzien</a></li>
                                                <li><a class="dropdown-item" href="/dashboard/overzichten/gebruikers/admin/instructeursoverzicht/instructeur_gegevens_Wijzigen.php?Id=<?= $instrctr->Id ?>">Gegevens wijzigen</a></li>
                                                <li><a class="dropdown-item" href="/dashboard/overzichten/gebruikers/admin/instructeursoverzicht/instructeur_verwijderen.php?Id=<?= $instrctr->Id ?>">Verwijderen</a></li>
                                            </ul>
                                        </td>     
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="paragraaf standaard-fontkleur text-center">Geen instructeurs gevonden.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>