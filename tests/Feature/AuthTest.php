<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Utilisateur;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscription_utilisateur()
    {
        $response = $this->post('/inscription', [
            'nom' => 'Test User',
            'prenom' => 'Test',
            'tel' => '010203040',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertRedirect('/travail');
        $this->assertDatabaseHas('utilisateurs', ['email' => 'test@example.com']);
    }

    public function test_connexion_utilisateur()
    {
        $user = Utilisateur::create([
            'nom' => 'Test User',
            'prenom' => 'Test',
            'tel' => '010203040',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
        $response = $this->post('/connexion', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        $response->assertRedirect('/travail');
        $this->assertAuthenticatedAs($user);
    }
}
