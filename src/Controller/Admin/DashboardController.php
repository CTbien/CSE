<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use App\Controller\Admin\UserCrudController;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        // Use standard redirect instead since EasyAdmin relies on standard routing but the explicit route generation is safer.
        $adminUrlGenerator = $this->container->get(\EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(UserCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Club');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(GradeCrudController::class, 'Grades', 'fas fa-layer-group');
        yield MenuItem::linkTo(ClubCrudController::class, 'Clubs', 'fas fa-shield-alt');
        yield MenuItem::linkTo(UserCrudController::class, 'Users', 'fas fa-users');
        yield MenuItem::linkTo(SubscriptionCrudController::class, 'Subscriptions', 'fas fa-id-card');
        yield MenuItem::linkTo(ActivityCrudController::class, 'Activities', 'fas fa-running');
        yield MenuItem::linkTo(SessionCrudController::class, 'Sessions', 'fas fa-calendar-alt');
        yield MenuItem::linkTo(AttendanceCrudController::class, 'Attendances', 'fas fa-check-square');
        yield MenuItem::linkTo(CompetitionCrudController::class, 'Competitions', 'fas fa-trophy');
        yield MenuItem::linkTo(CompetitionParticipationCrudController::class, 'Participations', 'fas fa-medal');
        yield MenuItem::linkTo(EquipmentCrudController::class, 'Equipments', 'fas fa-dumbbell');
        yield MenuItem::linkTo(InvoiceCrudController::class, 'Invoices', 'fas fa-file-invoice');
    }
}
