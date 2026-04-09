<?php
session_start();

if (!isset($_SESSION['admin_user'])) {
    header('Location: admin-login.php');
    exit;
}

$autoload = __DIR__.'/../vendor/autoload.php';
if (!file_exists($autoload)) {
    die('Erreur : autoload.php introuvable.');
}
require $autoload;

$kernel = new \App\Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();

$em = $container->get(\Doctrine\ORM\EntityManagerInterface::class);

$userEmail = $_SESSION['admin_user'];
$user = $em->getRepository(\App\Entity\User::class)->findOneBy(['email' => $userEmail]);

$isAdmin = $user && $user->getRoles() && in_array('ROLE_ADMIN', $user->getRoles());
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white text-center">
                        <h5>🚀 Dashboard Admin</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Bienvenue</strong> : <?= htmlspecialchars($_SESSION['admin_user']) ?></p>
                        <p><strong>Rôle</strong> :
                            <?php if ($isAdmin): ?>
                                <span class="badge text-bg-warning">ADMIN</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Utilisateur</span>
                            <?php endif; ?>
                        </p>

                        <div class="mt-3">
                            <a href="admin-login.php?logout=1" class="btn btn-sm btn-outline-danger">Déconnexion</a>
                        </div>

                        <hr>
                        <p class="text-muted small">
                            Espace admin sans SecurityBundle.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
if ($_GET['logout'] ?? false) {
    session_destroy();
    header('Location: admin-login.php');
    exit;
}
?>
</body>
</html>
