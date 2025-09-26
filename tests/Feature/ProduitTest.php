<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Produit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\WithFaker;

class ProduitTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /** @test */
    public function un_produit_peut_etre_ajoute_avec_image()
    {
        Storage::fake('public'); // On simule le stockage public
        $file = UploadedFile::fake()->image('test.jpg');

        $response = $this->post('/dashboard/produits', [
            'nom' => 'Produit Test',
            'description' => 'Description Test',
            'prix' => 1000,
            'stock' => 5,
            'categorie' => 'Informatique',
            'image' => $file,
        ]);

        $response->assertRedirect('/dashboard/produits');

        $this->assertDatabaseHas('produits', [
            'nom' => 'Produit Test',
        ]);

        $produit = Produit::first();

        // Vérifie que l'image a bien été stockée
        Storage::disk('public')->assertExists($produit->image);
    }

    /** @test */
    public function un_produit_peut_etre_modifie()
    {
        $produit = Produit::create([
            'nom' => 'Ancien Nom',
            'description' => 'Desc',
            'prix' => 1000,
            'stock' => 5,
            'categorie' => 'Cat',
            'image' => 'test.jpg',
        ]);

        $response = $this->put("/dashboard/produits/{$produit->id}", [
            'nom' => 'Nouveau Nom',
            'description' => 'Nouvelle Description',
            'prix' => 2000,
            'stock' => 10,
            'categorie' => 'Cat',
        ]);

        $response->assertRedirect('/dashboard/produits');

        $this->assertDatabaseHas('produits', [
            'id' => $produit->id,
            'nom' => 'Nouveau Nom',
        ]);
    }

    /** @test */
    public function un_produit_peut_etre_supprime()
    {
        $produit = Produit::create([
            'nom' => 'A Supprimer',
            'description' => 'Desc',
            'prix' => 500,
            'stock' => 2,
            'categorie' => 'Cat',
            'image' => 'test.jpg',
        ]);

        $response = $this->delete("/dashboard/produits/{$produit->id}");

        $response->assertRedirect('/dashboard/produits');

        $this->assertDatabaseMissing('produits', [
            'id' => $produit->id,
        ]);
    }
}
