<?php
session_start();

$autoload = __DIR__.'/../vendor/autoload.php';
if (!file_exists($autoload)) {
    die('Erreur : autoload.php introuvable (vérifiez vendor/).');
}
require $autoload;

$kernel = new \App\Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();

$em = $container->get(\Doctrine\ORM\EntityManagerInterface::class);

$error = '';
if ($_POST) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $user = $em->getRepository(\App\Entity\User::class)->findOneBy(['email' => $email]);

        if ($user && password_verify($password, $user->getPassword())) {
            $_SESSION['admin_user'] = $user->getEmail();
            header('Location: admin-dashboard.php');
            exit;
        }
    }
    $error = '<div class="alert alert-danger">Identifiants incorrects</div>';
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h5>🔐 Admin Login</h5>
                    </div>
                    <div class="card-body">
                        <?= $error ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
