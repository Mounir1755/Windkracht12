<?php
    session_start();
    require_once '../../../../app/config/config.php';
    require_once '../../../../models/klant/klant.php';

    $klantModel = new klant();

    
    $filter = isset($_GET['filter']) ? $_GET['filter'] : null;
    $geplandeLessen = [];
    if (isset($_SESSION['klant_id'])) {
        $geplandeLessen = $klantModel->reserveringenOphalen($_SESSION['klant_id']);
    }

    $gefilterdeLessen = [];
    if (!empty($geplandeLessen)) {
        if ($filter === 'betaald') {
            $gefilterdeLessen = array_filter($geplandeLessen, function($les) {
                //haalt alle lessen waar de bit 1 naar voren wat betekend dat de les betaald is
                return $les->betaald == 1;
            });
        } elseif ($filter === 'niet_betaald') {
            $gefilterdeLessen = array_filter($geplandeLessen, function($les) {
                //haalt alle lessen waar de bit 0 naar voren wat betekend dat de les niet betaald is
                return $les->betaald == 0;
            });
        } else {
            $gefilterdeLessen = $geplandeLessen;
        }
    } else {
        $gefilterdeLessen = $geplandeLessen;
    }

    //zorgt ervoor dat we geen seconden en milli seconden meer kan zien in de html
    function formatTijd($time) {
        return date('H:i', strtotime($time));
    }

    foreach ($gefilterdeLessen as &$les) {
        $les->tijd_reservering = formatTijd($les->tijd_reservering);
    }

    $les = $les ?? null;
    $toonPopup = $toonPopup ?? false;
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/dashboard/lessenoverzichtstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body class="<?= $toonPopup ? 'popup-open' : '' ?>">
  <?php include '../../../../dashboardnav.php'; ?>
  <?php if ($toonPopup): ?>
        <div class="overlay">
            <div class="custom-card">
                <h1 class="titel standaard-fontkleur">Duo Reservering</h1>
                <p class="paragraaf standaard-fontkleur">Vul de gegevens van je duo in om de reservering te voltooien.</p>
                <form method="post" action="/controllers/klanten.php">
                <input type="hidden" name="type" value="duo_info_reservering_toevoegen">
                    <div class="mb-3">
                        <input type="text" name="duo_naam" id="duo_naam" placeholder="Naam van de duo" required>
                    </div>
                    <div class="mb-3">
                        <input type="date" name="duo_geboortedatum" id="duo_geboortedatum" placeholder="Geboortedatum" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="duo_telefoonnummer" id="duo_telefoonnummer" placeholder="Telefoonnummer" required>
                    </div>
                    <button type="submit" class="btn">Opslaan</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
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
                <h1 class="titel standaard-fontkleur text-center">Ingeplande Lessen</h1>
                <p class="paragraaf standaard-fontkleur text-center mb-5">Overzicht van je lessen</p>
                <div class="mb-3">
                    <h5 class="titel standaar-fontkleur">Filters</h5>
                    <a href="?filter=betaald" class="btn paragraaf standaard-fontkleur">Betaald</a>
                    <a href="?filter=niet_betaald" class="btn paragraaf standaard-fontkleur">Niet Betaald</a>
                    <a href="index.php" class="btn paragraaf standaard-fontkleur">Alle</a>
                </div>
                <div class="custom-card">
                    <?php if (!empty($gefilterdeLessen)): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="titel">Datum</th>
                                    <th class="titel">Tijd</th>
                                    <th class="titel desktop-only">Lesnaam</th>
                                    <th class="titel">Locatie</th>
                                    <th class="titel desktop-only">Instructeur</th>
                                    <th class="titel desktop-only">duo naam</th>
                                    <th class="titel">Status</th>
                                    <th class="titel">Betaald</th>
                                    <th class="titel">acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($gefilterdeLessen as $les): ?>
                                    <tr>
                                        <td class="paragraaf"><?= htmlspecialchars($les->datum_reservering) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($les->tijd_reservering) ?></td>
                                        <td class="paragraaf desktop-only"><?= htmlspecialchars($les->lesnaam) ?></td>
                                        <td class="paragraaf"><?= htmlspecialchars($les->locatie) ?></td>
                                        <td class="paragraaf desktop-only"><?= htmlspecialchars($les->instructeur) ?></td>
                                        <td class="paragraaf desktop-only">
                                            <?= htmlspecialchars($les->duo_naam ?? 'Geen duo') ?>
                                        </td>
                                        <td class="paragraaf"><?= isset($les->status) ? htmlspecialchars($les->status) : 'Onbekend'; ?></td>
                                        <td class="paragraaf standaard-fontkleur <?= $les->betaald == 0 ? 'niet-betaald' : 'betaald'; ?>">
                                            <?= $les->betaald == 0 ? 'Onbetaald' : 'Betaald'; ?>
                                        </td>  
                                        <td>
                                           <a href="/dashboard/reserveringbeheer/reserveringwijzigen/?Id=<?= htmlspecialchars($les->Id)?>">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                           </a>
                                          </td>
                                          <td>
                                           <a href="/dashboard/reserveringbeheer/reserveringAnnuleren/?Id=<?= htmlspecialchars($les->Id)?>">
                                            <i class="bi bi-x-circle-fill text-danger"></i>
                                           </a>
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