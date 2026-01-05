<?php
    session_start();
    require_once '../../../app/config/config.php';
    require_once '../../../models/klant/klant.php';

    $klantModel = new klant();

    // Check if a reservation ID is provided
    if (isset($_GET['Id'])) {
        $reserveringId = $_GET['Id'];
        $reservering = $klantModel->getReserveringById($reserveringId);
    } else {
        die('Geen reservering ID opgegeven.');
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
    <link rel="stylesheet" href="/css/dashboard/roltoewijzenstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
<body>
    <?php include '../../../dashboardnav.php'; ?>

    <div class="container mt-5">
        <div class="row">
            <h1 class="paragraaf text-center">Reservering Wijzigen</h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <div class="custom-card mx-auto">
                    <form action="../../../controllers/klanten.php" method="post">
                        <input type="hidden" name="reservering_id" value="<?php echo htmlspecialchars($reservering->Id); ?>">
                        <input type="hidden" name="type" value="reserveringWijzigen">
                        <label for="datum">Datum:</label>
                        <input type="date" id="datum" name="datum_reservering" value="<?php echo htmlspecialchars($reservering->datum_reservering); ?>" required>
                        <label for="tijd">Tijd:</label>
                        <input type="time" id="tijd" name="tijd_reservering" value="<?php echo htmlspecialchars($reservering->tijd_reservering); ?>" required>

                        <p class="paragraaf standaar-fontkleur mt-3 mb-1 text-center">
                            Weet je zeker dat je deze reservering wilt wijzigen?
                        </p>
                        <div class="text-center">
                            <input type="checkbox" name="bevestiging" required>
                        </div>
                        <button type="submit" name="submit" class="btn">Wijzig Reservering</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>