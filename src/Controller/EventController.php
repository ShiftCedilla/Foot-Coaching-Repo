<?php

namespace App\Controller;

use App\Entity\Attendance;
use App\Entity\Evaluation;
use App\Entity\Event;
use App\Entity\Player;
use App\Form\EvaluationType;
use App\Form\EventType;
use App\Repository\AttendanceRepository;
use App\Repository\EvaluationRepository;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/event')]
final class EventController extends AbstractController
{
    #[Route(name: 'app_event_index', methods: ['GET'])]
    public function index(EventRepository $eventRepository, EvaluationRepository $evaluationRepository): Response
    {
        $upcoming = $eventRepository->findUpcoming();
        $past     = $eventRepository->findPast();
        $allEvents = array_merge($upcoming, $past);

        $eventIds = array_map(fn($e) => $e->getId(), $allEvents);
        $evalCounts = $evaluationRepository->countPerEvent($eventIds);

        $fullyEvaluated = [];
        foreach ($allEvents as $event) {
            $team = $event->getTeam();
            if (!$team || $team->getPlayers()->isEmpty()) {
                continue;
            }
            $playerCount = $team->getPlayers()->count();
            $evaluated   = $evalCounts[$event->getId()] ?? 0;
            if ($evaluated >= $playerCount) {
                $fullyEvaluated[$event->getId()] = true;
            }
        }

        return $this->render('event/index.html.twig', [
            'upcoming'        => $upcoming,
            'past'            => $past,
            'fullyEvaluated'  => $fullyEvaluated,
        ]);
    }

    #[Route('/new', name: 'app_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($event);
            $entityManager->flush();

            return $this->redirectToRoute('app_event_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('event/new.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_event_show', methods: ['GET'])]
    public function show(Event $event, EvaluationRepository $evaluationRepository, AttendanceRepository $attendanceRepository): Response
    {
        $evaluations = $evaluationRepository->findBy(['event' => $event]);
        $attendances = $attendanceRepository->findByEvent($event);

        $attendanceMap = [];
        foreach ($attendances as $a) {
            $attendanceMap[$a->getPlayer()->getId()] = $a->getStatus();
        }

        return $this->render('event/show.html.twig', [
            'event'         => $event,
            'evaluations'   => $evaluations,
            'attendanceMap' => $attendanceMap,
        ]);
    }

    #[Route('/{id}/attendance', name: 'app_event_attendance', methods: ['POST'])]
    public function saveAttendances(
        Request $request,
        Event $event,
        AttendanceRepository $attendanceRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $data = $request->request->all('attendance');

        foreach ($data as $playerId => $status) {
            $player = $entityManager->getRepository(Player::class)->find((int) $playerId);
            if (!$player || !in_array($status, ['présent', 'absent', 'excusé'])) {
                continue;
            }

            $record = $attendanceRepository->findOneBy(['event' => $event, 'player' => $player])
                ?? new Attendance();

            $record->setPlayer($player);
            $record->setEvent($event);
            $record->setStatus($status);

            $entityManager->persist($record);
        }

        $entityManager->flush();
        $this->addFlash('success', 'Présences enregistrées.');

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/{id}/evaluate', name: 'app_event_evaluate', methods: ['POST'])]
    public function evaluate(
        Request $request,
        Event $event,
        EvaluationRepository $evaluationRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $data = $request->request->all('evaluations');

        foreach ($data as $playerId => $fields) {
            $score = isset($fields['score']) && $fields['score'] !== '' ? (int) $fields['score'] : null;
            if ($score === null) {
                continue;
            }
            $score = max(0, min(10, $score));

            $player = $entityManager->getRepository(Player::class)->find((int) $playerId);
            if (!$player) {
                continue;
            }

            $evaluation = $evaluationRepository->findOneBy(['event' => $event, 'player' => $player])
                ?? new Evaluation();

            $evaluation->setPlayer($player);
            $evaluation->setEvent($event);
            $evaluation->setUser($this->getUser());
            $evaluation->setDate(new \DateTime());
            $evaluation->setScore($score);
            $evaluation->setComment($fields['comment'] ?? null ?: null);

            $entityManager->persist($evaluation);
        }

        $entityManager->flush();
        $this->addFlash('success', 'Évaluations enregistrées.');

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/{id}/evaluate/{evalId}/delete', name: 'app_event_evaluate_delete', methods: ['POST'])]
    public function deleteEvaluation(
        Request $request,
        Event $event,
        int $evalId,
        EvaluationRepository $evaluationRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $evaluation = $evaluationRepository->find($evalId);
        if ($evaluation && $this->isCsrfTokenValid('eval'.$evalId, $request->getPayload()->getString('_token'))) {
            $entityManager->remove($evaluation);
            $entityManager->flush();
            $this->addFlash('success', 'Évaluation supprimée.');
        }

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/{id}/edit', name: 'app_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_event_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_event_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$event->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($event);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_event_index', [], Response::HTTP_SEE_OTHER);
    }
}
