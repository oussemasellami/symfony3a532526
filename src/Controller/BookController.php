<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }

    #[Route('/showbook', name: 'app_showbook')]
    public function showbook(BookRepository $bookrep): Response
    {

        $a = $bookrep->findAll();
        return $this->render('book/showbook.html.twig', [
            'listbook' => $a,
        ]);
    }

    #[Route('/deletebook/{id}', name: 'app_deletebook')]
    public function deletebook($id, BookRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $a = $authorrep->find($id);
        $em->remove($a);
        $em->flush();
        return $this->redirectToRoute('app_showbook');
    }
}