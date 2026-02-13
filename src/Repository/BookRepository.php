<?php

namespace App\Repository;

use App\Entity\Book;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 *
 * @method Book|null find($id, $lockMode = null, $lockVersion = null)
 * @method Book|null findOneBy(array $criteria, array|null $orderBy = null)
 * @method Book[] findAll()
 * @method Book[] findBy(array $criteria, array|null $orderBy = null, int|null $limit = null, int|null $offset = null)
 *
 */

class BookRepository extends ServiceEntityRepository

{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }
    public function findByExampleField(int $userId): array
    {
        return $this->createQueryBuilder('b')
            ->select('b.name', 'bc.name AS categoryName', 'bi.id AS imageId', 'u.email', 'u.phone')
            ->leftJoin('b.category', 'bc')
            ->leftJoin('b.image', 'bi')
            ->join(User::class, 'u', 'WITH', 'u.id = :val') // ✅ ON sharti
            ->setParameter('val', $userId)
            ->orderBy('b.id', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();
    }

    public function findOneBySomeField(string $text): ?Book {
        return $this->createQueryBuilder('b')
            ->andWhere('LOWER(b.text) LIKE LOWER(:val)')
            ->setParameter('val', '%' . $text . '%')
            ->setMaxResults(1)
            ->orderBy('b.id', 'DESC')
            ->getQuery()
            ->getOneOrNullResult();
    }
//    public function __construct(ManagerRegistry $registry)
//    {
//        parent::__construct($registry, Book::class);
//    }

//    /
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
