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

    #[Route('/club/{id}', name: 'app_club_show', requirements: ['id' => '\d+'])]
    public function show(Club $club): Response
    {
        return $this->render('club/show.html.twig', [
            'club' => $club,
        ]);
    }

    #[Route('/club/members/invite', name: 'app_club_invite')]
    public function invite(\App\Repository\UserRepository $userRepository): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();
        
        if (!$club || $club->getPresident() !== $user) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à recruter pour ce club.');
            return $this->redirectToRoute('app_dashboard');
        }

        $usersWithoutClub = $userRepository->findBy(['club' => null]);

        return $this->render('club/invite.html.twig', [
            'users' => $usersWithoutClub,
            'club' => $club
        ]);
    }

    #[Route('/club/members/recruit/{id}', name: 'app_club_recruit')]
    public function recruit(\App\Entity\User $recruit, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();
        
        if (!$club || $club->getPresident() !== $user) {
            $this->addFlash('error', 'Vous n\'avez pas les droits de recrutement.');
            return $this->redirectToRoute('app_dashboard');
        }

        if ($recruit->getClub() !== null) {
            $this->addFlash('error', 'Cet utilisateur a déjà un club.');
            return $this->redirectToRoute('app_club_invite');
        }

        $form = $this->createForm(\App\Form\RecruitMemberType::class, $recruit, ['club' => $club]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $recruit->setClub($club);
            $em->flush();

            $this->addFlash('success', $recruit->getFirstName() . ' a bien été recruté !');
            return $this->redirectToRoute('app_club_show', ['id' => $club->getId()]);
        }

        return $this->render('club/recruit.html.twig', [
            'form' => $form->createView(),
            'recruit' => $recruit,
            'club' => $club
        ]);
    }

    #[Route('/club/members/remove/{id}', name: 'app_club_remove_member', methods: ['POST'])]
    public function removeMember(\App\Entity\User $member, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $club = $user?->getClub();
        
        if (!$club || $club->getPresident() !== $user) {
            $this->addFlash('error', 'Vous n\'avez pas les droits pour gérer les membres.');
            return $this->redirectToRoute('app_dashboard');
        }

        if ($member->getClub() !== $club) {
            $this->addFlash('error', 'Cet utilisateur ne fait pas partie de votre club.');
            return $this->redirectToRoute('app_club_show', ['id' => $club->getId()]);
        }

        if ($member === $user) {
            $this->addFlash('error', 'Vous ne pouvez pas vous retirer vous-même du club.');
            return $this->redirectToRoute('app_club_show', ['id' => $club->getId()]);
        }

        if ($this->isCsrfTokenValid('remove'.$member->getId(), $request->request->get('_token'))) {
            $member->setClub(null);
            $member->setSubGrade(null);
            $em->flush();
            $this->addFlash('success', $member->getFirstName() . ' a été retiré du club.');
        }

        return $this->redirectToRoute('app_club_show', ['id' => $club->getId()]);
    }
}
