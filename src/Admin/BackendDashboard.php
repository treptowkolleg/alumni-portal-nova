<?php

namespace App\Admin;

use App\Admin\Service\AdminUrl;
use App\Alumni\Entity\AlumniProfile;
use App\Blog\Admin\BlogPostCrud;
use App\Blog\Entity\BlogCategory;
use App\Blog\Entity\BlogPost;
use App\Blog\Entity\BlogType;
use App\School\Entity\School;
use App\School\Entity\SchoolSubject;
use App\School\Entity\University;
use App\User\Admin\UserCrud;
use App\User\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;

use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class BackendDashboard extends AbstractDashboardController
{
    private ManagerRegistry $registry;
    private AdminUrl $url;

    public function __construct(
        ManagerRegistry $registry,
        AdminUrlGenerator $generator
    )
    {
        $this->registry = $registry;
        $this->url = new AdminUrl($generator);
    }

    public function index(): Response
    {
        $users = $this->registry->getRepository(User::class)->findAll();
        $alumni = $this->registry->getRepository(AlumniProfile::class)->findAll();
        $schools = $this->registry->getRepository(School::class)->findAll();
        $unis = $this->registry->getRepository(University::class)->findAll();

        $userIndex = $this->url->generate(UserCrud::class);
        $userCreate = $this->url->generate(UserCrud::class,Action::NEW);
        $blogCreate = $this->url->generate(BlogPostCrud::class,Action::NEW);

        return $this->render('admin/dashboard.html.twig', [
            'users' => count($users),
            'user_index' => $userIndex,
            'user_create' => $userCreate,
            'blog_new' => $blogCreate,
            'alumni' => count($alumni),
            'schools' => count($schools),
            'unis' => count($unis),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<div class="d-flex align-items-end"><img src="/favicon.svg" height="20" class="me-2" alt="Alumni Portal Logo"><div style="line-height: 1.1">Administration</div></div> ')
            ->setFaviconPath('favicon.svg')
            ;
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addWebpackEncoreEntry('admin-app')
            ;
    }

    public function configureActions(): Actions
    {
        return parent::configureActions()
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }


    public function configureMenuItems(): iterable
    {

        yield MenuItem::linkToRoute('Website','ti ti-world-www','blog_index');
        yield MenuItem::linkToDashboard('Übersicht','ti ti-home');
        yield MenuItem::linkToRoute('Beitragsübersicht','ti ti-article','admin_blog_index');

        if($this->isGranted("ROLE_ADMIN")) {
            yield MenuItem::section('Redaktion','ti ti-page');
            yield MenuItem::linkToCrud('BlogPosts','ti ti-article',BlogPost::class);
            yield MenuItem::linkToCrud('BlogTypes','ti ti-category',BlogType::class);
            yield MenuItem::linkToCrud('BlogCategories','ti ti-category',BlogCategory::class);
        }

        yield MenuItem::section('Alumni','ti ti-users');
        yield MenuItem::linkToCrud('Users','ti ti-users',User::class);
        yield MenuItem::linkToCrud('AlumniProfiles','ti ti-user',AlumniProfile::class);

        yield MenuItem::section('Schools','ti ti-school');
        yield MenuItem::linkToCrud('Schools','ti ti-building',School::class);
        yield MenuItem::linkToCrud('Universities','ti ti-building',University::class);
        yield MenuItem::linkToCrud('Subjects','ti ti-category',SchoolSubject::class);

        yield MenuItem::section('Newsletters','ti ti-pdf');

    }

}