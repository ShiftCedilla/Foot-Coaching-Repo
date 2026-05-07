<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function findUpcoming(): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.dateStart >= :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.dateStart', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPast(): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.dateStart < :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.dateStart', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
