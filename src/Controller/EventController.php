<?php

namespace App\Controller;

use App\Entity\Attendance;
use App\Entity\Event;
use App\Form\EventType;
use App\Repository\AttendanceRepository;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EventController extends AbstractController
{
    #[Route('/club/events', name: 'app_club_events')]
    public function index(EventRepository $eventRepository): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();

        if (!$club) {
            $this->addFlash('error', 'Vous devez faire partie d\'un club pour voir les événements.');
            return $this->redirectToRoute('app_dashboard');
        }

        $events = $eventRepository->findBy(['club' => $club], ['dateStart' => 'ASC']);

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'club' => $club,
        ]);
    }

    #[Route('/club/events/create', name: 'app_club_event_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();
        $category = $user?->getGrade()?->getCategory();

        if (!$club) {
            return $this->redirectToRoute('app_dashboard');
        }

        if (!in_array($category, ['administration', 'entraineur'])) {
            $this->addFlash('error', 'Seuls les entraîneurs ou l\'administration peuvent créer des événements.');
            return $this->redirectToRoute('app_club_events');
        }

        $event = new Event();
        $form = $this->createForm(EventType::class, $event);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event->setAuthor($user);
            $event->setClub($club);
            
            // Automatically add all club members with 'En attente' status
            foreach ($club->getMembers() as $member) {
                // Don't auto-assign the creator if they're a pure admin, but usually we assign everyone.
                $attendance = new Attendance();
                $attendance->setEvent($event);
                $attendance->setUser($member);
                $attendance->setStatus('En attente');
                $em->persist($attendance);
            }

            $em->persist($event);
            $em->flush();

            $this->addFlash('success', 'L\'événement a été créé avec succès et les invitations ont été envoyées.');
            return $this->redirectToRoute('app_club_events');
        }

        return $this->render('event/create.html.twig', [
            'form' => $form->createView(),
            'club' => $club,
        ]);
    }

    #[Route('/club/events/{id}', name: 'app_club_event_show')]
    public function show(Event $event): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();

        if (!$club || $event->getClub() !== $club) {
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'club' => $club,
        ]);
    }

    #[Route('/club/events/{id}/attendance', name: 'app_club_event_attendance', methods: ['POST'])]
    public function updateAttendance(Event $event, Request $request, AttendanceRepository $attendanceRepo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) return $this->redirectToRoute('app_login');

        $status = $request->request->get('status');
        $reason = $request->request->get('reason');

        if (!in_array($status, ['Présent', 'Absent'])) {
            $this->addFlash('error', 'Statut de présence invalide.');
            return $this->redirectToRoute('app_club_events');
        }

        $attendance = $attendanceRepo->findOneBy(['event' => $event, 'user' => $user]);

        if (!$attendance) {
            // Unlikely to happen due to auto-creation on event creation, but just in case
            $attendance = new Attendance();
            $attendance->setEvent($event);
            $attendance->setUser($user);
            $em->persist($attendance);
        }

        $attendance->setStatus($status);
        $attendance->setReason($status === 'Absent' ? $reason : null);

        $em->flush();
        $this->addFlash('success', 'Votre présence a été mise à jour.');

        return $this->redirectToRoute('app_club_events');
    }
}
