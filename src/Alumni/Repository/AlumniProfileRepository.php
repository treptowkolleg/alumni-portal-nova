<?php

namespace App\Alumni\Repository;

use App\Alumni\Entity\AlumniProfile;
use App\School\Entity\School;
use App\User\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AlumniProfile>
 */
class AlumniProfileRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AlumniProfile::class);
    }

    public function findApplicableOutYears(): array
    {
        $query = $this->createQueryBuilder('p');
        $query
            ->select("DISTINCT p.outYear")
            ->orderBy("p.outYear", "DESC")
        ;

        return $query->getQuery()->getResult();
    }

    /**
     * @return AlumniProfile[]
     */
    public function findByUser(): array
    {
        $query = $this->createQueryBuilder('p');
        $query
            ->addSelect("DISTINCT p.id, u.id as user_id")
            ->join('p.user', 'u')
        ;

        return $query->getQuery()->getResult();
    }

    /**
     * @return AlumniProfile[]
     */
    public function findByFilter(?User $user = null, ?School $school = null, ?int $outYear= null): array
    {
        $query = $this->createQueryBuilder('p');

        $query->andWhere("p.school in :school");
        $query->setParameter("school", $school);

        $query->andWhere("p.outYear = :outYear");
        $query->setParameter("outYear", $outYear);

        return $query->getQuery()->getResult();
    }

}