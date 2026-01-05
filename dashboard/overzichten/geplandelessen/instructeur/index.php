<?php
    session_start();
    require_once '../../../../app/config/config.php';
    require_once '../../../../models/instructeur/instructeur.php';

    $instructeurModel = new instructeur();
    $filter = isset($_GET['filter']) ? $_GET['filter'] : null;

    $geplandeLessen = [];
    if (isset($_SESSION['instructeur_id'])) {
        $geplandeLessen = $instructeurModel->reserveringenOphalen($_SESSION['instructeur_id']);
    }




    //kijkt naar welke filter wordt aangevraagd wordt
    $filter = isset($_GET['filter']) ? $_GET['filter'] : null;
    //maak lege lijst om later te vullen met gefilterde lessen die later weer terug geroepen worden in de tabel
    $geplandeLessen = [];

    if (isset($_SESSION['instructeur_id'])) {
        // haalt alle lessen die voor vandaag zijn ingeplanned naar voor.
        $alleLessen = $instructeurModel->reserveringenOphalen($_SESSION['instructeur_id']);
        if ($filter === 'vandaag') {
            $geplandeLessen = array_filter($alleLessen, function($les) {
                // vergelijkt de datum van vandaag met de datum waar de reserveringen voor zijn gedaan.
                return date('Y-m-d') === $les->datum_reservering;
            });
        } elseif ($filter === 'deze_week') {
            $geplandeLessen = array_filter($alleLessen, function($les) {
                $lesDatum = strtotime($les->datum_reservering);
                //bepaalt eerst het begin van de week
                //kijkt over een les datum tussen zit
                //bepaalt daarna eind van de week
                return $lesDatum >= strtotime("monday this week") && $lesDatum <= strtotime("sunday this week");
            });
        } elseif ($filter === 'deze_maand') {
            $geplandeLessen = array_filter($alleLessen, function($les) {
                //vergelijkt de jaar en maand waar we in zitten met de jaar en maand van waar de reserveringen in zitten. 
                return date('Y-m', strtotime($les->datum_reservering)) === date('Y-m');
            });
        // als geen filter is aangevraagd toont hij alle lessen die zijn opgehaald
        } else {
            $geplandeLessen = $alleLessen;
        }
    }
    
    //zorgt ervoor dat we geen seconden en milli seconden meer kan zien in de html
    function formatTijd($time) {
        return date('H:i', strtotime($time));
    }
    $toonPopup = false;
    $les = $les ?? null;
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
  <body class="<?= $toonPopup ? 'popup-open' : '' ?>">
  <?php include '../../../../dashboardnav.php'; ?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="titel standaard-fontkleur text-center">Ingeplande Lessen</h1>
                <p class="paragraaf standaard-fontkleur text-center mb-5">Overzicht van je lessen</p>
                <div class="mb-3">
                    <h5 class="titel standaard-fontkleur">Filters</h5>
                    <a href="?filter=vandaag" class="btn paragraaf standaard-fontkleur">Vandaag</a>
                    <a href="?filter=deze_week" class="btn paragraaf standaard-fontkleur">Deze week</a>
                    <a href="?filter=deze_maand" class="btn paragraaf standaard-fontkleur">Deze maand</a>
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
                                    <th class="titel desktop-only">duo naam</th>
                                    <th class="titel">Status</th>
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
                                        <td class="paragraaf desktop-only">
                                            <?= htmlspecialchars($les->duo_naam ?? 'Geen duo') ?>
                                        </td>
                                        <td class="paragraaf"><?= isset($les->status) ? htmlspecialchars($les->status) : 'Onbekend'; ?></td>
                                                                        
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