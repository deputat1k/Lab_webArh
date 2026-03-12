<?php

namespace App\Controller;

use App\Repository\GameRepository; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/catalog', name: 'app_catalog')]
    
    public function catalog(GameRepository $gameRepository): Response
    {
        
        $games = $gameRepository->findAll();

        return $this->render('page/catalog.html.twig', [
            'games' => $games,
        ]);
    }
}
