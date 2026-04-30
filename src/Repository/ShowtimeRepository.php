<?php

namespace App\Repository;

use App\Entity\Movie;
use App\Entity\Seat;
use App\Entity\Showtime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ShowtimeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Showtime::class);
    }

    /**
     * @return Showtime[]
     */
    public function findUpcomingByMovie(Movie $movie, int $limit = 12): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.hall', 'h')
            ->addSelect('h')
            ->andWhere('s.movie = :movie')
            ->andWhere('s.startTime >= :now')
            ->setParameter('movie', $movie)
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('s.startTime', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Seat[]
     */
    public function findAvailableSeats(Showtime $showtime): array
    {
        $hall = $showtime->getHall();

        if ($hall === null) {
            return [];
        }

        return $this->getEntityManager()->createQueryBuilder()
            ->select('s')
            ->from(Seat::class, 's')
            ->leftJoin('s.reservations', 'r', 'WITH', 'r.showtime = :showtime AND r.status IN (:blockedStatuses)')
            ->where('s.hall = :hall')
            ->andWhere('r.id IS NULL')
            ->setParameter('showtime', $showtime)
            ->setParameter('hall', $hall)
            ->setParameter('blockedStatuses', ['pending', 'confirmed'])
            ->orderBy('s.rowLabel', 'ASC')
            ->addOrderBy('s.seatNumber', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
