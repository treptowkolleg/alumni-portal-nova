<?php

namespace App\Blog\Admin;

use App\Blog\Entity\BlogCategory;
use App\Blog\Enum\BlogPostWorkflow;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BlogCategoryCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return BlogCategory::class;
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