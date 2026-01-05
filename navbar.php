<?php
$rol = 'gast';
if (isset($_SESSION['klant_id'])) {
    $rol = 'klant';
} elseif (isset($_SESSION['instructeur_id'])) {
    $rol = 'instructeur';
} elseif (isset($_SESSION['admin_id'])) {
    $rol = 'admin';
}
?>
<nav class="navbar navbar-expand-lg bg-body">
    <div class="container-fluid">
        <a class="navbar-brand" href="/index.php"><img class="logo" src="/media/logos/logo.png"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/index.php"><h5 class="titel standaard-fontkleur">Home</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/overons/"><h5 class="titel standaard-fontkleur">Over Ons</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/lessen/"><h5 class="titel standaard-fontkleur">Lessen</h5></a>
                </li>
                <?php if (!isset($_SESSION['klant_id']) && !isset($_SESSION['instructeur_id'])) : ?>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/login/klant/"><h5 class="titel standaard-fontkleur">Login</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/login/instructeur/"><h5 class="titel standaard-fontkleur">Instructeur</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/registreren/"><h5 class="titel standaard-fontkleur">Registreren</h5></a>
                </li>
                <?php else : ?>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/dashboard"><h5 class="titel standaard-fontkleur">Dashboard</h5></a>
                </li>
                    <?php if ($rol === 'klant'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="/controllers/klanten.php?q=uitloggen"><h5 class="titel standaard-fontkleur">Uitloggen</h5></a>
                            </li>
                        <?php elseif ($rol === 'instructeur'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="/controllers/instructeurs.php?q=uitloggen"><h5 class="titel standaard-fontkleur">Uitloggen</h5></a>
                            </li>
                        <?php elseif ($rol === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="/controllers/admins.php?q=uitloggen"><h5 class="titel standaard-fontkleur">Uitloggen</h5></a>
                            </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>