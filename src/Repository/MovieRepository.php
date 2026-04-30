<?php

namespace App\Repository;

use App\Entity\Movie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

    /**
     * @return Movie[]
     */
    public function findFeatured(int $limit = 6): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.genre', 'g')
            ->addSelect('g')
            ->andWhere('m.isFeatured = :featured')
            ->setParameter('featured', true)
            ->orderBy('m.createdAt', 'DESC')
            ->addOrderBy('m.rating', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Movie[]
     */
    public function findByGenreSlug(string $slug): array
    {
        return $this->createQueryBuilder('m')
            ->innerJoin('m.genre', 'g')
            ->addSelect('g')
            ->andWhere('g.slug = :slug')
            ->setParameter('slug', $slug)
            ->orderBy('m.releaseDate', 'DESC')
            ->addOrderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Movie[]
     */
    public function search(string $query, int $limit = 20): array
    {
        $term = trim($query);

        if ($term === '') {
            return [];
        }

        $needle = '%' . mb_strtolower($term) . '%';

        return $this->createQueryBuilder('m')
            ->leftJoin('m.genre', 'g')
            ->addSelect('g')
            ->andWhere('LOWER(m.title) LIKE :term OR LOWER(COALESCE(m.synopsis, \'\')) LIKE :term OR LOWER(COALESCE(g.name, \'\')) LIKE :term OR LOWER(COALESCE(m.badge, \'\')) LIKE :term')
            ->setParameter('term', $needle)
            ->orderBy('m.isFeatured', 'DESC')
            ->addOrderBy('m.rating', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
