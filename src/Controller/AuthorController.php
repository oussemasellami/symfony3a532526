<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{

    private   $authors = array(
        array('id' => 1, 'picture' => '/images/residence1.jpg', 'username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/residence1.jpg', 'username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200),
        array('id' => 3, 'picture' => '/images/residence1.jpg', 'username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
    );
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }

    #[Route('/listauthors', name: 'app_listauthors')]
    public function listauthors(): Response
    {


        return $this->render('author/listauthors.html.twig', [
            'listauthors' => $this->authors,
        ]);
    }
    //zaineb sghair 
    //sirine nagra
    // mohamed amine maghrebi 
    // mohamed baha hamdi
    // mootaz bellah
    

    #[Route('/detailsauthor/{id}', name: 'app_detailsauthor')]
    public function detailsauthor($id): Response
    {
        $detail = null;
        // var_dump($id) . die();
        foreach ($this->authors as $a) {
            if ($a['id'] == $id) {
                $detail = $a;
            }
        }
        return $this->render('author/detailsauthor.html.twig', [
            'controller_name' => 'AuthorController',
            'detail' => $detail
        ]);
    }
}