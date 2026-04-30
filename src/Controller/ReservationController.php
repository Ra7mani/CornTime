<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function seatSelection(): Response
    {
        return $this->render('reservation/seat_selection.html.twig', [
            // TODO: brancher Movie + Showtime + disponibilité des sièges
        ]);
    }

    #[Route('/reservation/confirm', name: 'app_reservation_confirm')]
    public function confirm(): Response
    {
        // TODO: créer template confirm.html.twig
        return $this->render('reservation/confirm.html.twig');
    }

    #[Route('/reservation/success', name: 'app_reservation_success')]
    public function success(): Response
    {
        // TODO: créer template success.html.twig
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
