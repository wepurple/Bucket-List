<?php


namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Idea;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\IdeaType;
use Doctrine\Persistence\ManagerRegistry;



class IdeaController extends AbstractController
{
   #[Route('/detail/{id}', name: 'id', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detail($id, Request $request, ManagerRegistry $doctrine): Response
    {
        $ideaRepo = $doctrine->getRepository(Idea::class);
        $idea = $ideaRepo->find($id);
        return $this->render('default/detail.html.twig', [
            

            'idea' => $idea,
    
        ]);
    }

    #[Route('list', name: 'list')]
    public function list(ManagerRegistry $doctrine)
    {
        $ideaRepo = $doctrine->getRepository(Idea::class);
        $ideas = $ideaRepo->findBy([], ['dateCreated' => 'DESC']);
        return $this->render('default/list.html.twig', [
            'ideas' => $ideas,
        ]);
    }

    #[Route('/create', name: 'idea_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
{
    $idea = new Idea();
    
    // Préremplir author avec le username si connecté
    if ($this->getUser()) {
        // Utilisation de Reflection pour accéder au setter protected
        $author = $this->getUser()->getUserIdentifier();
        $reflection = new \ReflectionClass($idea);
        $method = $reflection->getMethod('setAuthor');
        $method->setAccessible(true);
        $method->invoke($idea, $author);
    }
    
    $form = $this->createForm(IdeaType::class, $idea);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($idea);
        $em->flush();
        
         $this->addFlash('success', 'Idée ajoutée avec succès !');
        return $this->redirectToRoute('id', ['id' => $idea->getId()]);
    }

    return $this->render('default/create.html.twig', [
        'ideaForm' => $form->createView(),
    ]);
    }
    

}

