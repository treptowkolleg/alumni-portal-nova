<?php

namespace App\School\Controller;


use App\School\Entity\GeoLocation;
use App\School\Repository\SchoolRepository;
use Doctrine\DBAL\Exception;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/school', name: 'api_school_')]
class ApiController extends AbstractController
{
    /**
     * @throws Exception
     */
    #[Route('/api/school/plz', name: 'find_by_plz', methods: ['post'])]
    public function getSchoolsByPostalCode(Request $request, ManagerRegistry $managerRegistry, SchoolRepository $schoolRepository): Response
    {
        $plz = $request->request->get("plz") ?? null;

        $plzObject = $managerRegistry->getRepository(GeoLocation::class)->findOneBy(['plz' => $plz]);
        if (!$plzObject) return $this->render("school/ux/school_list.html.twig", [
        'schools' => []
    ]);

        $schools = $schoolRepository->findNearbySchools($plzObject->getGeo2d());

        return $this->render("school/ux/school_list.html.twig", [
            'schools' => $schools
        ]);
    }

}