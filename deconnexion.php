
<?php

// Charger le bootstrap.
require_once __DIR__ . '/includes/bootstrap.php';

// Vérifier que la déconnexion est demandée en POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// Déconnecter l'utilisateur.
logoutUser();

redirect('index.php?deconnexion=1');
