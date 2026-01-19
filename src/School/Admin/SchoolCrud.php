<?php

namespace App\School\Admin;

use App\School\Entity\School;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SchoolCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return School::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('title');
        yield TextField::new('plz', 'PLZ (alt)')->onlyOnForms();
        yield TextField::new('location.state')->onlyOnIndex();
        yield TextField::new('location.county')->onlyOnIndex();
        yield AssociationField::new('location')->autocomplete()->setRequired(true);
        yield TextField::new('city', 'Stadt (alt)')->onlyOnForms();
        yield AssociationField::new('cityLocation')->autocomplete()->setRequired(true);



        yield DateField::new('created')->hideOnForm();
        yield DateField::new('updated')->hideOnForm();
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ;
    }

}