<?php
// ...verwerk formulier, sla gegevens op in database...

$_SESSION['success_message'] = "Gegevens succesvol opgeslagen";


require_once __DIR__ . '/app/config/config.php';
$db = new Database();

// Haal klantgegevens op
$klant = null;
if (isset($_SESSION['klant_id'])) {
    $stmt = $db->getConnection()->prepare("SELECT naam, geboortedatum, telefoonnummer, woonplaats, adres FROM klant_acc WHERE Id = :id");
    $stmt->bindParam(':id', $_SESSION['klant_id'], PDO::PARAM_INT);
    $stmt->execute();
    $klant = $stmt->fetch(PDO::FETCH_OBJ);
}

//kijkt of alle klant gegevens zijn ingevuld
$toonPopup = false;
if ($klant && (is_null($klant->naam) || is_null($klant->geboortedatum) || is_null($klant->telefoonnummer) || is_null($klant->woonplaats) || is_null($klant->adres))) {
    $toonPopup = true;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accountgegevens Aanvullen</title>
    <link rel="stylesheet" href="/css/meerinfopopupstyle.css">
</head>
<body class="<?= $toonPopup ? 'popup-open' : '' ?>">

<?php if ($toonPopup): ?>
<div class="overlay">
    <div class="custom-card">
        <h1 class="titel standaard-fontkleur">Welkom!</h1>
        <p class="paragraaf standaard-fontkleur">
            Om uw account volledig te activeren, vragen wij u aanvullende informatie in te vullen.
        </p>
        <form action="/controllers/klanten.php" method="post">
            <input type="hidden" name="type" value="gegevens_aanvullen">
            <div class="mb-3">
                <input type="text" name="naam" placeholder="Naam" id="naam" required>
            </div>
            <div class="mb-3">
                <input type="date" name="geboortedatum" placeholder="Geboortedatum" id="geboortedatum" required>
            </div>
            <div class="mb-3">
                <input type="text" name="telefoonnummer" placeholder="Telefoonnummer" id="telefoonnummer" required>
            </div>
            <div class="mb-3">
                <input type="text" name="woonplaats" placeholder="Woonplaats" id="woonplaats" required>
            </div>
            <div class="mb-3">
                <input type="text" name="adres" placeholder="Adres" id="adres" required>
            </div>    
            <button type="submit" name="submit" class="btn mt-5">Opslaan</button>
        </form>
        <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success text-center mt-3">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
                unset($_SESSION['success_message']);
            }
        ?>
    </div>
</div>

<?php endif; ?>
</body>
</html>
