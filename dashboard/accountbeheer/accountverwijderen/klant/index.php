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
    <link rel="stylesheet" href="/css/nav-footerstyle.css">
    <link rel="stylesheet" href="/css/dashboard/lessenoverzichtstyle.css">
    <link rel="stylesheet" href="/css/dashboard/roltoewijzenstyle.css">
  </head>
  <body>
  <?php include '../../../../dashboardnav.php'; ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                    <div class="custom-card">
                        <form action="../../../../controllers/klanten.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $_SESSION['klant_id']; ?>">
                            <input type="hidden" name="type" value="accountVerwijderen">
                            <h2 class="text-center titel standaard-fontkleur">Account Verwijderen</h2>
                            <p class="paragraaf standaard-fontkleur">Weet je zeker dat je je account wilt verwijderen? Dit kan niet ongedaan gemaakt worden.</p>
                            <input type="checkbox" id="bevestigen" name="bevestigen" required>

                            <button type="submit" name="submit" class="btn mt-5">Rol toewijzen</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php include '../../../../footer.php'?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>