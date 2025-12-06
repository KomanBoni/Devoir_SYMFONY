<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\EtatModerationEnum;
use App\Entity\Retour;
use App\Form\CommentaireType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CommentaireController extends AbstractController
{
    #[Route('/retour/{id}/commentaire/nouveau', name: 'app_commentaire_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Retour $retour, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($retour->getEtatModeration() !== EtatModerationEnum::VALIDE) {
            throw $this->createAccessDeniedException();
        }

        $commentaire = new Commentaire();
        $commentaire->setRetour($retour);
        $commentaire->setUtilisateur($this->getUser());
        $commentaire->setEtatModeration(EtatModerationEnum::EN_ATTENTE);

        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($commentaire);
            $entityManager->flush();

            $this->addFlash('success', 'Votre commentaire a été soumis et est en attente de modération.');

            return $this->redirectToRoute('app_retour_show', ['id' => $retour->getId()]);
        }

        return $this->render('commentaire/new.html.twig', [
            'form' => $form->createView(),
            'retour' => $retour,
        ]);
    }
}

