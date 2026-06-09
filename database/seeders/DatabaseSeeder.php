<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user1 = User::factory()->create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'jean.dupont@example.com',
        ]);
        
        $user2 = User::factory()->create([
            'nom' => 'Curie',
            'prenom' => 'Marie',
            'email' => 'marie.curie@example.com',
        ]);

        $user3 = User::factory()->create([
            'nom' => 'Turing',
            'prenom' => 'Alan',
            'email' => 'alan.turing@example.com',
        ]);

        $project1 = Project::create([
            'nomProjet' => 'Refonte Site Web',
            'dateDebut' => '2026-06-01',
            'dateFin' => '2026-09-30',
            'lienGithub' => 'https://github.com/mathys/refonte-web',
        ]);

        $project2 = Project::create([
            'nomProjet' => 'Application Mobile',
            'dateDebut' => '2026-07-01',
            'dateFin' => '2026-12-31',
            'lienGithub' => null,
        ]);

        Task::create([
            'titre' => 'Maquetter la page d\'accueil',
            'details' => 'Réaliser les wireframes de la page d\'accueil avec Figma.',
            'etat' => true,
            'priorite' => 'very high priority',
            'idProjet' => $project1->idProjet,
            'idUtilisateur' => $user1->idUtilisateur,
        ]);

        Task::create([
            'titre' => 'Développer l\'API d\'authentification',
            'details' => 'Mettre en place Laravel Sanctum et les endpoints d\'authentification.',
            'etat' => false,
            'priorite' => 'top priority',
            'idProjet' => $project1->idProjet,
            'idUtilisateur' => $user2->idUtilisateur,
        ]);

        Task::create([
            'titre' => 'Intégration du profil utilisateur',
            'details' => 'Créer les vues et le state management pour la page de profil.',
            'etat' => false,
            'priorite' => 'normal priority',
            'idProjet' => $project2->idProjet,
            'idUtilisateur' => $user3->idUtilisateur,
        ]);

        Task::create([
            'titre' => 'Rédiger les tests unitaires',
            'details' => 'Rédiger les tests pour valider les contrôleurs et les relations.',
            'etat' => false,
            'priorite' => 'low priority',
            'idProjet' => $project2->idProjet,
            'idUtilisateur' => $user1->idUtilisateur,
        ]);
    }
}
