<?php

namespace App\Controller;

use App\Entity\Player;
use App\Entity\Sanction;
use App\Form\PlayerType;
use App\Repository\PlayerRepository;
use App\Repository\SanctionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/player')]
final class PlayerController extends AbstractController
{
    #[Route(name: 'app_player_index', methods: ['GET'])]
    public function index(PlayerRepository $playerRepository): Response
    {
        return $this->render('player/index.html.twig', [
            'players' => $playerRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_player_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $player = new Player();
        $form = $this->createForm(PlayerType::class, $player);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($player);
            $entityManager->flush();

            return $this->redirectToRoute('app_player_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('player/new.html.twig', [
            'player' => $player,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_player_show', methods: ['GET'])]
    public function show(Player $player, SanctionRepository $sanctionRepository): Response
    {
        return $this->render('player/show.html.twig', [
            'player'    => $player,
            'sanctions' => $sanctionRepository->findByPlayer($player),
        ]);
    }

    #[Route('/{id}/sanction/new', name: 'app_player_sanction_new', methods: ['POST'])]
    public function addSanction(Request $request, Player $player, EntityManagerInterface $entityManager): Response
    {
        $reason = trim($request->request->get('reason', ''));
        $dateStr = $request->request->get('date', '');

        if ($reason === '') {
            $this->addFlash('error', 'La raison est obligatoire.');
            return $this->redirectToRoute('app_player_show', ['id' => $player->getId()]);
        }

        $sanction = new Sanction();
        $sanction->setPlayer($player);
        $sanction->setUser($this->getUser());
        $sanction->setReason($reason);
        $sanction->setDate($dateStr ? new \DateTime($dateStr) : new \DateTime());

        $entityManager->persist($sanction);
        $entityManager->flush();
        $this->addFlash('success', 'Sanction ajoutée.');

        return $this->redirectToRoute('app_player_show', ['id' => $player->getId()]);
    }

    #[Route('/{id}/sanction/{sid}/delete', name: 'app_player_sanction_delete', methods: ['POST'])]
    public function deleteSanction(
        Request $request,
        Player $player,
        int $sid,
        SanctionRepository $sanctionRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $sanction = $sanctionRepository->find($sid);
        if ($sanction && $this->isCsrfTokenValid('sanction'.$sid, $request->getPayload()->getString('_token'))) {
            $entityManager->remove($sanction);
            $entityManager->flush();
            $this->addFlash('success', 'Sanction supprimée.');
        }

        return $this->redirectToRoute('app_player_show', ['id' => $player->getId()]);
    }

    #[Route('/{id}/edit', name: 'app_player_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Player $player, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PlayerType::class, $player);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_player_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('player/edit.html.twig', [
            'player' => $player,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_player_delete', methods: ['POST'])]
    public function delete(Request $request, Player $player, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$player->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($player);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_player_index', [], Response::HTTP_SEE_OTHER);
    }
}
