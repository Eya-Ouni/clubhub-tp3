
<?php

// Charger le bootstrap.
require_once __DIR__ . '/includes/bootstrap.php';

// Protéger la page.
$user = requireLogin();

// Préparer les informations de la page.
$pageTitle = 'Mon compte';
$currentPage = '';

// Récupérer les inscriptions de la session.
$registrations = $_SESSION['registrations'] ?? [];

// Afficher l'en-tête.
require_once __DIR__ . '/includes/header.php';

?>

<main>

    <section class="auth-page">

        <div class="auth-card">

            <h1>Mon compte</h1>

            <p>Bienvenue dans votre espace personnel !</p>

            <h2>Mes informations</h2>

            <p>
                <strong>Nom :</strong>
                <?= e($user['name']) ?>
            </p>

            <p>
                <strong>Email :</strong>
                <?= e($user['email']) ?>
            </p>

            <p>
                <strong>Rôle :</strong>
                <?= e($user['role']) ?>
            </p>

            <hr>

            <h2>Mes inscriptions</h2>

            <?php if ($registrations === []): ?>

                <p>Vous n'êtes inscrit à aucun événement.</p>

            <?php else: ?>

                <?php foreach ($registrations as $eventId => $registration): ?>

                    <?php $registeredEvent = findEvent((int) $eventId); ?>

                    <?php if ($registeredEvent !== null): ?>

                        <article>

                            <h3>
                                <a href="evenement.php?id=<?= e($registeredEvent['id']) ?>">
                                    <?= e($registeredEvent['title']) ?>
                                </a>
                            </h3>

                            <p>
                                <strong>Date :</strong>
                                <?= e($registeredEvent['date_label']) ?>
                                <?= e($registeredEvent['time_label']) ?>
                            </p>

                            <p>
                                <strong>Lieu :</strong>
                                <?= e($registeredEvent['location']) ?>
                            </p>

                            <form method="POST" action="annuler.php">

                                <input
                                    type="hidden"
                                    name="event_id"
                                    value="<?= e($registeredEvent['id']) ?>"
                                >

                                <button type="submit">
                                    Annuler
                                </button>

                            </form>

                        </article>

                        <hr>

                    <?php endif; ?>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
