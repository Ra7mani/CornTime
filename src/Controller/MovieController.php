<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Repository\GenreRepository;
use App\Repository\MovieRepository;
use App\Repository\ShowtimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/films', name: 'app_movie_list')]
    public function list(MovieRepository $movieRepository, GenreRepository $genreRepository): Response
    {
        $movies = $movieRepository->findBy([], ['createdAt' => 'DESC']);
        $genres = $genreRepository->findBy([], ['name' => 'ASC']);

        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
            'genres' => $genres,
        ]);
    }

    #[Route('/film/{id}', name: 'app_movie_show')]
    public function show(Movie $movie, ShowtimeRepository $showtimeRepository): Response
    {
        $showtimes = $showtimeRepository->findUpcomingByMovie($movie);

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
            'showtimes' => $showtimes,
        ]);
    }
}
