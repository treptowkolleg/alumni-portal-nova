<?php

namespace App\Blog\Repository;

use App\Blog\Entity\BlogPost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<BlogPost>
 */
class BlogPostRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogPost::class);
    }

    public function countByUser(UserInterface $user): array
    {
        return $this->createQueryBuilder("p")
            ->select("p.workflow as workflow, COUNT(p.id) as cnt")
            ->andWhere("p.user = :user")
            ->setParameter(":user", $user)
            ->groupBy("p.workflow")
            ->getQuery()
            ->getResult();
    }

}