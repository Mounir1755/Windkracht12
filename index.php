<?php
    session_start();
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
    <link rel="stylesheet" href="/css/homestyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body>
  <?php include 'navbar.php'; ?>
  <?php include 'meer_info_nodig_popup.php'; ?>
    <banner>
        <img class="banner_img" src="/media/home/banner_img.webp" alt="Banner afbeelding">
        <img class="golf_img" src="/media/home/golf_vector_img.png" alt="Golf afbeelding">
        <div class="banner_text">
            <h1 class="titel fontkleur-wit">KITESURF LESSEN OP NIVEAU</h1>
        </div>
    </banner>
        
    <div class="content-block">
        <div class="block-content">
            <h2 class="blok-titel titel fontkleur-wit">BEN JIJ ER KLAAR VOOR?</h2>
            <button class="blok-knop paragraaf">RESERVEER NU JE PLEK</button>
        </div>
    </div>
    
    <img class="golf_img flipped" src="/media/home/golf_vector_img.png" alt="Omgekeerde golf">
    <img class="instructeur_img mobile-only" src="/media/home/instructeur_img.jpg" alt="Instructeur mobiel">

    <div class="container mt-5">
        <div class="row align-items-center mb-5">
            <div class="col-12 col-md-6 text-center text-md-start">
                <h3 class="titel standaard-fontkleur">Windkracht-12 – Jouw kitesurfschool aan zee</h3>
                <p class="paragraaf standaard-fontkleur">
                    Leren kitesurfen? Bij Windkracht 12 ben je aan het juiste adres.
                    Met ervaren instructeurs, topmateriaal en lessen op maat sta jij snel én veilig op je board.
                </p>
                <button class="knop paragraaf">MEER OVER WINDKRACHT-12</button>
            </div>
            <div class="col-12 col-md-6 desktop-only">
                <img class="instructeur_img" src="/media/home/instructeur_img.jpg" alt="Instructeur">
            </div>
        </div>
    </div>

    <img class="kitesurf_img mobile-only" src="/media/home/kitesurf_img.jpg" alt="Kitesurf afbeelding">

    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 order-md-2 text-center text-md-start">
                <h3 class="titel standaard-fontkleur">Vrijheid op het Water</h3>
                <p class="paragraaf standaard-fontkleur">
                    Niets voelt zo goed als de wind in je rug en de zee onder je voeten. Bij Windkracht 12 leer je niet alleen kitesurfen – je beleeft het. Ontsnap even aan alles en ervaar ultieme vrijheid, op jouw tempo.
                </p>
                <button class="knop paragraaf">PLAN JE EERSTE LES VANDAAG!</button>
            </div>
            <div class="col-md-6 desktop-only">
                <img class="kitesurf_img" src="/media/home/kitesurf_img.jpg" alt="Kitesurf afbeelding">
            </div>
        </div>
    </div>
    <?php include 'footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>