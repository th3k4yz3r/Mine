<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $products = [
            ['Clavier mécanique', 1, '89.99'],
            ['Souris sans fil', 1, '39.50'],
            ['Écran 27 pouces', 2, '249.00'],
            ['Casque audio', 3, '79.90'],
            ['Webcam HD', 2, '54.99'],
        ];

        foreach ($products as [$name, $type, $price]) {
            $product = new Product();
            $product
                ->setName($name)
                ->setType($type)
                ->setPrice($price)
                ->setDateStart(new \DateTimeImmutable())
                ->setDateEdit(new \DateTimeImmutable());

            $manager->persist($product);
        }

        $manager->flush();
    }
}