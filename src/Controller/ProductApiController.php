<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/products', name: 'api_products_')]
class ProductApiController extends AbstractController
{
    // GET /api/products
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(ProductRepository $repo, SerializerInterface $serializer): Response
    {
        $products = $repo->findAll();
        $data = $serializer->serialize($products, 'json', ['groups' => 'product:read']);

        return new Response($data, 200, ['Content-Type' => 'application/json']);
    }

    // GET /api/products/{id}
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Product $product, SerializerInterface $serializer): Response
    {
        $data = $serializer->serialize($product, 'json', ['groups' => 'product:read']);

        return new Response($data, 200, ['Content-Type' => 'application/json']);
    }

    // POST /api/products
    #[Route('/', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);

        $product = new Product();
        $product->setName($data['name'] ?? '');
        $product->setDescription($data['description'] ?? '');

        $em->persist($product);
        $em->flush();

        $response = $serializer->serialize($product, 'json', ['groups' => 'product:read']);

        return new Response($response, 201, ['Content-Type' => 'application/json']);
    }

    // PUT /api/products/{id}
    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(Request $request, Product $product, EntityManagerInterface $em, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['name'])) $product->setName($data['name']);
        if (isset($data['description'])) $product->setDescription($data['description']);

        $em->flush();

        $response = $serializer->serialize($product, 'json', ['groups' => 'product:read']);

        return new Response($response, 200, ['Content-Type' => 'application/json']);
    }

    // DELETE /api/products/{id}
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Product $product, EntityManagerInterface $em): Response
    {
        $em->remove($product);
        $em->flush();

        return new Response(null, 204);
    }
}
