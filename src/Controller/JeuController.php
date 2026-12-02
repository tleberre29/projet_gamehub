<?php

namespace App\Controller;

use App\Repository\JeuRepository;
use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class JeuController extends AbstractController
{
    #[Route('/jeu', name: 'app_jeu')]
    public function index(JeuRepository $jeuRepository, CategorieRepository $categorieRepository): Response
    {
        // récuperer toutes les oeuvres de la bdd
        $jeux = $jeuRepository->findAll();
        $categories = $categorieRepository->findAll();

        return $this->render('jeu/index.html.twig', [
            'jeux' => $jeux,
            'categories' => $categories,
        ]);
    }

}












?>