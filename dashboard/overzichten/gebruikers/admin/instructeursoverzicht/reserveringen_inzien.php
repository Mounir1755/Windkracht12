<?php
    session_start();
    require_once '../../../../../app/config/config.php';
    require_once '../../../../../models/admin/admin.php';

    $adminModel = new admin();

    //haalt alle klanten op
    // haalt alle reserveringen op
    $geplandeLessen = [];
    if (isset($_GET['Id']) && is_numeric($_GET['Id'])) {
        $instructeurId = $_GET['Id'];
        $geplandeLessen = $adminModel->reserveringenOphalen_instrctr($instructeurId);
    } else {
        echo '<div class="alert alert-danger text-center mt-3">Geen geldige instructeur geselecteerd.</div>';
    }


    function formatTijd($time) {
        return date('H:i', strtotime($time));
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
                <h1 class="titel standaard-fontkleur text-center">Alle lessen</h1>
                <p class="paragraaf standaard-fontkleur text-center mb-5">alle reservaties van de geselecteerde instructeur vindt je hier</p>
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
                        <p class="paragraaf standaard-fontkleur text-center">Geen lessen ingepland.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>