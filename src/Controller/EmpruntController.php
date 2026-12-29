<?php

namespace App\Controller;

use App\Repository\EmpruntRepository;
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
}