<?php
        include_once '../app/config/config.php';

        // Maak een nieuwe instantie van de Database-klasse
        $db = new Database();
        $pdo = $db->getConnection(); // Haal de PDO-verbinding op via de getter-methode
        

    $reservering = null;
    // Haal reservering op indien aanwezig
    if (isset($_SESSION['reservering_maken'])) {
        // Query om reservering én les_id op te halen (LET OP: eerder zat hier een fout met een extra komma)
        $stmt = $db->getConnection()->prepare("SELECT duo_naam, duo_geboortedatum, duo_telefoonnummer, les_id FROM reserveringen WHERE Id = :id");
        $stmt->bindParam(':id', $_SESSION['reservering_maken'], PDO::PARAM_INT);
        $stmt->execute();
        $reservering = $stmt->fetch(PDO::FETCH_OBJ);
    }

    // als het een duo-les is én de duo info is nog niet ingevuld, dan popup tonen
    $toonPopup = false;
    if ($reservering && $reservering->les_id > 1 &&
        (empty($reservering->duo_naam) || empty($reservering->duo_geboortedatum) || empty($reservering->duo_telefoonnummer))) {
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
    <link rel="stylesheet" href="/css/meerinfopopupstyle.css">
  </head>
<body>

<?php if ($toonPopup): ?>
<div class="overlay">
    <div class="custom-card">
        <h1 class="titel standaard-fontkleur">Duo Reservering</h1>
        <p class="paragraaf standaard-fontkleur">Vul de gegevens van je duo in om de reservering te voltooien.</p>
        <form method="post" action="/controllers/klanten.php">
            <input type="hidden" name="type" value="reservering_maken">
            <input type="hidden" name="klant_id" value="<?= $_SESSION['klant_id'] ?? '' ?>">
            <div class="mb-3">
                <input type="text" name="duo_naam" id="duo_naam" placeholder="Naam van de duo" required>
            </div>
            <div class="mb-3">
                <input type="date" name="duo_geboortedatum" id="duo_geboortedatum" placeholder="Geboortedatum" required>
            </div>
            <div class="mb-3">
                <input type="text" name="duo_telefoonnummer" id="duo_telefoonnummer" placeholder="Telefoonnummer" required>
            </div>
            <input type="hidden" name="instructeur_id" value="<?= $_SESSION['instructeur_id'] ?? '' ?>">
            <input type="hidden" name="les_id" value="<?= $_SESSION['les_id'] ?? '' ?>">
            <input type="hidden" name="locatie_id" value="<?= $_SESSION['locatie_id'] ?? '' ?>">
            <input type="hidden" name="datum_reservering" value="<?= $_SESSION['datum_reservering'] ?? '' ?>">
            <input type="hidden" name="tijd_reservering" value="<?= $_SESSION['tijd_reservering'] ?? '' ?>">
            <button type="submit" class="btn">Opslaan</button>
        </form>
    </div>
</div>
<?php endif; ?>
</body>
</html>
