<?php

namespace App\Controller;

use App\Repository\JeuRepository;
use App\Repository\SoireeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class SoireeController extends AbstractController
{
    #[Route('/soiree', name: 'app_soiree')]
    public function index(SoireeRepository $soireeRepository, JeuRepository $jeuRepository): Response
    {
        $soirees = $soireeRepository->findAll();
        $jeux = $jeuRepository->findAll();

        return $this->render('soiree/index.html.twig', [
            'jeux' => $jeux,
            'soirees' => $soirees,
        ]);
    }

}












?>