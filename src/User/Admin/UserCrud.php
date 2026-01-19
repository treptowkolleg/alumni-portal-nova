<?php

namespace App\User\Admin;

use App\User\Entity\User;
use App\User\Enum\DisplayName;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('firstname');
        yield TextField::new('lastname');
        yield EmailField::new('email');

        yield ChoiceField::new('displayName')
            ->setChoices(DisplayName::cases())
            ->setFormTypeOptions(['class' => DisplayName::class]);

        yield AssociationField::new('alumniProfiles')->onlyOnIndex();

        yield TextField::new('currentProfession');
        yield TextField::new('currentCompany');
        yield TextareaField::new('about');
        yield TextField::new('portfolioLink');

        yield BooleanField::new('isActive');
        yield BooleanField::new('isVerified');
        yield BooleanField::new('isBlocked');
        yield BooleanField::new('isDeleted');
    }

}