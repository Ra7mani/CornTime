<?php

namespace App\Controller\Admin;

use App\Entity\Movie;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

class MovieCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Movie::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Film')
            ->setEntityLabelInPlural('Films')
            ->setSearchFields(['title', 'slug', 'synopsis'])
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title')
                ->setLabel('Titre')
                ->setHelp('Le titre du film'),
            TextField::new('slug')
                ->setLabel('Slug')
                ->setHelp('URL-friendly identifier (généré automatiquement si vide)')
                ->hideOnIndex(),
            AssociationField::new('genre')
                ->setLabel('Genre')
                ->setRequired(true),
            IntegerField::new('duration')
                ->setLabel('Durée (minutes)')
                ->setHelp('Durée du film en minutes'),
            NumberField::new('rating')
                ->setLabel('Note')
                ->setNumDecimals(1)
                ->setHelp('Note de 0 à 10'),
            UrlField::new('posterUrl')
                ->setLabel('URL Affiche')
                ->hideOnIndex(),
            UrlField::new('bannerUrl')
                ->setLabel('URL Bannière')
                ->hideOnIndex(),
            DateField::new('releaseDate')
                ->setLabel('Date de sortie')
                ->setFormat('yyyy-MM-dd'),
            BooleanField::new('isFeatured')
                ->setLabel('Film à l\'affiche'),
            ChoiceField::new('badge')
                ->setLabel('Badge')
                ->setChoices([
                    'Aucun' => null,
                    'Nouveau' => 'new',
                    'À succès' => 'hit',
                    'Bientôt' => 'coming_soon',
                ])
                ->hideOnIndex(),
            TextareaField::new('synopsis')
                ->setLabel('Synopsis')
                ->hideOnIndex(),
            DateTimeField::new('createdAt')
                ->setLabel('Créé le')
                ->hideOnForm()
                ->setFormat('yyyy-MM-dd HH:mm'),
        ];
    }
}