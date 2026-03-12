<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\GoalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(GoalRepository $goalRepository): Response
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
        }

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'club' => $club,
        ]);
    }
}
