<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Form\EmprunteurType;
use App\Repository\EmprunteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunteurs', name: 'emprunteur_')]
final class EmprunteurController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(EmprunteurRepository $repository): Response
    {
        return $this->render('emprunteur/index.html.twig', [
            'emprunteurs' => $repository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $emprunteur = new Emprunteur();
        $form = $this->createForm(EmprunteurType::class, $emprunteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunteur);
            $em->flush();
            $this->addFlash('success', 'L\'emprunteur a été ajouté.');

            return $this->redirectToRoute('emprunteur_index');
        }

        return $this->render('form.html.twig', ['form' => $form, 'titre' => 'Ajouter un emprunteur', 'retour' => 'emprunteur_index']);
    }
}