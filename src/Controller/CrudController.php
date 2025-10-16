<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Author;
use App\Form\AuthorType;

final class CrudController extends AbstractController
{
    #[Route('/crud', name: 'app_crud')]
    public function index(): Response
    {
        return $this->render('crud/index.html.twig', [
            'controller_name' => 'CrudController',
        ]);
    }

    #[Route('/showauthors', name: 'app_showauthors')]
    public function showauthors(AuthorRepository $authorrep): Response
    {

        //$a = $authorrep->findAll();
        $a = $authorrep->findbyemail();
        //var_dump($a).die();
        return $this->render('crud/showauthors.html.twig', [
            'listauthor' => $a,
        ]);
    }

    #[Route('/deleteauthors/{id}', name: 'app_deleteauthors')]
    public function deleteauthors($id, AuthorRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        //$a = $authorrep->find($id);
        $a = $authorrep->findbookbyid($id);
        var_dump($a).die();
        $em->remove($a);
        $em->flush();
        return $this->redirectToRoute('app_showauthors');
    }

    #[Route('/addauthors', name: 'app_addauthors')]
    public function addauthors(AuthorRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $a = new Author();
        $a->setUsername("oussema");
        $a->setEmail("ouseema@esprit");
        $em->persist($a);
        $em->flush();
        return $this->redirectToRoute('app_showauthors');
    }

    #[Route('/addformauthors', name: 'app_addformauthors')]
    public function addformauthors(Request $req, AuthorRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $a = new Author();
        $form = $this->createForm(AuthorType::class, $a);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($a);
            $em->flush();
            return $this->redirectToRoute('app_showauthors');
        }
        return $this->render('crud/addformauthor.html.twig', [
            'f' => $form
        ]);
    }

    #[Route('/editauthors/{id}', name: 'app_editauthors')]
    public function editauthors($id, Request $req, AuthorRepository $authorrep, ManagerRegistry $m): Response
    {
        $em = $m->getManager();
        $a = $authorrep->find($id);
        $form = $this->createForm(AuthorType::class, $a);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($a);
            $em->flush();
            return $this->redirectToRoute('app_showauthors');
        }
        return $this->render('crud/addformauthor.html.twig', [
            'f' => $form
        ]);
    }
}