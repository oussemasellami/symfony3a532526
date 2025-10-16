<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Author>
 */
class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }

    //    /**
    //     * @return Author[] Returns an array of Author objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Author
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findbyemail()
    {
        $em = $this->getEntityManager();
        $query = $em->createQuery("SELECT a
         FROM App\Entity\Author a 
          WHERE a.email LIKE :email")
            ->setParameter('email', '%esprit.tn');
        return $query->getResult();
    }

    public function findbookbyid($id)
    {
        $em = $this->getEntityManager();
        $query = $em->createQuery("SELECT a
         FROM App\Entity\Author a join a.book b
          WHERE b.author = :id")
            ->setParameter('id', $id);
        return $query->getResult();
    }
}
