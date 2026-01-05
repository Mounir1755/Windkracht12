<?php
    session_start();
    require_once '../../../../app/config/config.php';
    require_once '../../../../models/admin/admin.php';

    $adminModel = new admin();
    $filter = isset($_GET['filter']) ? $_GET['filter'] : null;

    // haalt alle reserveringen op
    $geplandeLessen = [];
    if (isset($_SESSION['admin_id'])) {
        $geplandeLessen = $adminModel->reserveringenOphalen($_SESSION['admin_id']);
    }
    
    // alle filters
    if (!empty($geplandeLessen)) {
        // haalt alle lessen die voor vandaag zijn ingeplanned naar voor.
        if ($filter === 'vandaag') {
            $geplandeLessen = array_filter($geplandeLessen, function($les) {
                // vergelijkt de datum van vandaag met de datum waar de reserveringen voor zijn gedaan.
                return date('Y-m-d') === $les->datum_reservering;
            });
        } elseif ($filter === 'deze_week') {
            $geplandeLessen = array_filter($geplandeLessen, function($les) {
                $lesDatum = strtotime($les->datum_reservering);
                //bepaalt eerst het begin van de week
                //kijkt over een les datum tussen zit
                //bepaalt daarna eind van de week
                return $lesDatum >= strtotime("monday this week") && $lesDatum <= strtotime("sunday this week");
            });
        } elseif ($filter === 'deze_maand') {
            $geplandeLessen = array_filter($geplandeLessen, function($les) {
                //vergelijkt de jaar en maand waar we in zitten met de jaar en maand van waar de reserveringen in zitten. 
                return date('Y-m', strtotime($les->datum_reservering)) === date('Y-m');
            });
        } elseif ($filter === 'betaald') {   
            $geplandeLessen = array_filter($geplandeLessen, function($les) {
                //haalt alle lessen waar de bit 1 naar voren wat betekend dat de les betaald is
                return $les->betaald == 1;
            });
        } elseif ($filter === 'niet_betaald') {
            $geplandeLessen = array_filter($geplandeLessen, function($les) {
                //haalt alle lessen waar de bit 0 naar voren wat betekend dat de les niet betaald is
                return $les->betaald == 0;
            });
        }
    }

    //zorgt ervoor dat we geen seconden en milli seconden meer kan zien in de html
    function formatTijd($time) {
        return date('H:i', strtotime($time));
    }
    
    // zorgt ervoor dat alle lessen die uit de filter restultaat komen
    // gezien wordt als $geplandeLessen en weergegeven kan worden in de html
    $gefilterdeLessen = $geplandeLessen;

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
  <?php include '../../../../dashboardnav.php'; ?>
    <div class="container mt-5">
        <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success text-center mt-3">' . htmlspecialchars($_SESSION['success']) . '</div>';
                unset($_SESSION['success']);
                header('Refresh:4; url=index.php');
            }
        ?>
        <div class="row">
            <div class="col-12">
                <h1 class="titel standaard-fontkleur text-center">Ingeplande Lessen</h1>
                <p class="paragraaf standaard-fontkleur text-center mb-5">Overzicht van je lessen</p>
                <div class="mb-3">
                    <h5 class="titel standaard-fontkleur">Filters</h5>
                    <a href="?filter=vandaag" class="btn paragraaf standaard-fontkleur">Vandaag</a>
                    <a href="?filter=deze_week" class="btn paragraaf standaard-fontkleur">Deze week</a>
                    <a href="?filter=deze_maand" class="btn paragraaf standaard-fontkleur">Deze maand</a>
                    <a href="?filter=betaald" class="btn paragraaf standaard-fontkleur">Betaald</a>
                    <a href="?filter=niet_betaald" class="btn paragraaf standaard-fontkleur">Niet Betaald</a>
                    <a href="index.php" class="btn paragraaf standaard-fontkleur">Alle</a>
                </div>
                <div class="custom-card">
                    <?php if (!empty($geplandeLessen)): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="titel">Datum</th>
                                    <th class="titel">Tijd</th>
                                    <th class="titel desktop-only">Lesnaam</th>
                                    <th class="titel">Locatie</th>
                                    <th class="titel">Klant</th>
                                    <th class="titel">Instructeur</th>
                                    <th class="titel desktop-only">duo naam</th>
                                    <th class="titel">Status</th>
                                    <th class="titel">Betaald</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($geplandeLessen as $les): ?>
                                    <tr>
                                        <td class="paragraaf"><?= htmlspecialchars($les->datum_reservering) ?></td>
                                        <td class="paragraaf"><?= formatTijd($les->tijd_reservering) ?></td>
                                        <td class="paragraaf desktop-only"><?= htmlspecialchars($les->lesnaam) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($les->locatie) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($les->klant_naam ?? 'Onbekend') ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($les->instructeur ?? 'Onbekend') ?></td>
                                        <td class="paragraaf desktop-only">
                                            <?= htmlspecialchars($les->duo_naam ?? 'Geen duo') ?>
                                        </td>
                                        <td class="paragraaf">
                                            <a class="nav-link dropdown-toggle titel standaard-fontkleur" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false"><?= isset($les->status) ? htmlspecialchars($les->status) : 'Onbekend'; ?></a>
                                            <ul class="dropdown-menu">
                                                <a class="dropdown-item" href="/dashboard/overzichten/geplandelessen/admin/status_wijzigen_pagina.php?Id=<?= $les->reservering_id ?>">status wijzigen</a></li>
                                            </ul>
                                        </td>
                                        <td class="paragraaf standaard-fontkleur <?= $les->betaald == 0 ? 'niet-betaald' : 'betaald'; ?>">
                                            <?= $les->betaald == 0 ? 'Onbetaald' : 'Betaald'; ?>
                                        </td>                                     
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="paragraaf standaard-fontkleur text-center">Geen lessen gevonden.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>