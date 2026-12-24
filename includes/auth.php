
<?php
// Connexion, session et messages flash.

/** Redirige vers une autre page et arrête le script. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Vérifie que la destination est un chemin local. */
function safeNext(?string $next, string $default = 'compte.php'): string
{
    if (
        $next === null ||
        $next === '' ||
        !str_starts_with($next, '/') ||
        str_starts_with($next, '//')
    ) {
        return $default;
    }

    return $next;
}

/** Enregistre un message flash dans la session. */
function flash(string $message, string $type = 'success'): void
{
    if (!in_array($type, ['success', 'info', 'error'], true)) {
        $type = 'info';
    }

    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/** Récupère le message flash et le supprime. */
function takeFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $message = $_SESSION['flash'];

    unset($_SESSION['flash']);

    return $message;
}

/** Retourne l'utilisateur connecté ou null. */
function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $id = (int) $_SESSION['user_id'];

    $user = findUserById($id);

    if ($user === null) {
        unset($_SESSION['user_id']);
    }

    return $user;
}

/** Protège une page contre les visiteurs non connectés. */

function requireLogin(): array
{
    // Vérifier si un utilisateur est connecté.
    $user = currentUser();

    if ($user === null) {

        // Préparer un message flash.
        flash('Connectez vous pour accéder à cette page', 'info');

        // Récupérer la page que le visiteur voulait ouvrir.
        $requestedUrl = $_SERVER['REQUEST_URI'] ?? '/starter/compte.php';

        // Vérifier que la destination est locale et sûre.
        $next = safeNext($requestedUrl, '/starter/compte.php');

        // Rediriger vers la connexion en gardant la destination.
        redirect('connexion.php?next=' . urlencode($next));
    }

    return $user;
}


/** Connecte un utilisateur. */
function loginUser(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
}

/** Déconnecte l'utilisateur et détruit sa session. */
function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
