<?php

namespace App\Alumni\Controller;

use App\Alumni\Repository\AlumniProfileRepository;
use App\School\Entity\IpInfo;
use App\School\Repository\SchoolRepository;
use App\System\Controller\BaseController;
use App\System\Enum\Navigation;
use App\User\Repository\UserRepository;
use Doctrine\DBAL\Exception;
use ReflectionException;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/alumni', name: 'alumni_')]
class AlumniController extends BaseController
{

    /**
     * @throws Exception
     * @throws ReflectionException|JsonException
     */
    #[Route('/', name: 'index')]
    public function index(SchoolRepository $schoolRepository, AlumniProfileRepository $profileRepository, UserRepository $userRepository): Response
    {
        $this->setActiveNav(Navigation::ALUMNI);
        $this->setMeta("Alumni finden");

        $ip = $_SERVER['REMOTE_ADDR']; // aktuelle Adresse
        $ip = '212.132.106.57'; // Alumni-Server
        $ip = '95.90.243.199'; // Meine IP
        $ip = '195.200.71.187'; // Bayrisches Landesamt für Breitbandmessung

        $details = $this->json_decode_class(file_get_contents("https://ipinfo.io/{$ip}/json"));

        $schools = $schoolRepository->findNearbySchools($details->getLoc() ?? null);

        $usedSchools = $schoolRepository->findApplicableSchools();
        $usedOutYears = $profileRepository->findApplicableOutYears();

        $profiles = $profileRepository->findAll();

        return $this->render("alumni/alumni.index.html.twig",[
            'city' => $details,
            'schools' => $schools,
            'used_schools' => $usedSchools,
            'used_out_years' => $usedOutYears,
            'profiles' => $profiles
        ]);
    }

    #[Route('/{slug}/show', name: 'show')]
    public function show(): Response
    {
        return $this->render("base.html.twig");
    }

    /**
     * @throws ReflectionException
     * @throws JsonException
     */
    private function json_decode_class(string $json): IpInfo
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        $refClass = new \ReflectionClass(IpInfo::class);
        $obj = new IpInfo();

        foreach ($data as $key => $value) {
            if ($refClass->hasProperty($key)) {
                $prop = $refClass->getProperty($key);
                $prop->setAccessible(true);  // Zugriff auf private/protected erlauben
                $prop->setValue($obj, $value);
            }
        }

        return $obj;
    }

}