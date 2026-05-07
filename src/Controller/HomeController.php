<?php

namespace App\Controller;

use App\Repository\PlayerRepository;
use App\Repository\TeamRepository;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        PlayerRepository $playerRepo,
        TeamRepository $teamRepo,
        EventRepository $eventRepo,
    ): Response {
        $upcoming = $eventRepo->findUpcoming();

        return $this->render('home/index.html.twig', [
            'totalPlayers'   => $playerRepo->count([]),
            'activePlayers'  => $playerRepo->count(['status' => 'actif']),
            'totalTeams'     => $teamRepo->count([]),
            'totalEvents'    => $eventRepo->count([]),
            'upcomingCount'  => count($upcoming),
            'nextEvent'      => $upcoming[0] ?? null,
            'upcomingEvents' => array_slice($upcoming, 0, 4),
        ]);
    }
}