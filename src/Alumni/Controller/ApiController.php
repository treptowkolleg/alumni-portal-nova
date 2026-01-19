<?php

namespace App\Alumni\Controller;

use App\System\Controller\BaseController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

#[Route('/api/alumni', name: 'api_alumni_')]
class ApiController extends BaseController
{

    #[Route('/get', name: 'get', methods: ['post'])]
    public function getAlumni(Security $security, Request $request, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $token = $request->request->get('_csrf_token');

        if (!$csrfTokenManager->isTokenValid(new CsrfToken('api_alumni_get', $token))) {
            return new Response('Ungültiges CSRF-Token', Response::HTTP_FORBIDDEN);
        }

        $login = false;
        if($security->getUser()) $login = true; # return new Response(null, Response::HTTP_FORBIDDEN);

        // Hier dann die Repository-Abfrage nach den gemachten Angaben.

        return $this->render("alumni/block/test.html.twig",[
            'search_query' => $request->request->get('search_query'),
            'school' => $request->request->get('school'),
            'year' => $request->request->get('year'),
            'order_by' => $request->request->get('order_by'),
            'order_direction' => $request->request->get('order_direction'),
            'login' => $login,
        ]);
    }

}