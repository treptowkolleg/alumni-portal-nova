<?php

namespace App\School\Admin;

use App\School\Entity\GeoLocation;
use App\School\Entity\School;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class GeoLocationCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return GeoLocation::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('plz');
        yield TextField::new('state');
        yield TextField::new('county');
        yield TextField::new('geo2d');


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