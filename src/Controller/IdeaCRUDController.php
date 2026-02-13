<?php

namespace App\Controller;

use App\Entity\Idea;
use App\Form\Idea1Type;
use App\Repository\IdeaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/ideacrud')]
final class IdeaCRUDController extends AbstractController
{
    #[Route(name: 'app_idea_c_r_u_d_index', methods: ['GET'])]
    public function index(IdeaRepository $ideaRepository): Response
    {
        return $this->render('idea_crud/index.html.twig', [
            'ideas' => $ideaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_idea_c_r_u_d_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $idea = new Idea();
        $form = $this->createForm(Idea1Type::class, $idea);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($idea);
            $entityManager->flush();

            return $this->redirectToRoute('app_idea_c_r_u_d_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('idea_crud/new.html.twig', [
            'idea' => $idea,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_idea_c_r_u_d_show', methods: ['GET'])]
    public function show(Idea $idea): Response
    {
        return $this->render('idea_crud/show.html.twig', [
            'idea' => $idea,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_idea_c_r_u_d_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Idea $idea, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(Idea1Type::class, $idea);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_idea_c_r_u_d_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('idea_crud/edit.html.twig', [
            'idea' => $idea,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_idea_c_r_u_d_delete', methods: ['POST'])]
    public function delete(Request $request, Idea $idea, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$idea->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($idea);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_idea_c_r_u_d_index', [], Response::HTTP_SEE_OTHER);
    }
}
