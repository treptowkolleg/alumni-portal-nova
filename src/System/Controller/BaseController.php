<?php

namespace App\System\Controller;

use App\System\Enum\Navigation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Twig\Environment;

class BaseController extends AbstractController
{
    public function __construct(private Environment $twig)
    {
    }

    protected function setMeta(string $title, array $meta = []): void
    {
        $defaultMeta = [
            'title'       => $title,
            'description' => '',
            'keywords'    => '',
        ];

        $metaData = array_merge($defaultMeta, $meta);
        $this->twig->addGlobal('meta', $metaData);
    }

    protected function setActiveNav(Navigation $navItem): void
    {
        $this->twig->addGlobal('active_nav', $navItem->value);
    }

}