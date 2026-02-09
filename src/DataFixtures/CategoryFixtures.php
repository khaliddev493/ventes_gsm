<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Liste des catégories
        $categories = [
            'Smartphones',
            'Chargeurs',
            'Ecouteurs',
            'Coques'
        ];

        foreach ($categories as $name) {
            $category = new Category();
            $category->setName($name);

            // Préparer la catégorie pour Doctrine
            $manager->persist($category);
        }

        // Enregistrer toutes les catégories en base de données
        $manager->flush();
    }
}
