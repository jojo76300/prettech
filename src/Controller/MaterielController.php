<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\FiltreMaterielType;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', ['materiel' => $materiel]);
    }
}