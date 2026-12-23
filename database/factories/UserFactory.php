<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** Données synthétiques pour une base de test dédiée ; aucun mot de passe partagé. */
class UserFactory extends Factory
{
    protected $model = User::class;
    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'email' => 'test-'.bin2hex(random_bytes(12)).'@example.test',
            'ville' => 'Ville de test',
            'mot_de_passe' => Hash::make(bin2hex(random_bytes(24)).'Aa8!'),
            'role' => 'beneficiaire',
            'statut' => 'actif',
        ];
    }
}
