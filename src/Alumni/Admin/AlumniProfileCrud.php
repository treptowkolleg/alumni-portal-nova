<?php

namespace App\Alumni\Admin;

use App\Alumni\Entity\AlumniProfile;
use App\Alumni\Enum\NetworkState;
use App\Alumni\Enum\ProfileType;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class AlumniProfileCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return AlumniProfile::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield AssociationField::new('user')->autocomplete();
        yield TextField::new('nickname');

        yield ChoiceField::new('type')
            ->setChoices(ProfileType::cases())
            ->setFormTypeOptions(['class' => ProfileType::class]);

        yield ChoiceField::new('networkState')
            ->setChoices(NetworkState::cases())
            ->setFormTypeOptions(['class' => NetworkState::class]);

        yield AssociationField::new('school')->autocomplete();

        yield AssociationField::new('university')->autocomplete();
        yield TextField::new('studium');

        yield IntegerField::new('inYear');
        yield IntegerField::new('outYear')->setRequired(true);

        yield AssociationField::new('advancedCourses');
        yield AssociationField::new('favoriteSubjects');

        yield TextareaField::new('about');
    }

}