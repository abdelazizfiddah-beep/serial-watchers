<?php
namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;

class AdminController extends AbstractController
{
    #[Route('/admin/login', name: 'admin_login')]
    public function login(Request $request, EntityManagerInterface $em, SessionInterface $session): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            
            $user = $em->getRepository(\App\Entity\User::class)->findOneBy(['email' => $email]);
            
            if ($user && password_verify($password, $user->getPassword())) {
                $session->set('admin_user', $email);
                return $this->redirectToRoute('app_dashboard');
            }
            
            $session->getFlashBag()->add('error', 'Identifiants incorrects');
        }

        return $this->render('admin/login.html.twig');
    }

    #[Route('/admin/logout', name: 'admin_logout')]
    public function logout(SessionInterface $session): Response
    {
        $session->remove('admin_user');
        return $this->redirectToRoute('admin_login');
    }
}
