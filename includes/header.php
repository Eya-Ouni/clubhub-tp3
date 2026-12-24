
<?php
// En-tête commun de ClubHub.

$pageTitle ??= 'ClubHub';
$currentPage ??= '';

// Récupérer l'utilisateur connecté.
$connectedUser = currentUser();

// Récupérer le message flash.
$flashMessage = takeFlash();

// Liens principaux.
$links = [
    'accueil' => ['index.php', 'Accueil'],
    'evenements' => ['evenements.php', 'Événements'],
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="site-header">

    <a class="logo" href="index.php">ClubHub</a>

    <nav>
        <ul>

            <?php foreach ($links as $key => [$url, $label]): ?>

                <li>
                    <a
                        href="<?= e($url) ?>"
                        <?= $key === $currentPage ? 'aria-current="page"' : '' ?>
                    >
                        <?= e($label) ?>
                    </a>
                </li>

            <?php endforeach; ?>

            <?php if ($connectedUser === null): ?>

                <!-- Visiteur non connecté -->

                <li>
                    <a href="connexion.php">Connexion</a>
                </li>

                <li>
                    <a href="creer-compte.php">Créer un compte</a>
                </li>

            <?php else: ?>

                <!-- Utilisateur connecté -->

                <li>
                    <a href="compte.php">Mon compte</a>
                </li>

                <li>
                    <form method="POST" action="deconnexion.php">

                        <button type="submit" class="link-button">
                            Déconnexion
                        </button>

                    </form>
                </li>

            <?php endif; ?>

        </ul>
    </nav>

    <button
        type="button"
        class="theme-toggle"
        aria-pressed="false"
    >
        Mode sombre
    </button>

</header>

<!-- Affichage du message flash -->

<?php if ($flashMessage !== null): ?>

    <div class="flash flash-<?= e($flashMessage['type']) ?>">
        <?= e($flashMessage['message']) ?>
    </div>

<?php endif; ?>
