<?php

namespace App\Repository;

use App\Entity\Cow;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cow>
 */
class CowRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cow::class);
    }

//    /**
//     * @return Cow[] Returns an array of Cow objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

  public function findOneByCode($code): ?Cow
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.code = :code')
           ->setParameter('code', $code)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }


    public function countCowsByFarmId(int $farmId): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->andWhere('c.farm = :farmId')
            ->setParameter('farmId', $farmId)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
