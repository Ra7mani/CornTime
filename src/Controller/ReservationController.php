<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Entity\Showtime;
use App\Entity\Reservation;
use App\Repository\MovieRepository;
use App\Repository\ShowtimeRepository;
use App\Repository\ReservationRepository;
use App\Repository\SeatRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;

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

    #[Route('/reservation/my-reservations', name: 'app_my_reservations')]
    #[IsGranted('ROLE_USER')]
    public function myReservations(ReservationRepository $reservationRepository): Response
    {
        $user = $this->getUser();
        $upcomingReservations = $reservationRepository->findUpcomingByUser($user);
        $pastReservations = $reservationRepository->findPastByUser($user);
        $cancelledReservations = $reservationRepository->findCancelledByUser($user);

        return $this->render('reservation/my_reservations.html.twig', [
            'upcomingReservations' => $upcomingReservations,
            'pastReservations' => $pastReservations,
            'cancelledReservations' => $cancelledReservations,
        ]);
    }

    #[Route('/reservation/cancel/{id}', name: 'app_reservation_cancel', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function cancel(Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $reservation->setStatus('cancelled');
        $entityManager->flush();

        $this->addFlash('success', 'Réservation annulée avec succès.');
        return $this->redirectToRoute('app_my_reservations');
    }

    /**
     * Traite le paiement de la réservation
     * 
     * @param Request $request
     * @param EntityManagerInterface $entityManager
     * @param ShowtimeRepository $showtimeRepository
     * @param SeatRepository $seatRepository
     * @return Response
     */
    #[Route('/reservation/pay', name: 'app_reservation_pay', methods: ['POST'])]
    public function pay(
        Request $request,
        EntityManagerInterface $entityManager,
        ShowtimeRepository $showtimeRepository,
        SeatRepository $seatRepository
    ): Response
    {
        // Récupérer l'utilisateur actuel - rediriger s'il n'est pas connecté
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('error', 'Vous devez être connecté pour réserver.');
            return $this->redirectToRoute('app_login');
        }

        try {
            // Récupérer les données du formulaire
            $showtimeId = (int) $request->request->get('showtimeId', 0);
            $fullName = (string) $request->request->get('fullName', '');
            $email = (string) $request->request->get('email', '');
            $selectedSeatsStr = (string) $request->request->get('selectedSeats', '');
            $totalAmount = (string) $request->request->get('totalAmount', '0,00');

            // Validation basique des champs requis
            if (!$fullName || !$email || !$showtimeId || !$selectedSeatsStr) {
                $this->addFlash('error', 'Données de réservation incomplètes. fullName=' . $fullName . ', email=' . $email . ', showtimeId=' . $showtimeId . ', seats=' . $selectedSeatsStr);
                return $this->redirectToRoute('app_reservation');
            }

            // Récupérer la séance
            $showtime = $showtimeRepository->find($showtimeId);
            if (!$showtime instanceof Showtime) {
                $this->addFlash('error', 'Séance introuvable (ID: ' . $showtimeId . ').');
                return $this->redirectToRoute('app_reservation');
            }

            // Vérifier que la séance n'est pas déjà commencée
            if ($showtime->getStartTime()->getTimestamp() <= time()) {
                $this->addFlash('error', 'Cette séance a déjà commencé. Veuillez choisir une autre séance.');
                return $this->redirectToRoute('app_reservation', ['movieId' => $showtime->getMovie()->getId()]);
            }

            // Parser les sièges sélectionnés (format: "J-1, J-2, K-3")
            $seatLabels = array_map('trim', explode(',', $selectedSeatsStr));
            
            // Générer un code de réservation unique
            $bookingCode = $this->generateBookingCode();

            // Convertir le total (format "20,50") en float
            $totalFloat = (float) str_replace(',', '.', $totalAmount);

            // Créer une réservation pour chaque siège sélectionné
            foreach ($seatLabels as $label) {
                // Parser le label du siège (format: "J-1")
                $parts = explode('-', $label);
                if (count($parts) !== 2) {
                    throw new \Exception("Format de siège invalide: $label");
                }
                
                [$rowLabel, $seatNumber] = $parts;
                $seatNumber = (int) trim($seatNumber);
                $rowLabel = trim($rowLabel);

                // Chercher le siège en base de données
                $seat = $seatRepository->findByRowAndNumber($rowLabel, $seatNumber, $showtime->getHall());
                
                if (!$seat) {
                    throw new \Exception("Siège $label introuvable.");
                }

                // Vérifier que le siège n'est pas déjà réservé pour cette séance
                $existingReservation = $entityManager->getRepository(Reservation::class)->findOneBy([
                    'seat' => $seat,
                    'showtime' => $showtime,
                ]);
                if ($existingReservation) {
                    throw new \Exception("Le siège $label est déjà réservé pour cette séance.");
                }

                // Créer la réservation
                $reservation = new Reservation();
                $reservation->setBookingCode($bookingCode);
                $reservation->setFullName($fullName);
                $reservation->setEmail($email);
                $reservation->setShowtime($showtime);
                $reservation->setSeat($seat);
                $reservation->setUser($user);
                $reservation->setTotalPrice($totalFloat / count($seatLabels)); // Diviser le prix entre les sièges
                $reservation->setStatus('confirmed');
                $reservation->setPaymentMethod('card');

                $entityManager->persist($reservation);
            }

            // Sauvegarder les réservations en base de données
            $entityManager->flush();

            // Envoyer les données de réservation via flash
            $this->addFlash('ticket', [
                'movieTitle' => (string) $request->request->get('movieTitle', 'Film'),
                'hallName' => (string) $request->request->get('hallName', 'Salle'),
                'showtimeLabel' => (string) $request->request->get('showtimeLabel', ''),
                'seats' => $selectedSeatsStr,
                'total' => $totalAmount,
                'bookingCode' => $bookingCode,
            ]);

            $this->addFlash('success', 'Réservation confirmée ! Votre code de réservation est : ' . $bookingCode);

            // Rediriger vers la page de confirmation
            return $this->redirectToRoute('app_reservation_success');

        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de la réservation : ' . $e->getMessage());
            return $this->redirectToRoute('app_reservation');
        }
    }

    /**
     * Génère un code de réservation unique
     */
    private function generateBookingCode(): string
    {
        return 'BK' . strtoupper(uniqid()) . rand(1000, 9999);
    }
}
