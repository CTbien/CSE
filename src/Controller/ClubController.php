<?php

namespace App\Controller;

use App\Entity\Club;
use App\Form\ClubFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ClubController extends AbstractController
{
    #[Route('/club/create', name: 'app_club_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        // Only admins (administration grade) can create clubs
        $user = $this->getUser();
        $grade = $user->getGrade();
        if (!$grade || $grade->getCategory() !== 'administration') {
            $this->addFlash('error', 'Seuls les membres de l\'administration peuvent créer un club.');
            return $this->redirectToRoute('app_dashboard');
        }

        $club = new Club();
        $form = $this->createForm(ClubFormType::class, $club);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $club->setPresident($user);
            $club->setDateCreation(new \DateTime());
            $user->setClub($club);

            $em->persist($club);
            $em->flush();

            $this->addFlash('success', 'Club créé avec succès !');
            return $this->redirectToRoute('app_club_show', ['id' => $club->getId()]);
        }

        return $this->render('club/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/club/{id}', name: 'app_club_show')]
    public function show(Club $club): Response
    {
        return $this->render('club/show.html.twig', [
            'club' => $club,
        ]);
    }
}
