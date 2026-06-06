<?php

namespace Database\Factories;

use App\Models\Chambre;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Hotel;
/**
 * @extends Factory<Chambre>
 */
class ChambreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

 public function definition(): array
{
    $images = [
        'https://unsplash.com/photos/OR3ToX4bgKs/download?force=true&w=900',
        'https://unsplash.com/photos/sGpCUTh3ljE/download?force=true&w=900',
        'https://unsplash.com/photos/RBbK4p-M7tI/download?force=true&w=900',
        'https://unsplash.com/photos/U66rKiBZ7SI/download?force=true&w=900',
        'https://unsplash.com/photos/6QZbfl-NAWM/download?force=true&w=900',
        'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=900&q=80',
        'https://images.unsplash.com/photo-1560448075-bb485b067938?w=900&q=80',
        'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=900&q=80',
        'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900&q=80',
        'https://images.unsplash.com/photo-1615873968403-89e068629265?w=900&q=80',
        'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=900&q=80',
        'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900&q=80',
        'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=900&q=80',
        'https://images.unsplash.com/photo-1598928636135-d146006ff4be?w=900&q=80',
        'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=900&q=80',
    ];
    $descriptions = [
        'Chambre lumineuse avec decoration marocaine, lit confortable et espace calme pour se reposer.',
        'Chambre agreable equipee pour un sejour confortable, avec une ambiance chaleureuse et soignee.',
        'Espace ideal pour les voyageurs, avec mobilier pratique, literie confortable et atmosphere paisible.',
        'Chambre spacieuse inspiree des riads marocains, parfaite pour profiter d un sejour reposant.',
        'Chambre moderne et accueillante, adaptee aux couples, familles ou voyageurs professionnels.',
    ];

    return [
        'hotel_id' => Hotel::factory(),
        'numero' => $this->faker->buildingNumber(),
        'type' => $this->faker->randomElement(['simple','double','suite','familiale']),
        'prix' => $this->faker->numberBetween(300, 1800),
        'capacite' => $this->faker->numberBetween(1, 5),
        'description' => $this->faker->randomElement($descriptions),
        'image' => $this->faker->randomElement($images),
        'disponible' => $this->faker->boolean(75),
    ];
}
}
