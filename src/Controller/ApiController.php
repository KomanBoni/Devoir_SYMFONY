<?php

namespace App\Controller;

use App\Repository\DefiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ApiController extends AbstractController
{
    #[Route('/api/defi/aleatoire', name: 'api_defi_aleatoire', methods: ['GET'])]
    public function defiAleatoire(DefiRepository $defiRepository): JsonResponse
    {
        $defi = $defiRepository->findRandomValide();

        if (!$defi) {
            return $this->json([
                'error' => 'Aucun défi disponible',
            ], 404);
        }

        return $this->json([
            'id' => $defi->getId(),
            'titre' => $defi->getTitre(),
            'description' => $defi->getDescription(),
            'date_creation' => $defi->getDateCreation()->format('Y-m-d'),
            'type' => $defi->getType()->value,
        ]);
    }
}

