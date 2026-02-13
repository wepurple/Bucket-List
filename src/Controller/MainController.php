<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

class MainController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home()
    {

        return $this->render('default/home.html.twig', [

        ]);
    }

    #[Route('aboutus', name: 'aboutus')]
    public function aboutus()
    {
        return $this->render('default/aboutus.html.twig');
    }

     #[Route('category', name: 'category')]
    public function category()
    {
        return $this->render('/category.twig');
    }

    #[Route('/change-locale/{locale}', name: 'change_locale')]
    public function changeLocale(string $locale, Request $request)
    {
        $request->getSession()->set('_locale', $locale);
        $referer = $request->headers->get('referer');
        return $this->redirect($referer ?: $this->generateUrl('home'));
    }

}

