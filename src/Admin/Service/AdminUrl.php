<?php

namespace App\Admin\Service;

use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;

class AdminUrl
{
    private AdminUrlGeneratorInterface $urlGenerator;

    public function __construct(AdminUrlGeneratorInterface $urlGenerator)
    {
        $this->urlGenerator = $urlGenerator;
    }

    public function generate($crudControllerFqcn, $action = 'index'): string
    {
        return $this->urlGenerator
            ->setController($crudControllerFqcn)
            ->setAction($action)
            ->generateUrl();
    }

}