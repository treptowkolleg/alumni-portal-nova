<?php

namespace App\School\Admin;

use App\School\Entity\University;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class UniversityCrud extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return University::class;
    }

}