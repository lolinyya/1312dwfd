<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController extends AbstractController
{
    #[Route('/hello', name: 'app_hello')]
    public function index(): Response
    {   /** @var User $user */
        $user = $this->getUser();

        if($user){
             return $this->render('hello/index.html.twig', [
            'firstName' => $user-> getFirstName(),
            'firstLast' => $user-> getLastName(),
        ]);
        }
        else{
        return $this -> redirectToRoute('app_login');
        }
    }
}
