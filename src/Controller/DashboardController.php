<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\GoalRepository;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(GoalRepository $goalRepository, EventRepository $eventRepository): Response
    {
        $user = $this->getUser();
        $club = $user ? $user->getClub() : null;

        $stats = [
            'total_members' => 0,
            'trainers' => 0,
            'athletes' => 0,
            'goals' => 0,
        ];

        if ($club) {
            $members = $club->getMembers();
            $stats['total_members'] = count($members);
            
            foreach ($members as $member) {
                $category = $member->getGrade()?->getCategory();
                if ($category === 'entraineur') {
                    $stats['trainers']++;
                } elseif ($category === 'adherent') {
                    $stats['athletes']++;
                }
            }
            
            // Count active goals
            $activeGoals = $goalRepository->count([
                'club' => $club,
                'status' => 'En cours'
            ]);
            $stats['goals'] = $activeGoals;

            // Get upcoming events
            $upcomingEvents = $eventRepository->createQueryBuilder('e')
                ->where('e.club = :club')
                ->andWhere('e.dateStart >= :now')
                ->setParameter('club', $club)
                ->setParameter('now', new \DateTime())
                ->orderBy('e.dateStart', 'ASC')
                ->setMaxResults(3)
                ->getQuery()
                ->getResult();
        } else {
            $upcomingEvents = [];
        }

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'club' => $club,
            'upcomingEvents' => $upcomingEvents,
        ]);
    }
}
