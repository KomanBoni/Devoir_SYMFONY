<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Defi;
use App\Entity\EtatModerationEnum;
use App\Entity\Retour;
use App\Entity\Utilisateur;
use App\Repository\CommentaireRepository;
use App\Repository\DefiRepository;
use App\Repository\RetourRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(
        DefiRepository $defiRepository,
        RetourRepository $retourRepository,
        CommentaireRepository $commentaireRepository,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        $defisEnAttente = $defiRepository->createQueryBuilder('d')
            ->where('d.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::EN_ATTENTE)
            ->getQuery()
            ->getResult();

        $retoursEnAttente = $retourRepository->createQueryBuilder('r')
            ->where('r.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::EN_ATTENTE)
            ->getQuery()
            ->getResult();

        $commentairesEnAttente = $commentaireRepository->createQueryBuilder('c')
            ->where('c.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::EN_ATTENTE)
            ->getQuery()
            ->getResult();

        $utilisateurs = $utilisateurRepository->findAll();

        return $this->render('admin/index.html.twig', [
            'defis_en_attente' => $defisEnAttente,
            'retours_en_attente' => $retoursEnAttente,
            'commentaires_en_attente' => $commentairesEnAttente,
            'utilisateurs' => $utilisateurs,
        ]);
    }

    #[Route('/admin/defis', name: 'app_admin_defis')]
    #[IsGranted('ROLE_ADMIN')]
    public function defis(DefiRepository $defiRepository): Response
    {
        $defis = $defiRepository->findAll();

        return $this->render('admin/defis.html.twig', [
            'defis' => $defis,
        ]);
    }

    #[Route('/admin/defi/{id}/valider', name: 'app_admin_defi_valider', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function validerDefi(Defi $defi, EntityManagerInterface $entityManager): Response
    {
        $defi->setEtatModeration(EtatModerationEnum::VALIDE);
        $entityManager->flush();

        $this->addFlash('success', 'Le défi a été validé.');

        return $this->redirectToRoute('app_admin_defis');
    }

    #[Route('/admin/defi/{id}/supprimer', name: 'app_admin_defi_supprimer', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function supprimerDefi(Defi $defi, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($defi);
        $entityManager->flush();

        $this->addFlash('success', 'Le défi a été supprimé.');

        return $this->redirectToRoute('app_admin_defis');
    }

    #[Route('/admin/retours', name: 'app_admin_retours')]
    #[IsGranted('ROLE_ADMIN')]
    public function retours(RetourRepository $retourRepository): Response
    {
        $retours = $retourRepository->findAll();

        return $this->render('admin/retours.html.twig', [
            'retours' => $retours,
        ]);
    }

    #[Route('/admin/retour/{id}/valider', name: 'app_admin_retour_valider', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function validerRetour(Retour $retour, EntityManagerInterface $entityManager): Response
    {
        $retour->setEtatModeration(EtatModerationEnum::VALIDE);
        $entityManager->flush();

        $this->addFlash('success', 'Le retour a été validé.');

        return $this->redirectToRoute('app_admin_retours');
    }

    #[Route('/admin/retour/{id}/supprimer', name: 'app_admin_retour_supprimer', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function supprimerRetour(Retour $retour, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($retour);
        $entityManager->flush();

        $this->addFlash('success', 'Le retour a été supprimé.');

        return $this->redirectToRoute('app_admin_retours');
    }

    #[Route('/admin/commentaires', name: 'app_admin_commentaires')]
    #[IsGranted('ROLE_ADMIN')]
    public function commentaires(CommentaireRepository $commentaireRepository): Response
    {
        $commentaires = $commentaireRepository->findAll();

        return $this->render('admin/commentaires.html.twig', [
            'commentaires' => $commentaires,
        ]);
    }

    #[Route('/admin/commentaire/{id}/valider', name: 'app_admin_commentaire_valider', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function validerCommentaire(Commentaire $commentaire, EntityManagerInterface $entityManager): Response
    {
        $commentaire->setEtatModeration(EtatModerationEnum::VALIDE);
        $entityManager->flush();

        $this->addFlash('success', 'Le commentaire a été validé.');

        return $this->redirectToRoute('app_admin_commentaires');
    }

    #[Route('/admin/commentaire/{id}/supprimer', name: 'app_admin_commentaire_supprimer', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function supprimerCommentaire(Commentaire $commentaire, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($commentaire);
        $entityManager->flush();

        $this->addFlash('success', 'Le commentaire a été supprimé.');

        return $this->redirectToRoute('app_admin_commentaires');
    }

    #[Route('/admin/utilisateurs', name: 'app_admin_utilisateurs')]
    #[IsGranted('ROLE_ADMIN')]
    public function utilisateurs(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findAll();

        return $this->render('admin/utilisateurs.html.twig', [
            'utilisateurs' => $utilisateurs,
        ]);
    }

    #[Route('/admin/utilisateur/{id}/supprimer', name: 'app_admin_utilisateur_supprimer', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function supprimerUtilisateur(Utilisateur $utilisateur, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($utilisateur);
        $entityManager->flush();

        $this->addFlash('success', 'L\'utilisateur a été supprimé.');

        return $this->redirectToRoute('app_admin_utilisateurs');
    }
}

