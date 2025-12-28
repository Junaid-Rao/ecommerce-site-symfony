<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $product = new Product();
        $product->setName('Sample Product');
        $product->setDescription('This is a sample product description.');
        $product->setSize(42);

        $manager->persist($product);

        $product2 = new Product();
        $product2->setName('Another Product');
        $product2->setDescription('This is another product description.');
        $product2->setSize(36);
        $manager->persist($product2);

        $manager->flush();
    }
}
