<?php

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $villes = [
            'Marrakech',
            'Casablanca',
            'Rabat',
            'Fes',
            'Tanger',
            'Agadir',
            'Essaouira',
            'Chefchaouen',
            'Meknes',
            'Ouarzazate',
            'Tetouan',
            'Ifrane',
            'El Jadida',
            'Dakhla',
            'Merzouga',
            'Safi',
        ];
        $images = [
            'https://unsplash.com/photos/DBGVh2VrXmc/download?force=true&w=900',
            'https://unsplash.com/photos/lBPwkc0g3Bo/download?force=true&w=900',
            'https://unsplash.com/photos/kl8qwZHCuL0/download?force=true&w=900',
            'https://unsplash.com/photos/ZmE3lcRSsdQ/download?force=true&w=900',
            'https://unsplash.com/photos/KdMNrs40q_8/download?force=true&w=900',
            'https://unsplash.com/photos/wZxH9XnaHMU/download?force=true&w=900',
            'https://images.unsplash.com/photo-1548013146-72479768bada?w=900&q=80',
            'https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e?w=900&q=80',
            'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=900&q=80',
            'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=900&q=80',
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=900&q=80',
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=900&q=80',
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900&q=80',
            'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900&q=80',
            'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900&q=80',
        ];
        $noms = [
            'Hotel El Mostakbal',
            'Hotel Farah',
            'Hotel Al Amal',
            'Hotel Atlas',
            'Hotel Zerktouni',
            'Hotel Bab Mansour',
            'Hotel Mogador',
            'Hotel Al Madina',
            'Hotel Riad Salam',
            'Hotel Toubkal',
            'Hotel La Kasbah',
            'Hotel Al Andalous',
            'Hotel Les Jardins',
            'Hotel Safi Palace',
            'Hotel Meriem',
            'Hotel Menara',
            'Hotel Majorelle',
            'Hotel Marina Bay',
            'Hotel Medina View',
            'Hotel Oasis',
        ];
        $descriptions = [
            'Un hotel confortable au style marocain, ideal pour decouvrir la ville et profiter d un sejour calme.',
            'Un riad chaleureux avec une ambiance authentique, proche des lieux incontournables et des souks.',
            'Un etablissement moderne offrant des chambres agreables, un service attentif et une atmosphere reposante.',
            'Une adresse elegante pour les voyageurs qui cherchent confort, tranquillite et hospitalite marocaine.',
            'Un hotel bien situe avec des espaces accueillants, parfait pour un sejour en famille ou entre amis.',
        ];

        $nom = $this->faker->randomElement($noms);
        $ville = $this->faker->randomElement($villes);
        $emailSlug = strtolower(str_replace(' ', '.', $nom . '.' . $ville));

        return [
            'nom' => $nom,
            'adresse' => $this->faker->streetAddress,
            'ville' => $ville,
            'pays' => 'Maroc',
            'description' => $this->faker->randomElement($descriptions),
            'etoiles' => $this->faker->numberBetween(1, 5),
            'telephone' => '+212 5 ' . $this->faker->numberBetween(20, 99) . ' ' . $this->faker->numberBetween(10, 99) . ' ' . $this->faker->numberBetween(10, 99) . ' ' . $this->faker->numberBetween(10, 99),
            'email' => $emailSlug . '@riadbook.ma',
            'image' => $this->faker->randomElement($images),
            'actif' => true,
        ];
    }
}
