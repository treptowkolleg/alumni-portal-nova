<?php

namespace App\Blog\Admin;

use App\Admin\Service\AdminUrl;
use App\Blog\Entity\BlogPost;
use App\Blog\Enum\BlogPostWorkflow;
use App\Blog\Repository\BlogPostRepository;
use Doctrine\Persistence\ManagerRegistry;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin/blog', routeName: 'admin_blog_index')]
class BlogDashboard extends AbstractDashboardController
{

    private ManagerRegistry $registry;
    private BlogPostRepository $postRepository;
    private AdminUrl $url;

    public function __construct(
        ManagerRegistry $registry,
        BlogPostRepository $postRepository,
        AdminUrlGenerator $generator
    )
    {
        $this->registry = $registry;
        $this->postRepository = $postRepository;
        $this->url = new AdminUrl($generator);
    }

    public function index(): Response
    {
        $blogPosts = $this->registry->getRepository(BlogPost::class)->findBy(['workflow' => BlogPostWorkflow::DEFERRED, 'user' => $this->getUser()]);
        $blogCounts = $this->postRepository->countByUser( $this->getUser());

        $blogCountsAll = [
            BlogPostWorkflow::DRAFT->value => 0,
            BlogPostWorkflow::REVIEWED->value => 0,
            BlogPostWorkflow::PUBLISHED->value => 0,
        ];

        foreach($blogCounts as $row) {
            $blogCountsAll[$row['workflow']->value] = $row['cnt'];
        }

        unset($blogCountsAll[BlogPostWorkflow::DEFERRED->value]);


        return $this->render('admin/blog/index.html.twig', [
            'posts' => $blogPosts,
            'counts' => $blogCountsAll,
            'blog_new' => $this->url->generate(BlogPostCrud::class,Action::NEW),
            'blog_index' => $this->url->generate(BlogPostCrud::class,Action::INDEX),
        ]);
    }

}