<?php

namespace App\Controller;

use App\Repository\EmpruntRepository;
use App\Entity\Emprunt;
use App\Form\EmpruntType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunts', name: 'emprunt_')]
final class EmpruntController extends AbstractController
{
    #[Route('/retards', name: 'retards', methods: ['GET'])]
    public function retards(EmpruntRepository $repository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $repository->findRetards(),
        ]);
    }

        #[Route('', name: 'index', methods: ['GET'])]
    public function index(EmpruntRepository $repository): Response
    {
        return $this->render('emprunt/index.html.twig', [
            'emprunts' => $repository->findBy([], ['dateEmprunt' => 'DESC']),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $emprunt = new Emprunt();
        $emprunt->setDateEmprunt(new \DateTimeImmutable('today'));
        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        // isValid() déclenche aussi verifierDisponibilite()
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunt);
            $em->flush();
            $this->addFlash('success', 'L\'emprunt a été enregistré.');

            return $this->redirectToRoute('emprunt_index');
        }

        return $this->render('form.html.twig', ['form' => $form, 'titre' => 'Enregistrer un emprunt', 'retour' => 'emprunt_index']);
    }

    #[Route('/{id}/retour', name: 'retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function retour(Request $request, Emprunt $emprunt, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('retour'.$emprunt->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');
        } elseif ($emprunt->estRendu()) {
            $this->addFlash('warning', 'Ce matériel a déjà été rendu.');
        } else {
            $emprunt->setDateRetour(new \DateTimeImmutable('today'));
            $em->flush();
            $this->addFlash('success', 'Le retour a été enregistré.');
        }

        return $this->redirectToRoute('emprunt_index');
    }
}