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
            // Administration
            ['name' => 'Président', 'category' => Grade::CATEGORY_ADMINISTRATION, 'description' => 'Président de l\'association'],
            ['name' => 'Vice-Président', 'category' => Grade::CATEGORY_ADMINISTRATION, 'description' => 'Vice-président de l\'association'],
            ['name' => 'Secrétaire', 'category' => Grade::CATEGORY_ADMINISTRATION, 'description' => 'Secrétaire de l\'association'],
            ['name' => 'Trésorier', 'category' => Grade::CATEGORY_ADMINISTRATION, 'description' => 'Trésorier de l\'association'],

            // Entraîneurs
            ['name' => 'Coach Principal', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Entraîneur principal (Head Coach)'],
            ['name' => 'Coach Offensif', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Entraîneur spécialisé en attaque'],
            ['name' => 'Coach Défensif', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Entraîneur spécialisé en défense'],
            ['name' => 'Coordinateur', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Coordinateur des entraînements'],
            ['name' => 'Coach DB', 'category' => Grade::CATEGORY_ENTRAINEUR, 'description' => 'Coach des defensive backs'],

            // Adhérents
            ['name' => 'Athlète', 'category' => Grade::CATEGORY_ADHERENT, 'description' => 'Membre sportif / joueur'],
            ['name' => 'Capitaine', 'category' => Grade::CATEGORY_ADHERENT, 'description' => 'Capitaine de l\'équipe'],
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
