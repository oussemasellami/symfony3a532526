<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(): Response
    {
        return $this->render('product/product.html.twig', [
            'controller_name' => 'ProductController',
        ]);
    }

    #[Route('/add', name: 'app_add')]
    public function add(): Response
    {
        $name="bonjour 3a53";
        
        return $this->render('product/add.html.twig', [
            'username' => $name,
        ]);
    }

    #[Route('/redirect', name: 'app_product')]
    public function redi(): Response
    {
        return $this->redirectToRoute('app_add');
        return $this->redirect('127.0.0.1:8000/add');
    }


    #[Route('/showjson', name: 'app_showjson')]
    public function showjson(): Response
    {
        return new JsonResponse(["name" => "ali"]);
    }
}