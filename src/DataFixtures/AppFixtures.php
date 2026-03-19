<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Game;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
    
        $rpg = new Category();
        $rpg->setName('RPG');
        $manager->persist($rpg);

        $horror = new Category();
        $horror->setName('Horror');
        $manager->persist($horror);

        $action = new Category();
        $action->setName('Action');
        $manager->persist($action);

        $simulation = new Category();
        $simulation->setName('Simulation');
        $manager->persist($simulation);

   
        $game1 = new Game();
        $game1->setTitle('The Witcher 3');
        $game1->setYear(2015);
        $game1->setCategory($rpg); 
        $manager->persist($game1);

        $game2 = new Game();
        $game2->setTitle('Resident Evil 4');
        $game2->setYear(2023);
        $game2->setCategory($horror);
        $manager->persist($game2);

        $game3 = new Game();
        $game3->setTitle('Cyberpunk 2077');
        $game3->setYear(2020);
        $game3->setCategory($action);
        $manager->persist($game3);

        $game4 = new Game();
        $game4->setTitle('Stardew Valley');
        $game4->setYear(2016);
        $game4->setCategory($simulation);
        $manager->persist($game4);

       
        $manager->flush();
    }
}
