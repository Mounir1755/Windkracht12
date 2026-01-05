<?php
    session_start();
    require_once '../../../../../app/config/config.php';
    require_once '../../../../../models/admin/admin.php';

    $adminModel = new admin();

    //kijkt of er een id is opgegeven
    //zo niet dan wordt de pagina niet geladen
    //en zien we "Geen instructeur ID opgegeven."
    if (isset($_GET['Id'])) {
        $instructeurId = $_GET['Id'];
        $instructeur = $adminModel->getInstructeurById($instructeurId);
    } else {
        die('Geen instructeur ID opgegeven.');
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
    <?php include '../../../../../dashboardnav.php'; ?>

    <div class="container mt-5">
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
        <div class="row">
            <h1 class="paragraaf text-center"><?= htmlspecialchars($instructeur->naam) ?> Verwijderen</h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <div class="custom-card mx-auto">
                    <form action="../../../../../controllers/admins.php" method="post">
                        <input type="hidden" name="instructeur_id" value="<?= htmlspecialchars($instructeur->Id) ?>">
                        <input type="hidden" name="type" value="instructeurVerwijderen">

                        <p class="paragraaf standaar-fontkleur mt-3 mb-1 text-center">
                            Weet je zeker dat je <?= htmlspecialchars($instructeur->naam) ?> wilt verwijderen?
                        </p>
                        <p class="paragraaf standaar-fontkleur mt-3 mb-1 text-center">
                            Actie kan niet ongedaan worden gemaakt
                        </p>
                        <div class="text-center">
                            <input type="checkbox" name="bevestiging" required>
                        </div>
                        <button  type="submit" name="submit" class="btn">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>