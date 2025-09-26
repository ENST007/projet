<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase; // remet la DB à zéro après chaque test

    /** @test */
    public function la_page_connexion_s_affiche_correctement()
    {
        $response = $this->get('/connexion'); // ta route de connexion
        $response->assertStatus(200); // page accessible
        $response->assertSee('Connexion'); // vérifier qu'il y a le mot "Connexion"
    }

    /** @test */
    public function un_utilisateur_peut_se_connecter_avec_des_identifiants_valides()
    {
        // créer un utilisateur fictif
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/connexion', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/home'); // la page après connexion
        $this->assertAuthenticatedAs($user); // vérifier que l'utilisateur est authentifié
    }

    /** @test */
    public function un_utilisateur_ne_peut_pas_se_connecter_avec_des_identifiants_invalides()
    {
        $response = $this->post('/connexion', [
            'email' => 'inexistant@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(); // doit avoir une erreur de session
        $this->assertGuest(); // personne n'est connecté
    }
}
