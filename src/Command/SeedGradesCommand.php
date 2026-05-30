<?php

namespace App\Command;

use App\Entity\Grade;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-grades',
    description: 'Insert default grades into the database',
)]
class SeedGradesCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $grades = [
            ['name' => 'Administration', 'category' => Grade::CATEGORY_ADMINISTRATION, 'description' => 'Membres du bureau (Président, Trésorier, etc.)'],
            ['name' => 'Entraîneur', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Membres du staff sportif'],
            ['name' => 'Adhérent', 'category' => Grade::CATEGORY_ADHERENT, 'description' => 'Joueurs et autres membres sportifs'],
        ];

        $existing = $this->em->getRepository(Grade::class)->findAll();
        if (count($existing) > 0) {
            $io->warning('Des grades existent déjà. Supprimez-les d\'abord ou ignorez cette commande.');
            return Command::SUCCESS;
        }

        foreach ($grades as $data) {
            $grade = new Grade();
            $grade->setName($data['name']);
            $grade->setCategory($data['category']);
            $grade->setDescription($data['description']);
            $this->em->persist($grade);
        }

        $this->em->flush();
        $io->success(count($grades) . ' grades ont été insérés avec succès.');

        return Command::SUCCESS;
    }
}
