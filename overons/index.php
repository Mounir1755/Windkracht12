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
    <link rel="stylesheet" href="/css/overonsstyle.css">
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
  </head>
  <body>
  <?php include '../navbar.php'?>

    <banner>
        <img class="banner_img" src="/media/overons/banner_overons_img.jpg" alt="Banner afbeelding">
        <div class="banner_text">
            <h1 class="titel fontkleur-wit">KITESURF LESSEN OP NIVEAU</h1>
            <p class="paragraaf">Bij Windkracht12 draait alles om vrijheid,
                                 avontuur en het leren van kitesurfen in een veilige en energieke omgeving.
                                 Onze instructeurs zijn ervaren en gepassioneerd,
                                 en helpen jou met plezier je grenzen te verleggen op het water.
            </p>
        </div>
    </banner>

    <section>
        <div class="container mt-5 mb-5">
            <div class="row mt-5 mb-5">
                <div class="col-6 d-flex justify-content-center align-items-center">
                    <div class="icon-container">
                        <img src="/media/overons/icons/kitesurfing.png" alt="Kitesurfing icoon">
                    </div>
                </div>
                <div class="col-6 order-md-2">
                    <h3 class="titel standaard-fontkleur">Onze instructeurs / team</h3>
                    <p class="paragraaf standaard-fontkleur">Ons team bestaat uit gecertificeerde kitesurf-instructeurs met passie voor het vak én voor jouw progressie.</p>
                </div>
            </div>
            <div class="row mt-5 mb-5">
                <div class="col-6">
                    <h3 class="titel standaard-fontkleur">Veiligheid</h3>
                    <p class="paragraaf standaard-fontkleur">Veiligheid staat voorop. Wij werken met topmateriaal en hanteren duidelijke veiligheidsregels.</p>
                </div>
                <div class="col-6 d-flex justify-content-center align-items-center">
                    <div class="icon-container">
                        <img src="/media/overons/icons/shield.png" alt="Kitesurfing icoon">
                    </div>
                </div>
            </div>
            <div class="row mt-5 mb-5">
                <div class="col-6 d-flex justify-content-center align-items-center">
                    <div class="icon-container">
                        <img src="/media/overons/icons/pin.png" alt="Kitesurfing icoon">
                    </div>
                </div>
                <div class="col-6 order-md-2">
                    <h3 class="titel standaard-fontkleur">Locatie & sfeer</h3>
                    <p class="paragraaf standaard-fontkleur">Onze spot's biedt ruimte, wind en een relaxte sfeer om optimaal te leren en genieten.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container mt-5 mb-5">
        <div class="row mt-5">
            <div class="col-12 text-center mt-5 mb-5">
                <h2 class="titel standaard-fontkleur">Veel Gestelde Vragen</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="accordion" id="accordionPanelsStayOpenExample">
                    <div>
                        <h2 class="accordion-header titel">
                            <button class="custom-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="false" aria-controls="panelsStayOpen-collapseOne">
                                Hoe lang duurt een les?
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse">
                            <div class="accordion-body paragraaf">
                                Dat hangt af van het lespakket dat je kiest.
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="accordion-header titel">
                            <button class="custom-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                Wat moet ik meenemen?
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
                            <div class="accordion-body paragraaf">
                                Niks! Wij zorgen voor alle materialen.
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="accordion-header titel">
                            <button class="custom-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                                Geschikt voor beginners?
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse">
                            <div class="accordion-body paragraaf">
                                Zeker! Iedereen kan het leren, als je er plezier in hebt.
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="accordion-header titel">
                            <button class="custom-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="false" aria-controls="panelsStayOpen-collapseFour">
                                Les bij slecht weer?
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse">
                            <div class="accordion-body paragraaf">
                                Bij slecht weer annuleren we de les en ontvang je een e-mail.
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="accordion-header titel">
                            <button class="custom-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFive" aria-expanded="false" aria-controls="panelsStayOpen-collapseFive">
                                Moet ik kunnen zwemmen?
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseFive" class="accordion-collapse collapse">
                            <div class="accordion-body paragraaf">
                                Een beetje wel, maar je instructeur houdt altijd een oogje in het zeil.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 desktop-only">
                <img class="accordion-img" src="/media/overons/img_accordion_desktop.webp" alt="">
            </div>
        </div>
    </div>
    <?php include '../footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>