<?php

namespace App\Controller;

use App\Entity\Goal;
use App\Form\GoalType;
use App\Repository\GoalRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GoalController extends AbstractController
{
    #[Route('/club/goals', name: 'app_club_goals')]
    public function index(GoalRepository $goalRepository): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();

        if (!$club) {
            $this->addFlash('error', 'Vous devez faire partie d\'un club pour voir les objectifs.');
            return $this->redirectToRoute('app_dashboard');
        }

        $goals = $goalRepository->findBy(['club' => $club], ['createdAt' => 'DESC']);

        return $this->render('goal/index.html.twig', [
            'goals' => $goals,
            'club' => $club,
        ]);
    }

    #[Route('/club/goals/create', name: 'app_club_goal_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();
        $category = $user?->getGrade()?->getCategory();

        if (!$club) {
            return $this->redirectToRoute('app_dashboard');
        }

        if (!in_array($category, ['administration', 'entraineur'])) {
            $this->addFlash('error', 'Seuls les entraîneurs ou l\'administration peuvent créer des objectifs.');
            return $this->redirectToRoute('app_club_goals');
        }

        $goal = new Goal();
        $form = $this->createForm(GoalType::class, $goal, [
            'club' => $club
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $goal->setAuthor($user);
            $goal->setClub($club);
            
            $em->persist($goal);
            $em->flush();

            $this->addFlash('success', 'L\'objectif a été assigné avec succès.');
            return $this->redirectToRoute('app_club_goals');
        }

        return $this->render('goal/create.html.twig', [
            'form' => $form->createView(),
            'club' => $club,
        ]);
    }

    #[Route('/club/goals/{id}/update-status', name: 'app_club_goal_update_status')]
    public function updateStatus(Goal $goal, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        
        // Coach/Admin can update, or the targeted athlete themselves!
        $category = $user?->getGrade()?->getCategory();
        $canUpdate = in_array($category, ['administration', 'entraineur']) || $goal->getAthlete() === $user;

        if (!$canUpdate) {
            $this->addFlash('error', 'Vous n\'avez pas les droits pour modifier cet objectif.');
            return $this->redirectToRoute('app_club_goals');
        }

        $newStatus = $request->request->get('status');
        if (in_array($newStatus, ['En cours', 'Atteint', 'Non atteint'])) {
            $goal->setStatus($newStatus);
            $em->flush();
            $this->addFlash('success', 'Le statut de l\'objectif a été mis à jour.');
        }

        return $this->redirectToRoute('app_club_goals');
    }
}
