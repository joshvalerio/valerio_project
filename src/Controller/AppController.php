<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
#[IsGranted(attribute: 'ROLE_USER')]

final class AppController extends AbstractController
{
    #[Route('/homepage', name: 'app_homepage')]
    public function index(): Response
    {
        return $this->render('app/index.html.twig', [
            'controller_name' => 'AppController',
        ]);
    }

    #[Route('/not_homepage', name: 'app_not_homepage')]
    public function alternatePage(): Response
    {
        return $this->render('app/alternate-page.html.twig', [
            'controller_name' => 'AppController',
        ]);
    }
}


