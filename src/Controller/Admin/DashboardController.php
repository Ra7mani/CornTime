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
    public function index(): Response
    {
        return parent::index();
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
        yield MenuItem::linkToCrud('Genres', 'fa fa-tags', \App\Entity\Genre::class);
        yield MenuItem::linkToCrud('Films', 'fa fa-film', \App\Entity\Movie::class);
        yield MenuItem::linkToCrud('Cinémas', 'fa fa-building', \App\Entity\Cinema::class);
        yield MenuItem::linkToCrud('Salles', 'fa fa-door-open', \App\Entity\Hall::class);
        yield MenuItem::linkToCrud('Séances', 'fa fa-clock', \App\Entity\Showtime::class);
        yield MenuItem::section('Réservations');
        yield MenuItem::linkToCrud('Réservations', 'fa fa-ticket', \App\Entity\Reservation::class);
        yield MenuItem::linkToCrud('Sièges', 'fa fa-chair', \App\Entity\Seat::class);
        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkToCrud('Utilisateurs', 'fa fa-users', \App\Entity\User::class);
    }
}