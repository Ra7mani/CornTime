<?php

namespace App\Controller\Admin;

use App\Entity\Reservation;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ReservationCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Reservation::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Réservation')
            ->setEntityLabelInPlural('Réservations')
            ->setSearchFields(['bookingCode', 'email', 'fullName'])
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('bookingCode')
                ->setLabel('Code de réservation')
                ->setHelp('Code unique de réservation'),
            ChoiceField::new('status')
                ->setLabel('Statut')
                ->setChoices([
                    'Confirmée' => 'confirmed',
                    'En attente' => 'pending',
                    'Annulée' => 'cancelled',
                    'Complétée' => 'completed',
                ]),
            TextField::new('fullName')
                ->setLabel('Nom complet'),
            EmailField::new('email')
                ->setLabel('Adresse email'),
            ChoiceField::new('paymentMethod')
                ->setLabel('Méthode de paiement')
                ->setChoices([
                    'Carte bancaire' => 'card',
                    'Virement' => 'transfer',
                    'Espèces' => 'cash',
                ])
                ->hideOnIndex(),
            MoneyField::new('totalPrice')
                ->setLabel('Prix total')
                ->setCurrency('EUR')
                ->setStoredAsCents(false),
            AssociationField::new('showtime')
                ->setLabel('Séance'),
            AssociationField::new('seat')
                ->setLabel('Siège'),
            AssociationField::new('user')
                ->setLabel('Utilisateur')
                ->hideOnIndex(),
            DateTimeField::new('createdAt')
                ->setLabel('Créée le')
                ->hideOnForm()
                ->setFormat('yyyy-MM-dd HH:mm'),
        ];
    }
}