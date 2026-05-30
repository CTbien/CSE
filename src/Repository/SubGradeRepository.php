<?php

namespace App\Repository;

use App\Entity\SubGrade;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SubGrade>
 *
 * @method SubGrade|null find($id, $lockMode = null, $lockVersion = null)
 * @method SubGrade|null findOneBy(array $criteria, array $orderBy = null)
 * @method SubGrade[]    findAll()
 * @method SubGrade[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SubGradeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SubGrade::class);
    }
}
