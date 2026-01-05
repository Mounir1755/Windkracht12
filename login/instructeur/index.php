<?php
        include_once '../../app/config/config.php';
        session_start(); // Zorg ervoor dat de sessie wordt gestart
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
    <link rel="stylesheet" href="/css/registrerenstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body>
  <?php include '../../navbar.php'?>
    <div class="container">
        <div class="row">
            <div class="col-12 mt-5 d-flex justify-content-center align-items-center">
                <div class="custom-card">
                    <h1 class="titel standaard-fontkleur">Inloggen Instructeur</h1>

                    <form action="/controllers/instructeurs.php" method="post">
                        <input type="hidden" name="type" value="inloggen">
                        <div class="mt-3 mb-3">
                            <input type="email" name="emailadres" placeholder="E-mail" class="" id="emailadres" required>
                        </div>
                        <div class="mt-4 mb-3">
                            <input type="password" name="wachtwoord" placeholder="Wachtwoord" class="" id="wachtwoord" required>
                        </div>
                        <button type="submit" name="submit" class="btn mt-5">Inloggen</button>
                        <?php
                            if (isset($_SESSION['error'])) {
                                echo '<div class="alert alert-danger mt-3">' . $_SESSION['error'] . '</div>';
                            }
                        ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>