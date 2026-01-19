<?php

namespace App\Blog\Admin;

use App\Blog\Entity\BlogType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BlogTypeCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return BlogType::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('label');
        yield TextField::new('slug')->onlyOnIndex();
        yield TextField::new('description');
        yield AssociationField::new('posts')->onlyOnIndex();

        yield DateTimeField::new('updated')->hideOnForm();
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ;
    }

}