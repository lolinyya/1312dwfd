<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'app_test')]
    public function index(): Response
    {
        return $this->render('base.html.twig', [
            'controller_name' => 'TestController',
        ]);
    }
}





//$2y$13$LFG3an6js/7WEnN/loXa4eU3hHk9nfemSyPkbd8.sujbUeT8mJgxy
// $2y$13$Ae3HX4Wvbhtc4J7d3eZYRO8GoK0vjDsJpm2tGpIYzwp7RIfc.PEpe   123