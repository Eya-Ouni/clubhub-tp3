
<?php

// 1. Charger le bootstrap.
require_once __DIR__ . '/includes/bootstrap.php';

// 2. Récupérer l'identifiant de l'événement.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = $id ? findEvent($id) : null;

// 3. Vérifier si l'événement existe.
if ($event === null) {

    http_response_code(404);

    $pageTitle = 'Événement introuvable · ClubHub';
    $currentPage = '';

    require_once __DIR__ . '/includes/header.php';
    ?>

    <main>
        <h1>Événement introuvable</h1>

        <p>
            <a href="evenements.php">
                Retour à la liste des événements
            </a>
        </p>
    </main>

    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// 4. Récupérer l'utilisateur connecté.
$user = currentUser();

// 5. Initialiser les variables.
$motivation = '';
$rulesAccepted = false;
$errors = [];

// 6. Vérifier si l'utilisateur est déjà inscrit.
$isRegistered = isset($_SESSION['registrations'][$event['id']]);

// 7. Traiter le formulaire envoyé en POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Protéger le traitement, même si le formulaire est caché.
    $user = requireLogin();

    // Vérifier si l'utilisateur est déjà inscrit.
    if (isset($_SESSION['registrations'][$event['id']])) {

        flash('Vous êtes déjà inscrit à cet événement.', 'info');

        redirect('evenement.php?id=' . $event['id']);
    }

    // Récupérer les informations du formulaire.
    $motivation = trim($_POST['motivation'] ?? '');

    $rulesAccepted = ($_POST['rules'] ?? '') === '1';

    // Vérifier la motivation.
    if (mb_strlen($motivation) > 300) {
        $errors['motivation'] =
            'La motivation ne doit pas dépasser 300 caractères.';
    }

    // Vérifier l'acceptation du règlement.
    if (!$rulesAccepted) {
        $errors['rules'] =
            'Vous devez accepter le règlement.';
    }

    // 8. Enregistrer l'inscription si tout est correct.
    if ($errors === []) {

        $_SESSION['registrations'][$event['id']] = [
            'motivation' => $motivation,
            'registered_at' => date('Y-m-d H:i:s')
        ];

        // Préparer le message flash.
        flash('Inscription confirmée', 'success');

        // Rediriger vers la même page (Post/Redirect/Get).
        redirect('evenement.php?id=' . $event['id']);
    }
}

// 9. Actualiser le statut de l'inscription.
$isRegistered = isset($_SESSION['registrations'][$event['id']]);

// 10. Préparer l'en-tête.
$pageTitle = $event['title'] . ' · ClubHub';
$currentPage = 'evenement';

require_once __DIR__ . '/includes/header.php';

?>

<main class="event-page">

    <article class="event-detail">

        <p class="club"><?= e($event['club']) ?></p>

        <h1><?= e($event['title']) ?></h1>

        <ul class="facts">

            <li>
                <strong>Date :</strong>

                <time datetime="<?= e($event['date']) ?>">
                    <?= e($event['date_label']) ?>
                </time>,

                <?= e($event['time_label']) ?>
            </li>

            <li>
                <strong>Lieu :</strong>
                <?= e($event['location']) ?>
            </li>

            <li>
                <strong>Places :</strong>
                <?= e($event['capacity']) ?>
            </li>

        </ul>

        <p><?= e($event['description']) ?></p>

        <h2>Au programme</h2>

        <ul>
            <?php foreach ($event['program'] as $step): ?>
                <li><?= e($step) ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>À apporter</h2>

        <ul>
            <?php foreach ($event['bring'] as $thing): ?>
                <li><?= e($thing) ?></li>
            <?php endforeach; ?>
        </ul>

    </article>

    <section class="registration">

        <h2>S'inscrire</h2>

        <?php if ($user === null): ?>

            <!-- Cas 1 : visiteur non connecté. -->

            <p>
                Pour vous inscrire à cet événement,
                veuillez vous
                <a href="connexion.php?next=<?= e(urlencode('/starter/evenement.php?id=' . $event['id'])) ?>">
                  connecter
                </a>
            </p>

        <?php elseif ($isRegistered): ?>

            <!-- Cas 2 : utilisateur déjà inscrit. -->

            <p class="form-success">
                Vous êtes déjà inscrit à cet événement.
            </p>

        <?php else: ?>

            <!-- Cas 3 : utilisateur connecté. -->

            <?php if ($errors !== []): ?>

                <p class="field-error" role="alert">
                    Le formulaire contient des erreurs.
                    Corrigez les champs indiqués.
                </p>

            <?php endif; ?>

            <form
                action="evenement.php?id=<?= e($event['id']) ?>"
                method="POST"
                id="registration-form"
            >

                <p>
                    <label for="motivation">
                        Motivation (facultatif)
                    </label>

                    <textarea
                        id="motivation"
                        name="motivation"
                        rows="4"
                        maxlength="300"
                    ><?= e($motivation) ?></textarea>

                    <small class="counter" id="motivation-count">
                        <?= mb_strlen($motivation) ?> / 300
                    </small>

                    <small class="field-error">
                        <?= e($errors['motivation'] ?? '') ?>
                    </small>
                </p>

                <p>
                    <label>
                        <input
                            type="checkbox"
                            id="rules"
                            name="rules"
                            value="1"
                            <?= $rulesAccepted ? 'checked' : '' ?>
                            required
                        >

                        J'accepte le règlement du club
                    </label>

                    <small class="field-error">
                        <?= e($errors['rules'] ?? '') ?>
                    </small>
                </p>

                <p>
                    <button type="submit">
                        S'inscrire
                    </button>
                </p>

            </form>

        <?php endif; ?>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
