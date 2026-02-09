<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ArticleFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        // Dépendance : CategoryFixtures sera chargé avant ArticleFixtures
        return [
            CategoryFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
      
        $articles = [
    [
        'name' => 'Samsung Galaxy A14',
        'price' => 250,
        'description' => 'Smartphone Android 128Go',
        'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179',
        'category'=> 'Smartphones',
    ],
    [
        'name' => 'iPhone 12',
        'price' => 500,
        'description' => 'iPhone 12 128Go',
        'image' => 'https://images.unsplash.com/photo-1603898037225-8d1e7f2d2e6f',
        'category' => 'Smartphones',
    ],
    [
        'name' => 'Chargeur USB-C',
        'price' => 15,
        'description' => 'Chargeur rapide USB-C',
        'image' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0',
        'category' => 'Chargeurs',
    ],
    [
        'name' => 'Écouteurs Bluetooth',
        'price' => 40,
        'description' => 'Écouteurs sans fil Bluetooth',
        'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df',
        'category' => 'Ecouteurs',
    ],
];




        foreach ($articles as $data) {
            $article = new Article();
            $article->setName($data['name']);
            $article->setPrice($data['price']);
            $article->setDescription($data['description']);
            $article->setImage($data['image']);

            // Récupérer la catégorie existante en base
            $category = $manager->getRepository(Category::class)
                                ->findOneBy(['name' => $data['category']]);

            $article->setCategory($category);

            $manager->persist($article);
        }

        $manager->flush();
    }
}
