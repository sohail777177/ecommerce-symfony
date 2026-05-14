<?php

namespace App\Command;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crée un compte admin par défaut',
)]
class CreateAdminCommand extends Command
{
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Vérifier si l'admin existe déjà
        $existingAdmin = $this->entityManager->getRepository(Admin::class)->findOneBy(['email' => 'admin@ecommerce.com']);
        
        if ($existingAdmin) {
            $io->warning('Un compte admin existe déjà avec cet email.');
            return Command::FAILURE;
        }

        // Créer le compte admin
        $admin = new Admin();
        $admin->setPseudo('Admin Principal');
        $admin->setEmail('admin@ecommerce.com');

        // Hasher le mot de passe avec Symfony
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setMotdepasse($hashedPassword);

        // Sauvegarder en base de données
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success('Compte admin créé avec succès!');
        $io->table(
            ['Email', 'Mot de passe'],
            [['admin@ecommerce.com', 'admin123']]
        );
        $io->note('Mot de passe hashé: ' . substr($hashedPassword, 0, 30) . '...');

        return Command::SUCCESS;
    }
}
