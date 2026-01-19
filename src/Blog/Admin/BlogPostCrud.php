<?php

namespace App\Blog\Admin;

use App\Admin\Service\AdminUrl;
use App\Blog\Entity\BlogPost;
use App\Blog\Enum\BlogPostWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\RedirectResponse;

class BlogPostCrud extends AbstractCrudController
{
    private AdminUrl $url;

    public function __construct(AdminUrlGenerator $generator)
    {
        $this->url = new AdminUrl($generator);
    }


    public static function getEntityFqcn(): string
    {
        return BlogPost::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('label','Title');
        yield TextField::new('description','SubTitle')->onlyOnForms();
        yield AssociationField::new('type')->setRequired(true);
        yield AssociationField::new('category')->setRequired(true);
        yield AssociationField::new('user');
        yield TextEditorField::new('content')
            ->setRequired(true)
            ->hideOnIndex()
        ;



        yield ChoiceField::new('workflow')
            ->setChoices(BlogPostWorkflow::cases())
            ->setFormTypeOptions(['class' => BlogPostWorkflow::class])
            ->onlyOnIndex()
        ;

        yield DateField::new('created')->hideOnForm();
        yield DateField::new('updated')->hideOnForm();
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ;
    }

    public function configureActions(Actions $actions): Actions
    {
        $toReviewAction = Action::new('toReview', 'ToReview', 'ti ti-arrow-right')
            ->linkToCrudAction('toReview')
            ->addCssClass('btn btn-sm btn-secondary border border-success')
            ->displayIf(function (BlogPost $blogPost) {
                return $blogPost->canBe(BlogPostWorkflow::REVIEWED);
            });

        if($this->isGranted("ROLE_AUTHOR")) {
            $publishAction = Action::new('publish', 'ToPublish', 'ti ti-check')
                ->linkToCrudAction('publish')
                ->addCssClass('btn btn-sm btn-success')
                ->displayIf(function (BlogPost $blogPost) {
                    return $blogPost->canBe(BlogPostWorkflow::PUBLISHED);
                });
            $actions->add(Crud::PAGE_INDEX, $publishAction);
        }



        $backToDraftAction = Action::new('backToDraft', 'ToDraft', 'ti ti-arrow-left')
            ->linkToCrudAction('backToDraft')
            ->addCssClass('btn btn-sm btn-secondary')
            ->displayIf(function (BlogPost $blogPost) {
                return $blogPost->canBe(BlogPostWorkflow::DRAFT);
            });

        return $actions
            ->add(Crud::PAGE_INDEX, $toReviewAction)
            ->add(Crud::PAGE_INDEX, $backToDraftAction)
            ->update(Crud::PAGE_INDEX, Action::EDIT, function (Action $action) {
                return $action->setIcon('ti ti-pencil');
            })

            ->update(Crud::PAGE_INDEX, Action::DELETE, function (Action $action) {
                return $action->setIcon('ti ti-trash');
            })
            ->update(Crud::PAGE_INDEX, Action::DETAIL, function (Action $action) {
                return $action->setIcon('ti ti-eye');
            })
            ;
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if($entityInstance instanceof BlogPost)
            $entityInstance->setWorkflow(BlogPostWorkflow::DRAFT);
        parent::updateEntity($entityManager, $entityInstance);
    }

    public function toReview(AdminContext $context, EntityManagerInterface $em): RedirectResponse
    {
        $blogPost = $this->getEntityObject($context, $em);

        if ($blogPost->canBe(BlogPostWorkflow::REVIEWED)) {
            $blogPost->setWorkflow(BlogPostWorkflow::REVIEWED);
            $em->persist($blogPost);
            $em->flush();
            $this->addFlash('success', "Freigabe für '{$blogPost}' beantragt.");
        }

        return $this->redirect($this->url->generate(self::class));
    }

    public function publish(AdminContext $context, EntityManagerInterface $em): RedirectResponse
    {
        $blogPost = $this->getEntityObject($context, $em);

        if ($blogPost->canBe(BlogPostWorkflow::PUBLISHED)) {
            $blogPost->setWorkflow(BlogPostWorkflow::PUBLISHED);
            $em->persist($blogPost);
            $em->flush();
            $this->addFlash('success', "'{$blogPost}' veröffentlicht.");
        }

        return $this->redirect($this->url->generate(self::class));
    }

    public function backToDraft(AdminContext $context, EntityManagerInterface $em): RedirectResponse
    {
        $blogPost = $this->getEntityObject($context, $em);

        if ($blogPost->canBe(BlogPostWorkflow::DEFERRED)) {
            $blogPost->setWorkflow(BlogPostWorkflow::DEFERRED);
            $em->persist($blogPost);
            $em->flush();
            $this->addFlash('warning', "'{$blogPost}' zur Überarbeitung zurückgestellt.");
        }

        return $this->redirect($this->url->generate(self::class));
    }

    public function getEntityObject($context, $em): ?BlogPost
    {
        $entityId = $context->getRequest()->query->get('entityId');
        if (!$entityId) {
            throw new \RuntimeException('Keine entityId übergeben.');
        }

        /** @var BlogPost|null $blogPost */
        $blogPost = $em->getRepository(BlogPost::class)->find($entityId);
        if (!$blogPost) {
            throw new \RuntimeException('BlogPost nicht gefunden.');
        }
        return $blogPost;
    }


}