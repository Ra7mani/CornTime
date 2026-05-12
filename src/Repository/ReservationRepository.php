<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /**
     * Find upcoming reservations for a user
     */
    public function findUpcomingByUser(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.showtime', 's')
            ->innerJoin('s.movie', 'm')
            ->innerJoin('s.hall', 'h')
            ->innerJoin('r.seat', 'se')
            ->where('r.user = :user')
            ->andWhere('s.startTime > :now')
            ->andWhere('r.status IN (:statuses)')
            ->setParameter('user', $user)
            ->setParameter('now', new \DateTime())
            ->setParameter('statuses', ['confirmed', 'pending'])
            ->orderBy('s.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find past reservations for a user
     */
    public function findPastByUser(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.showtime', 's')
            ->innerJoin('s.movie', 'm')
            ->innerJoin('s.hall', 'h')
            ->innerJoin('r.seat', 'se')
            ->where('r.user = :user')
            ->andWhere('s.startTime <= :now')
            ->setParameter('user', $user)
            ->setParameter('now', new \DateTime())
            ->orderBy('s.startTime', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find cancelled reservations for a user
     */
    public function findCancelledByUser(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.showtime', 's')
            ->innerJoin('s.movie', 'm')
            ->where('r.user = :user')
            ->andWhere('r.status = :status')
            ->setParameter('user', $user)
            ->setParameter('status', 'cancelled')
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
