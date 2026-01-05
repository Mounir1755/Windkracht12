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
                <li class="nav-item ms-1">
                    <a class="nav-link active" aria-current="page" href="/index.php"><h5 class="titel standaard-fontkleur">Home</h5></a>
                </li>
                <?php if ($rol === 'klant'): ?>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/overzichten/geplandelessen/klant/"><h5 class="titel standaard-fontkleur">Mijn Lessen</h5></a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/lessen/"><h5 class="titel standaard-fontkleur">Les Inplannen</h5></a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/"><h5 class="titel standaard-fontkleur">account beheren</h5></a>
                    </li>
                <?php elseif ($rol === 'instructeur'): ?>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/overzichten/geplandelessen/instructeur/"><h5 class="titel standaard-fontkleur">Mijn Lessen</h5></a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/overzichten/gebruikers/instructeur/klantenovericht/"><h5 class="titel standaard-fontkleur">klanten</h5></a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/"><h5 class="titel standaard-fontkleur">account beheren</h5></a>
                    </li>
                <?php elseif ($rol === 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle titel standaard-fontkleur" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Overzichten</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/dashboard/overzichten/gebruikers/admin/klantenovericht/">Klanten</a></li>
                            <li><a class="dropdown-item" href="/dashboard/overzichten/gebruikers/admin/instructeursoverzicht/">Instructeur</a></li>
                            <li><a class="dropdown-item" href="/dashboard/overzichten/geplandelessen/admin/index.php">Geplande Lessen</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link active" aria-current="page" href="/dashboard/accountbeheer/"><h5 class="titel standaard-fontkleur">account beheren</h5></a>
                    </li>
                <?php endif; ?>

                <?php if (!isset($_SESSION['klant_id']) && !isset($_SESSION['instructeur_id']) && !isset($_SESSION['admin_id'])) : ?>
                <?php else : ?>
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