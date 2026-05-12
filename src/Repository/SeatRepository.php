<?php

namespace App\Repository;

use App\Entity\Seat;
use App\Entity\Hall;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SeatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Seat::class);
    }

    /**
     * Trouve un siège par rangée, numéro et salle
     */
    public function findByRowAndNumber(string $rowLabel, int $seatNumber, Hall $hall): ?Seat
    {
        return $this->createQueryBuilder('s')
            ->where('s.rowLabel = :row')
            ->andWhere('s.seatNumber = :seatNumber')
            ->andWhere('s.hall = :hall')
            ->setParameter('row', $rowLabel)
            ->setParameter('seatNumber', $seatNumber)
            ->setParameter('hall', $hall)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
