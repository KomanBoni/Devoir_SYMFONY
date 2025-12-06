<?php

namespace App\Controller;

use App\Entity\Defi;
use App\Repository\DefiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(DefiRepository $defiRepository): Response
    {
        $defiAleatoire = $defiRepository->findRandomValide();

        return $this->render('home/index.html.twig', [
            'defi' => $defiAleatoire,
        ]);
    }
}

