<?php
    session_start();
    // include de database config/connection bestand
    include_once '../app/config/config.php';

    // include de lessen en locaties ophalen bestand
    require './get_lessen_locaties.php';


    $reservering = null;
    if (isset($_SESSION['reservering_maken'])) {
        $stmt = $db->getConnection()->prepare("SELECT duo_naam, duo_geboortedatum, duo_telefoonnummer, les_id FROM reserveringen WHERE Id = :id");
        $stmt->bindParam(':id', $_SESSION['reservering_maken'], PDO::PARAM_INT);
        $stmt->execute();
        $reservering = $stmt->fetch(PDO::FETCH_OBJ);
    }

// Als het een duo-les is en de duo-gegevens ontbreken, toon de popup
$toonPopup = false;
if ($reservering && $reservering->les_id > 1) {
    $toonPopup = true;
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
    <link rel="stylesheet" href="/css/lessenstyle.css">
    <link rel="stylesheet" href="/css/meerinfopopupstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body  class="<?= $toonPopup ? 'popup-open' : '' ?>">
    <?php include '../navbar.php'?>

    <div class="container">
        <div class="row">
            <div class="col-12 d-flex flex-column justify-content-center align-items-center text-center">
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
                <h1 class="titel standaard-fontkleur">Ontdek onze kitesurflessen</h1>
                <p class="paragraaf standaard-fontkleur">
                    Kies jouw perfecte kitesurfles en leer veilig en snel het water beheersen.
                    Boek vandaag nog jouw avontuur met Windkracht-12!
                </p>
            </div>
        </div>
    </div>

    <div id="carouselExampleCaptions" class="carousel slide mobile-only">
        <div class="carousel-indicators">
            <?php foreach ($result_lessen as $index => $les): ?>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($result_lessen as $index => $les): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <div class="d-flex justify-content-center align-items-center" style="height: 400px;">
                        <div class="custom-card">
                            <h1 class="titel standaard-fontkleur text-center"><?= htmlspecialchars($les->LesNaam) ?></h1>
                            <p class="paragraaf standaard-fontkleur">Duur: <?= htmlspecialchars(substr($les->Duur, 0, 5)) ?> uur</p>
                            <p class="paragraaf standaard-fontkleur">Dagen: <?= htmlspecialchars($les->Dagen) ?></p>
                            <p class="paragraaf standaard-fontkleur">Prijs: €<?= htmlspecialchars($les->Prijs) ?></p>
                            <p class="paragraaf standaard-fontkleur mt-2">Personen: <?= htmlspecialchars($les->MaxAantalPersonen) ?></p>

                            <form action="/controllers/klanten.php" method="post">
                                <input type="hidden" name="type" value="reservering_maken">
                                <input type="hidden" name="les_id" value="<?= htmlspecialchars($les->LesId) ?>">
                                <input type="hidden" name="prijs" value="<?= htmlspecialchars($les->Prijs) ?>">
                                <input type="hidden" name="klant_id" value="<?= $_SESSION['klant_id'] ?? '' ?>">
                                <select name="locatie_id" id="locatie_id" required>
                                    <option value="">Locatie</option>
                                    <?php foreach ($result_locaties as $locatie): ?>
                                        <option value="<?= htmlspecialchars($locatie->Id) ?>">
                                            <?= htmlspecialchars($locatie->Naam) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <input type="date" name="datum" id="datum" required>
                                <input type="time" name="tijd" id="tijd" required>

                                <button class="btn mt-2" type="submit" name="les_id" value="<?= htmlspecialchars($les->LesId) ?>">
                                    Boek nu
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon " aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- lessen zichtbaar maken voor: Desktop -->
        <div class="container desktop-only">
            <div class="row">
                <?php if (!empty($result_lessen)): ?>
                    <?php foreach ($result_lessen as $les): ?>
                        <div class="col-6 mt-5 d-flex justify-content-center align-items-center">
                            <div class="custom-card">
                                <h1 class="titel standaard-fontkleur"><?= htmlspecialchars($les->LesNaam) ?></h3>
                                <p class="paragraaf standaard-fontkleur">Duur: <?= htmlspecialchars(substr($les->Duur, 0, 5)) ?> uur</p>
                                <p class="paragraaf standaard-fontkleur">Dagen: <?= htmlspecialchars($les->Dagen) ?></p>
                                <p class="paragraaf standaard-fontkleur">Prijs: €<?= htmlspecialchars($les->Prijs) ?></p>
                                <p class="paragraaf standaard-fontkleur mt-2">Personen: <?= htmlspecialchars($les->MaxAantalPersonen) ?></p>

                                <form  action="/controllers/klanten.php" method="post">
                                <input type="hidden" name="type" value="reservering_maken">
                                    <input type="hidden" name="les_id" value="<?= htmlspecialchars($les->LesId) ?>">
                                    <input type="hidden" name="prijs" value="<?= htmlspecialchars($les->Prijs) ?>">
                                    <input type="hidden" name="klant_id" value="<?= $_SESSION['klant_id'] ?? '' ?>">
                                    <select name="locatie_id" id="locatie_id" required>
                                        <option value="">Locatie</option>
                                        <?php foreach ($result_locaties as $locatie): ?>
                                            <option value="<?= htmlspecialchars($locatie->Id) ?>">
                                                <?= htmlspecialchars($locatie->Naam) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    
                                    <input type="date" id="datum" name="datum" required>
                                    <input type="time" id="tijd" name="tijd" required>
                                    <?php include 'reservering_duo_info.php'; ?>
                                    <button class="btn mt-2" type="submit" name="les_id" value="<?= htmlspecialchars($les->LesId) ?>">
                                        Boek nu
                                    </button>

                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Geen lessen gevonden.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php include '../footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>