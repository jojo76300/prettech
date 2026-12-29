<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels', name: 'materiel_')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => $this->getMateriels(),
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        $materiel = $this->getMateriels()[$id]
            ?? throw $this->createNotFoundException('Ce matériel n\'existe pas.');

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    // Données fictives, remplacées par la base au jalon 3
    private function getMateriels(): array
    {
        return [
            1 => ['id' => 1, 'reference' => 'PC-001', 'nom' => 'Dell Latitude 5540', 'etat' => 'en_service', 'categorie' => ['libelle' => 'Ordinateurs portables']],
            2 => ['id' => 2, 'reference' => 'PC-002', 'nom' => 'Lenovo ThinkPad E14', 'etat' => 'en_reparation', 'categorie' => ['libelle' => 'Ordinateurs portables']],
            3 => ['id' => 3, 'reference' => 'CAM-001', 'nom' => 'Canon EOS R50', 'etat' => 'en_service', 'categorie' => ['libelle' => 'Caméras']],
            4 => ['id' => 4, 'reference' => 'VID-001', 'nom' => 'Epson EB-W51', 'etat' => 'hors_service', 'categorie' => ['libelle' => 'Vidéoprojecteurs']],
            5 => ['id' => 5, 'reference' => 'RES-001', 'nom' => 'Kit réseau Cisco', 'etat' => 'en_service', 'categorie' => ['libelle' => 'Kits réseau']],
        ];
    }
}