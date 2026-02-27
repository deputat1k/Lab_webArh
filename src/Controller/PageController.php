<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/catalog', name: 'app_catalog')]
    public function catalog(): Response
    {
      
        $games = [
            ['title' => 'The Witcher 3', 'genre' => 'RPG', 'year' => 2015],
            ['title' => 'Resident Evil 4', 'genre' => 'Horror', 'year' => 2023],
            ['title' => 'Cyberpunk 2077', 'genre' => 'Action', 'year' => 2020],
            ['title' => 'Stardew Valley', 'genre' => 'Simulation', 'year' => 2016],
            ['title' => 'Read Dead Redemtion', 'genre' => 'Action', 'year' => 2018],
        ];

        return $this->render('page/catalog.html.twig', [
            'games' => $games,
        ]);
    }
}
