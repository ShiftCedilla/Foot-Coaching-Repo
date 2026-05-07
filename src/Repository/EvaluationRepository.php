<?php

namespace App\Repository;

use App\Entity\Evaluation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evaluation>
 */
class EvaluationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evaluation::class);
    }

    /**
     * Returns a map of [event_id => evaluated_player_count] for a list of events.
     */
    public function countPerEvent(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $rows = $this->createQueryBuilder('e')
            ->select('IDENTITY(e.event) AS eventId, COUNT(e.id) AS cnt')
            ->where('e.event IN (:ids)')
            ->setParameter('ids', $eventIds)
            ->groupBy('e.event')
            ->getQuery()
            ->getResult();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['eventId']] = (int) $row['cnt'];
        }
        return $map;
    }
}
