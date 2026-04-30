<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\Showtime;
use App\Repository\MovieRepository;
use App\Repository\ShowtimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function seatSelection(Request $request, MovieRepository $movieRepository, ShowtimeRepository $showtimeRepository): Response
    {
        $movieId = $request->query->getInt('movieId');
        $showtimeId = $request->query->getInt('showtimeId');

        $movie = $movieId > 0 ? $movieRepository->find($movieId) : $movieRepository->findFeatured(1)[0] ?? null;
        $showtime = $showtimeId > 0 ? $showtimeRepository->find($showtimeId) : null;

        if ($movie instanceof Movie && $showtime === null) {
            $showtimes = $showtimeRepository->findUpcomingByMovie($movie, 1);
            $showtime = $showtimes[0] ?? null;
        }

        if (!$movie instanceof Movie) {
            throw $this->createNotFoundException('Film introuvable.');
        }

        if (!$showtime instanceof Showtime) {
            $showtime = $showtimeRepository->findOneBy([], ['startTime' => 'ASC']);
        }

        if (!$showtime instanceof Showtime) {
            throw $this->createNotFoundException('Séance introuvable.');
        }

        $availableSeats = $showtimeRepository->findAvailableSeats($showtime);

        return $this->render('reservation/seat_selection.html.twig', [
            'movie' => $movie,
            'showtime' => $showtime,
            'availableSeats' => $availableSeats,
            'availableSeatCount' => count($availableSeats),
        ]);
    }

    #[Route('/reservation/confirm', name: 'app_reservation_confirm')]
    public function confirm(): Response
    {
        return $this->render('reservation/confirm.html.twig');
    }

    #[Route('/reservation/success', name: 'app_reservation_success')]
    public function success(): Response
    {
        return $this->render('reservation/success.html.twig');
    }

    /**
     * Traite le paiement de la réservation
     * 
     * @param Request $request
     * @return Response
     */
    #[Route('/reservation/pay', name: 'app_reservation_pay', methods: ['POST'])]
    public function pay(Request $request): Response
    {
        // Récupérer les données du formulaire
        $fullName = $request->request->get('fullName');
        $email = $request->request->get('email');
        $cardNumber = $request->request->get('cardNumber');
        $expiry = $request->request->get('expiry');
        $cvv = $request->request->get('cvv');

        // Validation basique des champs requis
        if (!$fullName || !$email || !$cardNumber || !$expiry || !$cvv) {
            $this->addFlash('error', 'Veuillez remplir tous les champs.');
            return $this->redirectToRoute('app_reservation');
        }

        $this->addFlash('ticket', [
            'movieTitle' => (string) $request->request->get('movieTitle', 'Film'),
            'hallName' => (string) $request->request->get('hallName', 'Salle'),
            'showtimeLabel' => (string) $request->request->get('showtimeLabel', ''),
            'seats' => (string) $request->request->get('selectedSeats', ''),
            'total' => (string) $request->request->get('totalAmount', '0,00'),
        ]);

        // TODO: Brancher sur un vrai service de paiement (Stripe, PayPal, etc.)
        // Pour l'instant : simulation de confirmation
        // 
        // Étapes à implémenter :
        // 1. Valider les données de la carte (checksum, format)
        // 2. Créer une transaction en base de données
        // 3. Appeler l'API de paiement externe
        // 4. Gérer les erreurs de paiement
        // 5. Envoyer un email de confirmation

        // Simulation : toujours accepter le paiement
        $this->addFlash('success', 'Paiement traité avec succès ! Votre billet a été envoyé par email.');

        // Rediriger vers la page de confirmation
        return $this->redirectToRoute('app_reservation_success');
    }
}
