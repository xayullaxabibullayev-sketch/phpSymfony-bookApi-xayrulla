<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpFoundation\JsonResponse;
class GetBooksByCategoryAction extends AbstractController
{
    public function __invoke(Request $request, BookRepository $bookRepository): JsonResponse
    {
        $categoryId = $request->query->get('categoryId');

        if (!$categoryId) {
            throw new BadRequestHttpException("Kategoriya id'si kiritilishi shart!");
        }

        $books = $bookRepository->findBy(['category' => (int)$categoryId]);

        return $this->json($books);
    }
}
