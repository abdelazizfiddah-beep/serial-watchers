<?php
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;

require dirname(__DIR__).'/vendor/autoload.php';

$kernel = new \App\Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();

$request = Request::createFromGlobals();
$em = $container->get(EntityManagerInterface::class);
$session = $request->getSession();

$path = $request->getPathInfo();

if ($path === '/admin/login') {
    if ($_POST) {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = $em->getRepository(\App\Entity\User::class)->findOneBy(['email' => $email]);
        
        if ($user && password_verify($password, $user->getPassword())) {
            $session->set('admin', $email);
            header('Location: /admin/dashboard');
            exit;
        }
        $error = 'Identifiants incorrects';
    }
    
    echo '<!DOCTYPE html>
    <html><head><title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head><body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white"><h3>Admin Login</h3></div>
                <div class="card-body">
                    '.($error ?? '').'
                    <form method="POST">
                        <input type="email" name="email" value="admin@serial-watchers.com" class="form-control mb-3" required>
                        <input type="password" name="password" value="admin123" class="form-control mb-3" required>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div></body></html>';
    exit;
}

if ($path === '/admin/dashboard') {
    if (!$session->has('admin')) {
        header('Location: /admin/login');
        exit;
    }
    
    echo '<!DOCTYPE html>
    <html><head><title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head><body class="container mt-5">
    <div class="alert alert-success">
        <h1>✅ DASHBOARD ADMIN</h1>
        <p>Connecté : '.$session->get('admin').'</p>
        <a href="/admin/login" class="btn btn-secondary">Logout</a>
    </div></body></html>';
    exit;
}

echo '<h1>Accueil</h1><a href="/admin/login">Admin Login</a>';
