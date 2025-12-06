<?php

namespace App\Controller;

use App\Entity\Don;
use App\Form\DonType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DonController extends AbstractController
{
    #[Route('/don/nouveau', name: 'app_don_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $don = new Don();
        $don->setUtilisateur($this->getUser());

        $form = $this->createForm(DonType::class, $don);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($don);
            $entityManager->flush();

            $this->addFlash('success', 'Merci pour votre don !');

            return $this->redirectToRoute('app_home');
        }

        return $this->render('don/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}

