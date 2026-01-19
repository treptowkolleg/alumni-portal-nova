<?php

namespace App\Blog\Controller;

use App\System\Controller\BaseController;
use App\System\Enum\Navigation;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('', name: 'blog_')]
class BlogController extends BaseController
{

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $this->setActiveNav(Navigation::BLOG);
        $this->setMeta("Neuigkeiten");

        return $this->render("blog/blog.index.html.twig");
    }

    #[Route('/blog/{slug}', name: 'show')]
    public function show(): Response
    {
        return $this->render("base.html.twig");
    }

}