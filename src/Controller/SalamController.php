<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SalamController extends AbstractController
{
    #[Route('/', name: 'app_salam')]
    public function index(): Response
    {
        return $this->render('salam/index.html.twig', [
            'controller_name' => 'SalamController',
            'createdAt' => new \DateTimeImmutable(),
        ]);
    }
}
