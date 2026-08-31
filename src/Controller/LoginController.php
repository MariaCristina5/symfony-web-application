<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login', methods: ['GET'])]
    public function login(SessionInterface $session): Response
    {
        $session->set('logged_in', true);
        $this->addFlash('success', message:'Login Succesful!');
        return $this->redirectToRoute('app_dashboard_get');
    }
     #[Route('/logout', name: 'app_logout', methods: ['GET'])]
     public function logout(SessionInterface $session): Response
    {
        $session->remove('logged_in');
        $this->addFlash('success', message:'Logout Succesful!');
        return $this->redirectToRoute('app_dashboard_get');
    }


     #[Route('/admin/publish', name: 'app_publish_article')]
    public function publish(): Response
    {
        $this->addFlash('success', 'Article published succesfully!');
        return $this->render('admin/publish.html.twig');
    }

    #[Route('/admin/profile', name: 'app_edit_profile')]
    public function editProfile(): Response
    {
        $this->addFlash('info', 'Edit profile');
        return $this->render('admin/edit_profile.html.twig');
    }

    #[Route('/admin/profile/image', name: 'app_change_image')]
    public function changeImage(): Response
    {
        $this->addFlash('info', 'Image changed succesfully!');
        return $this->redirectToRoute('app_edit_profile');
    }
}