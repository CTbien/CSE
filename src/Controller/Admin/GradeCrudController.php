<?php

namespace App\Controller\Admin;

use App\Entity\Grade;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

class GradeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Grade::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('name', 'Nom du grade'),
            ChoiceField::new('category', 'Catégorie')->setChoices([
                'Administration' => Grade::CATEGORY_ADMINISTRATION,
                'Entraîneur' => Grade::CATEGORY_ENTRAINEUR,
                'Adhérent' => Grade::CATEGORY_ADHERENT,
            ]),
            TextareaField::new('description', 'Description')->hideOnIndex(),
        ];
    }
}
