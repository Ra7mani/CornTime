<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCrudController extends AbstractCrudController
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')
            ->setEntityLabelInPlural('Utilisateurs')
            ->setSearchFields(['email', 'firstName', 'lastName', 'phone'])
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        $fields = [
            EmailField::new('email')
                ->setLabel('Adresse email')
                ->setHelp('Email unique de l\'utilisateur'),
            TextField::new('firstName')
                ->setLabel('Prénom'),
            TextField::new('lastName')
                ->setLabel('Nom'),
            TextField::new('phone')
                ->setLabel('Téléphone')
                ->hideOnIndex(),
            ChoiceField::new('roles')
                ->setLabel('Rôles')
                ->allowMultipleChoices()
                ->setChoices([
                    'Utilisateur' => 'ROLE_USER',
                    'Administrateur' => 'ROLE_ADMIN',
                ]),
            DateTimeField::new('createdAt')
                ->setLabel('Créé le')
                ->hideOnForm()
                ->setFormat('yyyy-MM-dd HH:mm'),
        ];

        if ($pageName === Crud::PAGE_NEW || $pageName === Crud::PAGE_EDIT) {
            $passwordField = TextField::new('password')
                ->setLabel('Mot de passe')
                ->setFormType(PasswordType::class)
                ->setHelp('Entrez un nouveau mot de passe pour le changer')
                ->hideOnIndex();

            if ($pageName === Crud::PAGE_EDIT) {
                $passwordField->setRequired(false)
                    ->setHelp('Laissez vide pour conserver le mot de passe actuel');
            } else {
                $passwordField->setRequired(true);
            }

            array_splice($fields, 4, 0, [$passwordField]);
        }

        return $fields;
    }

    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof User && $entityInstance->getPassword()) {
            $entityInstance->setPassword(
                $this->passwordHasher->hashPassword($entityInstance, $entityInstance->getPassword())
            );
        }
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $plainPassword = $entityInstance->getPassword();
            // Only hash if password looks like plaintext (not already hashed)
            if ($plainPassword && !str_starts_with($plainPassword, '$2y$') && !str_starts_with($plainPassword, '$argon2')) {
                $entityInstance->setPassword(
                    $this->passwordHasher->hashPassword($entityInstance, $plainPassword)
                );
            }
        }
        parent::updateEntity($entityManager, $entityInstance);
    }
}