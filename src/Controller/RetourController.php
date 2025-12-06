<?php

namespace App\Controller;

use App\Entity\Defi;
use App\Entity\EtatModerationEnum;
use App\Entity\Retour;
use App\Form\RetourType;
use App\Repository\RetourRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RetourController extends AbstractController
{
    #[Route('/retours', name: 'app_retours_list')]
    public function list(RetourRepository $retourRepository): Response
    {
        $retours = $retourRepository->createQueryBuilder('r')
            ->where('r.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::VALIDE)
            ->orderBy('r.dateRetour', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('retour/list.html.twig', [
            'retours' => $retours,
        ]);
    }

    #[Route('/retour/{id}', name: 'app_retour_show', requirements: ['id' => '\d+'])]
    public function show(Retour $retour): Response
    {
        if ($retour->getEtatModeration() !== EtatModerationEnum::VALIDE && !$this->isGranted('ROLE_MODERATEUR')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('retour/show.html.twig', [
            'retour' => $retour,
        ]);
    }

    #[Route('/defi/{id}/retour/nouveau', name: 'app_retour_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Defi $defi, Request $request, EntityManagerInterface $entityManager): Response
    {
        $retour = new Retour();
        $retour->setDefi($defi);
        $retour->setUtilisateur($this->getUser());
        $retour->setEtatModeration(EtatModerationEnum::EN_ATTENTE);

        $form = $this->createForm(RetourType::class, $retour);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($retour);
            $entityManager->flush();

            $this->addFlash('success', 'Votre retour a été soumis et est en attente de modération.');

            return $this->redirectToRoute('app_defi_show', ['id' => $defi->getId()]);
        }

        return $this->render('retour/new.html.twig', [
            'form' => $form->createView(),
            'defi' => $defi,
        ]);
    }
}

