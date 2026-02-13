<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class GetBooksByHardExampleAction extends AbstractController
{
    public function __invoke(BookRepository $bookRepository): JsonResponse
    {

        $book = $bookRepository->findOneBySomeField('Alamlar');

        return $this->json($book);
    }
}
