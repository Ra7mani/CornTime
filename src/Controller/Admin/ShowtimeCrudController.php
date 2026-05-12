<?php

namespace App\Controller\Admin;

use App\Entity\Showtime;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;

class ShowtimeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Showtime::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Séance')
            ->setEntityLabelInPlural('Séances')
            ->setSearchFields(['language'])
            ->setDefaultSort(['startTime' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('movie')
                ->setLabel('Film')
                ->setRequired(true),
            AssociationField::new('hall')
                ->setLabel('Salle')
                ->setRequired(true),
            DateTimeField::new('startTime')
                ->setLabel('Début')
                ->setFormat('yyyy-MM-dd HH:mm'),
            DateTimeField::new('endTime')
                ->setLabel('Fin')
                ->setFormat('yyyy-MM-dd HH:mm'),
            NumberField::new('price')
                ->setLabel('Prix')
                ->setNumDecimals(2),
            ChoiceField::new('language')
                ->setLabel('Langue')
                ->setChoices([
                    'VF' => 'VF',
                    'VO' => 'VO',
                    'VOSTFR' => 'VOSTFR',
                ]),
        ];
    }
}