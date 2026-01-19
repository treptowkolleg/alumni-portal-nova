<?php

namespace App\School\Admin;

use App\School\Entity\SchoolSubject;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SchoolSubjectCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return SchoolSubject::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('label');
        yield TextField::new('slug')->onlyOnIndex();
        yield DateTimeField::new('created')->onlyOnIndex();
        yield DateTimeField::new('updated')->onlyOnIndex();
    }

}