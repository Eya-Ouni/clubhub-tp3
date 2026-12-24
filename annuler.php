
<?php

// 1. Charger le bootstrap et démarrer la session.
require_once __DIR__ . '/includes/bootstrap.php';

// 2. Vérifier que la demande utilise POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('compte.php');
}

// 3. Vérifier que l'utilisateur est connecté.
$user = requireLogin();

// 4. Récupérer l'identifiant de l'événement.
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

// 5. Vérifier que l'identifiant est valide.
if (!$eventId || findEvent($eventId) === null) {

    flash('Événement invalide.', 'error');

    redirect('compte.php');
}

// 6. Vérifier que l'inscription existe.
if (!isset($_SESSION['registrations'][$eventId])) {

    flash('Cette inscription n’existe pas.', 'info');

    redirect('compte.php');
}

// 7. Supprimer l'inscription.
unset($_SESSION['registrations'][$eventId]);

// 8. Préparer le message flash.
flash('Votre inscription est annulée.', 'success');

// 9. Retourner à la page du compte.
redirect('compte.php');
