<?php

namespace App\Tests\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProductControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Product> $productRepository */
    private EntityRepository $productRepository;
    private string $path = '/product/';

        protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->productRepository = $this->manager->getRepository(Product::class);

        foreach ($this->productRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Product index');
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'product[name]' => 'Testing',
            'product[type]' => 1,
            'product[price]' => 19.99,
            'product[dateStart]' => '2026-01-01 10:00:00',
            'product[dateEdit]' => '2026-01-02 10:00:00',
        ]);

        self::assertResponseRedirects('/product');
        self::assertSame(1, $this->productRepository->count([]));
    }

    public function testShow(): void
    {
        $fixture = new Product();
        $fixture->setName('My Title');
        $fixture->setType(1);
        $fixture->setPrice(19.99);
        $fixture->setDateStart(new \DateTimeImmutable('2026-01-01 10:00:00'));
        $fixture->setDateEdit(new \DateTimeImmutable('2026-01-02 10:00:00'));

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Product');
    }

    public function testEdit(): void
    {
        $fixture = new Product();
        $fixture->setName('Value');
        $fixture->setType(1);
        $fixture->setPrice(19.99);
        $fixture->setDateStart(new \DateTimeImmutable('2026-01-01 10:00:00'));
        $fixture->setDateEdit(new \DateTimeImmutable('2026-01-02 10:00:00'));

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'product[name]' => 'Something New',
            'product[type]' => 2,
            'product[price]' => 29.99,
            'product[dateStart]' => '2026-02-01 10:00:00',
            'product[dateEdit]' => '2026-02-02 10:00:00',
        ]);

        self::assertResponseRedirects('/product');

        $fixture = $this->productRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getName());
        self::assertSame(2, $fixture[0]->getType());
        self::assertSame("29.99", $fixture[0]->getPrice());
        self::assertSame('2026-02-01 10:00:00', $fixture[0]->getDateStart()->format('Y-m-d H:i:s'));
        self::assertSame('2026-02-02 10:00:00', $fixture[0]->getDateEdit()->format('Y-m-d H:i:s'));
    }

    public function testRemove(): void
    {
        $fixture = new Product();
        $fixture->setName('Value');
        $fixture->setType(1);
        $fixture->setPrice(19.99);
        $fixture->setDateStart(new \DateTimeImmutable('2026-01-01 10:00:00'));
        $fixture->setDateEdit(new \DateTimeImmutable('2026-01-02 10:00:00'));

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/product');
        self::assertSame(0, $this->productRepository->count([]));
    }
}
