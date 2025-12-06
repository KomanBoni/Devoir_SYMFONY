<?php

namespace App\Controller;

use App\Entity\Defi;
use App\Entity\EtatModerationEnum;
use App\Entity\TypeDefiEnum;
use App\Form\DefiType;
use App\Repository\DefiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DefiController extends AbstractController
{
    #[Route('/defis', name: 'app_defis_list')]
    public function list(DefiRepository $defiRepository): Response
    {
        $defis = $defiRepository->findAllValides();

        return $this->render('defi/list.html.twig', [
            'defis' => $defis,
        ]);
    }

    #[Route('/defi/{id}', name: 'app_defi_show', requirements: ['id' => '\d+'])]
    public function show(Defi $defi): Response
    {
        return $this->render('defi/show.html.twig', [
            'defi' => $defi,
        ]);
    }

    #[Route('/defi/nouveau', name: 'app_defi_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $defi = new Defi();
        $defi->setType(TypeDefiEnum::PROPOSE);
        $defi->setEtatModeration(EtatModerationEnum::EN_ATTENTE);
        $defi->setUtilisateur($this->getUser());

        $form = $this->createForm(DefiType::class, $defi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($defi);
            $entityManager->flush();

            $this->addFlash('success', 'Votre défi a été soumis et est en attente de modération.');

            return $this->redirectToRoute('app_defis_list');
        }

        return $this->render('defi/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}

