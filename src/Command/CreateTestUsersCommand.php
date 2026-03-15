<?php

namespace App\Command;

use App\Entity\Profil;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-test-users',
    description: 'Crée des comptes de test validés en base de données',
)]
class CreateTestUsersCommand extends Command
{
    public function __construct(
        private UtilisateurRepository $utilisateurRepository,
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('count', null, InputOption::VALUE_REQUIRED, 'Nombre de comptes à créer', '10')
            ->addOption('prefix', null, InputOption::VALUE_REQUIRED, 'Préfixe du pseudo/email', 'test_user')
            ->addOption('domain', null, InputOption::VALUE_REQUIRED, 'Domaine email', 'test.local')
            ->addOption('password', null, InputOption::VALUE_REQUIRED, 'Mot de passe en clair pour tous les comptes', 'Test1234!');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $count = max(1, (int) $input->getOption('count'));
        $prefix = trim((string) $input->getOption('prefix'));
        $domain = trim((string) $input->getOption('domain'));
        $plainPassword = (string) $input->getOption('password');

        if ($prefix === '' || $domain === '' || $plainPassword === '') {
            $io->error('Les options --prefix, --domain et --password sont obligatoires.');
            return Command::FAILURE;
        }

        $prenoms = ['Lucas', 'Emma', 'Noah', 'Lina', 'Hugo', 'Chloe', 'Adam', 'Sarah', 'Louis', 'Ines', 'Jules', 'Maya'];
        $noms = ['Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau', 'Simon', 'Laurent'];
        $villes = ['Nancy', 'Metz', 'Strasbourg', 'Lyon', 'Paris', 'Lille', 'Reims', 'Dijon', 'Nantes', 'Bordeaux'];
        $created = 0;
        $updated = 0;
        $rows = [];

        for ($i = 1; $i <= $count; $i++) {
            $suffix = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $prenom = $prenoms[($i - 1) % count($prenoms)];
            $nom = $noms[($i - 1) % count($noms)];
            $basePseudo = strtolower($prenom . '.' . $nom);
            $pseudo = sprintf('%s.%s', $basePseudo, $suffix);
            $email = sprintf('%s_%s@%s', strtolower($prefix), $suffix, $domain);

            $user = $this->utilisateurRepository->findOneBy(['email' => $email]);
            if (!$user instanceof Utilisateur) {
                $user = $this->utilisateurRepository->findOneBy(['pseudo' => $pseudo]);
            }

            $isNew = !$user instanceof Utilisateur;
            if ($isNew) {
                $user = new Utilisateur();
                $created++;
            } else {
                $updated++;
            }

            $user->setEmail($email);
            $user->setPseudo($pseudo);
            $user->setMdp($this->passwordHasher->hashPassword($user, $plainPassword));
            $user->setRoles(['ROLE_USER']);
            $user->setEtatCompte('ACTIF');
            $user->setIsVerified(true);
            $user->setInscriptionDecisionAt(new \DateTimeImmutable());
            $user->setInscriptionDecisionBy('script-local');
            $user->setInscriptionMotif('Validation automatique (compte de test)');
            $user->setDerniereActiviteAt(new \DateTime());

            $this->entityManager->persist($user);

            $profil = $user->getProfil();
            if (!$profil instanceof Profil) {
                $profil = new Profil();
                $profil->setIdUtilisateur($user);
                $user->setProfil($profil);
            }

            $age = 20 + ($i % 12);
            $dateNaissance = new \DateTime();
            $dateNaissance->modify(sprintf('-%d years', $age));
            $dateNaissance->modify(sprintf('-%d days', $i));
            $profil->setDateNaissance($dateNaissance);
            $profil->setGenre($i % 2 === 0 ? 'Femme' : 'Homme');
            $profil->setVille($villes[($i - 1) % count($villes)]);
            $profil->setQuartier('Centre');
            $profil->setBio(sprintf('%s %s - compte de test #%s créé automatiquement.', $prenom, $nom, $suffix));

            $this->entityManager->persist($profil);

            $rows[] = [$prenom . ' ' . $nom, $pseudo, $email, $isNew ? 'créé' : 'mis à jour'];
        }

        $adminCreated = false;
        $adminUpdated = false;
        $adminEmail = 'admin@admin.com';
        $adminPassword = 'Admin123!';
        $adminUser = $this->utilisateurRepository->findOneBy(['email' => $adminEmail]);

        if (!$adminUser instanceof Utilisateur) {
            $adminUser = new Utilisateur();
            $adminCreated = true;
        } else {
            $adminUpdated = true;
        }

        $adminPseudo = 'admin';
        $existingPseudoOwner = $this->utilisateurRepository->findOneBy(['pseudo' => $adminPseudo]);
        if ($existingPseudoOwner instanceof Utilisateur && $existingPseudoOwner->getEmail() !== $adminEmail) {
            $adminPseudo = 'admin_moderator';
        }

        $adminUser->setEmail($adminEmail);
        $adminUser->setPseudo($adminPseudo);
        $adminUser->setMdp($this->passwordHasher->hashPassword($adminUser, $adminPassword));
        $adminUser->setRoles(['ROLE_MODERATOR']);
        $adminUser->setEtatCompte('ACTIF');
        $adminUser->setIsVerified(true);
        $adminUser->setInscriptionDecisionAt(new \DateTimeImmutable());
        $adminUser->setInscriptionDecisionBy('script-local');
        $adminUser->setInscriptionMotif('Compte modérateur de test');
        $adminUser->setDerniereActiviteAt(new \DateTime());
        $this->entityManager->persist($adminUser);

        $this->entityManager->flush();

        $io->success(sprintf('%d comptes traités (%d créés, %d mis à jour).', $count, $created, $updated));
        $io->table(['Nom complet', 'Pseudo', 'Email', 'Statut'], $rows);
        $io->writeln(sprintf('Mot de passe commun: <info>%s</info>', $plainPassword));
        $io->writeln(sprintf(
            'Compte modérateur: <info>%s</info> / <info>%s</info> (%s)',
            $adminEmail,
            $adminPassword,
            $adminCreated ? 'créé' : ($adminUpdated ? 'mis à jour' : 'inchangé')
        ));

        return Command::SUCCESS;
    }
}
