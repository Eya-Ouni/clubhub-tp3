
<?php

// 1. Charger les fonctions et démarrer la session.
require_once __DIR__ . '/includes/bootstrap.php';

// 2. Préparer les informations de la page.
$pageTitle = 'Créer un compte';
$currentPage = '';

// 3. Initialiser les variables.
$errors = [];
$name = '';
$email = '';

// 4. Vérifier si le formulaire a été envoyé.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les données saisies.
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Vérifier le nom.
    $nameLength = mb_strlen($name);

    if ($nameLength < 3 || $nameLength > 100) {
        $errors['name'] = 'Le nom doit contenir entre 3 et 100 caractères.';
    }

    // Vérifier le format de l'email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Veuillez saisir un email valide.';
    } elseif (findUserByEmail($email) !== null) {
        $errors['email'] = 'Cette adresse email est déjà utilisée.';
    }

    // Vérifier la longueur du mot de passe.
    if (strlen($password) < 8) {
        $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    // Vérifier la confirmation.
    if ($password !== $confirmation) {
        $errors['confirmation'] = 'Les mots de passe ne sont pas identiques.';
    }

    // Si aucune erreur, enregistrer le compte.
    if (empty($errors)) {

        // Hacher le mot de passe.
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Ajouter le nouvel utilisateur.
        addUser($name, $email, $passwordHash);

        // Préparer un message flash.
        flash('Votre compte est créé', 'success');

        // Rediriger vers la connexion.
        redirect('connexion.php');
    }
}

// 5. Afficher le formulaire.
require_once __DIR__ . '/includes/header.php';
?>

<main class="auth-page">

    <section class="auth-card">

        <h1>Créer un compte</h1>

        <form method="POST" action="creer-compte.php">

            <div>
                <label for="name">Nom complet</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e($name) ?>"
                    minlength="3"
                    maxlength="100"
                    required
                >

                <?php if (isset($errors['name'])): ?>
                    <p class="flash flash-error">
                        <?= e($errors['name']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    required
                >

                <?php if (isset($errors['email'])): ?>
                    <p class="flash flash-error">
                        <?= e($errors['email']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div>
                <label for="password">Mot de passe</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required
                >

                <?php if (isset($errors['password'])): ?>
                    <p class="flash flash-error">
                        <?= e($errors['password']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div>
                <label for="confirmation">Confirmer le mot de passe</label>

                <input
                    type="password"
                    id="confirmation"
                    name="confirmation"
                    required
                >

                <?php if (isset($errors['confirmation'])): ?>
                    <p class="flash flash-error">
                        <?= e($errors['confirmation']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <button type="submit">Créer mon compte</button>

        </form>

        <p>
            Déjà inscrit ?
            <a href="connexion.php">Se connecter</a>
        </p>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
