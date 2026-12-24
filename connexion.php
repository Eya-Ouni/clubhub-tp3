
<?php

// Charger le bootstrap.
require_once __DIR__ . '/includes/bootstrap.php';

// Préparer les informations de la page.
$pageTitle = 'Connexion';
$currentPage = '';

// Récupérer et sécuriser la destination.
$next = safeNext($_GET['next'] ?? null, 'compte.php');

// Initialiser les variables.
$error = '';
$email = '';

// Vérifier l'envoi du formulaire.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les données.
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Vérifier à nouveau la destination reçue par POST.
    $next = safeNext($_POST['next'] ?? null, 'compte.php');

    // Rechercher l'utilisateur.
    $user = findUserByEmail($email);

    // Vérifier l'email et le mot de passe.
    if (
        $user !== null &&
        password_verify($password, $user['password_hash'])
    ) {

        // Connecter l'utilisateur.
        loginUser($user);

        // Préparer le message de bienvenue.
        flash('Bonjour ' . $user['name'] . ' !', 'success');

        // Retourner à la page demandée.
        redirect($next);

    } else {

        // Message unique en cas d'échec.
        $error = 'Email ou mot de passe incorrect.';
    }
}

// Afficher l'en-tête.
require_once __DIR__ . '/includes/header.php';

?>

<main class="auth-page">

    <section class="auth-card">

        <h1>Connexion</h1>

        <p>Connectez-vous à votre compte ClubHub.</p>

        <?php if ($error !== ''): ?>
            <p class="flash flash-error">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="connexion.php">

            <!-- Conserver la page demandée. -->
            <input
                type="hidden"
                name="next"
                value="<?= e($next) ?>"
            >

            <div>
                <label for="email">Adresse email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    required
                >
            </div>

            <div>
                <label for="password">Mot de passe</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit">
                Se connecter
            </button>

        </form>

        <p>
            Vous n'avez pas de compte ?
            <a href="creer-compte.php">Créer un compte</a>
        </p>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
