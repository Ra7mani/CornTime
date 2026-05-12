<?php

namespace App\Controller\Admin;

use App\Controller\Admin\CinemaCrudController;
use App\Controller\Admin\GenreCrudController;
use App\Controller\Admin\HallCrudController;
use App\Controller\Admin\MovieCrudController;
use App\Controller\Admin\ReservationCrudController;
use App\Controller\Admin\SeatCrudController;
use App\Controller\Admin\ShowtimeCrudController;
use App\Controller\Admin\UserCrudController;
use App\Repository\CinemaRepository;
use App\Repository\GenreRepository;
use App\Repository\HallRepository;
use App\Repository\MovieRepository;
use App\Repository\ReservationRepository;
use App\Repository\SeatRepository;
use App\Repository\ShowtimeRepository;
use App\Repository\UserRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly MovieRepository $movieRepository,
        private readonly ReservationRepository $reservationRepository,
        private readonly UserRepository $userRepository,
        private readonly ShowtimeRepository $showtimeRepository,
        private readonly CinemaRepository $cinemaRepository,
        private readonly HallRepository $hallRepository,
        private readonly SeatRepository $seatRepository,
        private readonly GenreRepository $genreRepository,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'movieCount' => $this->movieRepository->count([]),
            'reservationCount' => $this->reservationRepository->count([]),
            'userCount' => $this->userRepository->count([]),
            'showtimeCount' => $this->showtimeRepository->count([]),
            'cinemaCount' => $this->cinemaRepository->count([]),
            'hallCount' => $this->hallRepository->count([]),
            'seatCount' => $this->seatRepository->count([]),
            'genreCount' => $this->genreRepository->count([]),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('CornTime Admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::section('Catalogue');
        yield MenuItem::linkTo(GenreCrudController::class, 'Genres', 'fa fa-tags');
        yield MenuItem::linkTo(MovieCrudController::class, 'Films', 'fa fa-film');
        yield MenuItem::linkTo(CinemaCrudController::class, 'Cinémas', 'fa fa-building');
        yield MenuItem::linkTo(HallCrudController::class, 'Salles', 'fa fa-door-open');
        yield MenuItem::linkTo(ShowtimeCrudController::class, 'Séances', 'fa fa-clock');
        yield MenuItem::section('Réservations');
        yield MenuItem::linkTo(ReservationCrudController::class, 'Réservations', 'fa fa-ticket');
        yield MenuItem::linkTo(SeatCrudController::class, 'Sièges', 'fa fa-chair');
        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-users');
    }
}