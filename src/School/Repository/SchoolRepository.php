<?php

namespace App\School\Repository;

use App\School\Entity\School;
use App\User\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<School>
 */
class SchoolRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, School::class);
    }

    /**
     * @throws Exception
     */
    public function findNearbySchools(?string $geo, int $limit = 5): array
    {
        if(!$geo) return [];
        $conn = $this->getEntityManager()->getConnection();

        // Lat/Lon aus Eingabe der Postleitzahl (GeoLocation-Object) trennen
        [$lat, $lon] = explode(',', $geo);


        $sql = "
        SELECT s.id, s.title, p.plz, p.state, p.county, p.geo2d,
               (6371 * acos(
                    cos(radians(:lat)) * cos(radians(s.lat)) *
                    cos(radians(s.lon) - radians(:lon)) +
                    sin(radians(:lat)) * sin(radians(s.lat))
               )) AS distance
        FROM school s
        JOIN geo_location p ON s.location_id = p.id
        ORDER BY distance ASC
        LIMIT ".$limit;

        return $conn->executeQuery($sql, [
            'lat' => (float) $lat,
            'lon' => (float) $lon,
        ])->fetchAllAssociative();
    }

    /**
     * @return School[]
     */
    public function findApplicableSchools(): array
    {
        $query = $this->createQueryBuilder("s");

        $query
            ->join("s.alumniProfiles", "p")
        ;
        return $query->getQuery()->getResult();
    }

}