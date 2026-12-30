<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\FiltreMaterielType;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Form\MaterielType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels', name: 'materiel_')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request, MaterielRepository $repository): Response
    {
        $form = $this->createForm(FiltreMaterielType::class);
        $form->handleRequest($request);

        return $this->render('materiel/index.html.twig', [
            'form' => $form,
            'materiels' => $repository->findByFiltres(
                $form->get('categorie')->getData(),
                $form->get('etat')->getData(),
                $form->get('motCle')->getData(),
            ),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($materiel);
            $em->flush();
            $this->addFlash('success', 'Le matériel a été ajouté.');

            return $this->redirectToRoute('materiel_index');
        }

        return $this->render('form.html.twig', ['form' => $form, 'titre' => 'Ajouter un matériel', 'retour' => 'materiel_index']);
    }

    #[Route('/{id}/modifier', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Pas de persist() : Doctrine suit déjà cet objet, chargé depuis la base
            $em->flush();
            $this->addFlash('success', 'Le matériel a été modifié.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('form.html.twig', ['form' => $form, 'titre' => 'Modifier un matériel', 'retour' => 'materiel_index']);
    }

    #[Route('/{id}/supprimer', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('supprimer'.$materiel->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');

            return $this->redirectToRoute('materiel_index');
        }

        if (!$materiel->getEmprunts()->isEmpty()) {
            $this->addFlash('danger', 'Ce matériel possède des emprunts : il ne peut pas être supprimé.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        $em->remove($materiel);
        $em->flush();
        $this->addFlash('success', 'Le matériel a été supprimé.');

        return $this->redirectToRoute('materiel_index');
    }
    
    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', ['materiel' => $materiel]);
    }
}