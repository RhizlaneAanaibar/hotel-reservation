<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\Chambre;

class HotelSeeder extends Seeder
{
    public function run()
    {
        $hotelImages = [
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

        $chambreImages = [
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
        $hotelDescriptions = [
            'Un hotel confortable au style marocain, ideal pour decouvrir la ville et profiter d un sejour calme.',
            'Un riad chaleureux avec une ambiance authentique, proche des lieux incontournables et des souks.',
            'Un etablissement moderne offrant des chambres agreables, un service attentif et une atmosphere reposante.',
            'Une adresse elegante pour les voyageurs qui cherchent confort, tranquillite et hospitalite marocaine.',
            'Un hotel bien situe avec des espaces accueillants, parfait pour un sejour en famille ou entre amis.',
        ];
        $hotelNames = [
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
        $chambreDescriptions = [
            'Chambre lumineuse avec decoration marocaine, lit confortable et espace calme pour se reposer.',
            'Chambre agreable equipee pour un sejour confortable, avec une ambiance chaleureuse et soignee.',
            'Espace ideal pour les voyageurs, avec mobilier pratique, literie confortable et atmosphere paisible.',
            'Chambre spacieuse inspiree des riads marocains, parfaite pour profiter d un sejour reposant.',
            'Chambre moderne et accueillante, adaptee aux couples, familles ou voyageurs professionnels.',
        ];

        Hotel::all()->each(function ($hotel, $index) use ($hotelDescriptions, $hotelNames, $hotelImages) {
            $name = $hotelNames[$index % count($hotelNames)] . ' ' . $hotel->ville;
            $emailSlug = strtolower(str_replace(' ', '.', $name));

            $hotel->update([
                'nom' => $name,
                'telephone' => '+212 5 ' . str_pad((string) (20 + ($index % 70)), 2, '0', STR_PAD_LEFT) . ' ' .
                    str_pad((string) (10 + ($index % 80)), 2, '0', STR_PAD_LEFT) . ' ' .
                    str_pad((string) (20 + ($index % 70)), 2, '0', STR_PAD_LEFT) . ' ' .
                    str_pad((string) (30 + ($index % 60)), 2, '0', STR_PAD_LEFT),
                'email' => $emailSlug . '@riadbook.ma',
                'image' => $hotelImages[$index % count($hotelImages)],
                'description' => $hotelDescriptions[$index % count($hotelDescriptions)],
            ]);
        });

        Chambre::all()->each(function ($chambre, $index) use ($chambreDescriptions, $chambreImages) {
            $chambre->update([
                'image' => $chambreImages[$index % count($chambreImages)],
                'description' => $chambreDescriptions[$index % count($chambreDescriptions)],
                'disponible' => $index % 4 !== 0,
            ]);
        });

        if (Hotel::where('ville', 'Safi')->count() < 3) {
            Hotel::factory(3)->create(['ville' => 'Safi'])->each(function ($hotel) {
                Chambre::factory(rand(4, 8))->create([
                    'hotel_id' => $hotel->id,
                ]);
            });
        }

        Hotel::factory(30)->create()->each(function ($hotel) {

            Chambre::factory(rand(4, 9))->create([
                'hotel_id' => $hotel->id,
            ]);

        });
    }
}
