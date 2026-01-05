<?php
session_start(); // Start de sessie
include_once '../app/config/config.php';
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
  <?php include '../navbar.php'?>

    <div class="container">
        <div class="row">
            <div class="col-12 mt-5 d-flex justify-content-center align-items-center">
                <div class="custom-card">
                    <h1 class="titel standaard-fontkleur">Registreren</h1>



                    <form action="/controllers/klanten.php" method="post">
                        <input type="hidden" name="type" value="registreren">
                        <div class="mt-3 mb-3">
                            <input type="email" name="emailadres" placeholder="E-mail" class="" id="email" required>
                        </div>
                        <div class="mt-4 mb-3">
                            <input type="password" name="wachtwoord" placeholder="Wachtwoord" class="" id="password" required>
                        </div>
                        <div class="mt-4 mb-3">
                            <input type="password" name="wachtwoord_herhalen" placeholder="wachtwoord herhalen" class="" id="password" required>
                        </div>
                        <button type="submit" name="submit" class="btn mt-5">Account Maken</button>

                        <!-- Toon foutmelding -->
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger text-center mt-3">
                                <?php 
                                    echo $_SESSION['error']; 
                                    unset($_SESSION['error']); // Verwijder de foutmelding na weergave
                                ?>
                            </div>
                        <?php endif; ?>

                        <!-- Toon succesmelding -->
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success text-center mt-3">
                                <?php 
                                    echo $_SESSION['success']; 
                                    unset($_SESSION['success']); // Verwijder de succesmelding na weergave
                                ?>
                            </div>
                        <?php endif; ?>
                        <p class="paragraaf standaard-fontkleur kleinetext text-center mt-2">Aanvullende informatie kan later worden opgevraagd.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include '../footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>