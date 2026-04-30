<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/films', name: 'app_movie_list')]
    public function list(): Response
    {
        return $this->render('movie/index.html.twig', [
            // TODO: brancher Movie entity pour les films du catalogue
        ]);
    }

    #[Route('/film/{id}', name: 'app_movie_show')]
    public function show(int $id): Response
    {
        // TODO: créer template show.html.twig
        return $this->render('movie/show.html.twig', [
            // TODO: récupérer le film par ID
        ]);
    }
}
