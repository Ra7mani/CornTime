<?php

namespace App\DataFixtures;

use App\Entity\Cinema;
use App\Entity\Genre;
use App\Entity\Hall;
use App\Entity\Movie;
use App\Entity\Seat;
use App\Entity\Showtime;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\NativePasswordHasher;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ════════════════════════════════════════════════
        // GENRES (6)
        // ════════════════════════════════════════════════
        $genreData = [
            ['name' => 'Action', 'slug' => 'action'],
            ['name' => 'Drame', 'slug' => 'drame'],
            ['name' => 'Sci-Fi', 'slug' => 'sci-fi'],
            ['name' => 'Horreur', 'slug' => 'horreur'],
            ['name' => 'Comédie', 'slug' => 'comedie'],
            ['name' => 'Thriller', 'slug' => 'thriller'],
        ];

        $genres = [];
        foreach ($genreData as $data) {
            $genre = new Genre();
            $genre->setName($data['name']);
            $genre->setSlug($data['slug']);
            $genres[$data['slug']] = $genre;
            $manager->persist($genre);
        }
        $manager->flush();

        // ════════════════════════════════════════════════
        // FILMS (10)
        // ════════════════════════════════════════════════
        $moviesData = [
            [
                'title' => 'Dune: Part Two',
                'slug' => 'dune-part-two',
                'genre' => 'sci-fi',
                'duration' => 166,
                'rating' => 8.6,
                'badge' => 'TOP',
                'isFeatured' => true,
                'synopsis' => 'Paul Atreides s\'unit aux Fremen pour mener une guerre de vengeance contre ceux qui ont tué sa famille sur Arrakis.',
            ],
            [
                'title' => 'Oppenheimer',
                'slug' => 'oppenheimer',
                'genre' => 'drame',
                'duration' => 182,
                'rating' => 8.4,
                'badge' => null,
                'isFeatured' => true,
                'synopsis' => 'La vie du physicien J. Robert Oppenheimer et son rôle dans le projet Manhattan.',
            ],
            [
                'title' => 'Gladiator II',
                'slug' => 'gladiator-ii',
                'genre' => 'action',
                'duration' => 148,
                'rating' => 7.2,
                'badge' => null,
                'isFeatured' => true,
                'synopsis' => 'Lucilla cherche un héros pour combattre dans l\'arène romaine.',
            ],
            [
                'title' => 'Wicked',
                'slug' => 'wicked',
                'genre' => 'comedie',
                'duration' => 160,
                'rating' => 7.9,
                'badge' => 'NOUVEAU',
                'isFeatured' => false,
                'synopsis' => 'L\'histoire de la Wicked Witch of the West et son amitié avec Glinda.',
            ],
            [
                'title' => 'The Batman',
                'slug' => 'the-batman',
                'genre' => 'action',
                'duration' => 176,
                'rating' => 7.7,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'Batman enquête sur un tueur en série qui cible Gotham.',
            ],
            [
                'title' => 'Alien: Romulus',
                'slug' => 'alien-romulus',
                'genre' => 'horreur',
                'duration' => 119,
                'rating' => 7.3,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'Un groupe de colonisateurs doit combattre un alien mortel.',
            ],
            [
                'title' => 'Joker 2',
                'slug' => 'joker-2',
                'genre' => 'thriller',
                'duration' => 138,
                'rating' => 5.4,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'Arthur Fleck continue son ascension chaotique dans Gotham.',
            ],
            [
                'title' => 'Interstellar',
                'slug' => 'interstellar',
                'genre' => 'sci-fi',
                'duration' => 169,
                'rating' => 8.6,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'Des astronautes traversent un trou de ver pour sauver l\'humanité.',
            ],
            [
                'title' => 'Avatar 2',
                'slug' => 'avatar-2',
                'genre' => 'sci-fi',
                'duration' => 192,
                'rating' => 7.6,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'La famille Sully fuit et se bat pour survivre sur Pandora.',
            ],
            [
                'title' => 'Mission Impossible',
                'slug' => 'mission-impossible',
                'genre' => 'action',
                'duration' => 163,
                'rating' => 7.8,
                'badge' => null,
                'isFeatured' => false,
                'synopsis' => 'Ethan Hunt doit accomplir une mission impossible pour sauver le monde.',
            ],
        ];

        $movies = [];
        foreach ($moviesData as $data) {
            $movie = new Movie();
            $movie->setTitle($data['title']);
            $movie->setSlug($data['slug']);
            $movie->setGenre($genres[$data['genre']]);
            $movie->setDuration($data['duration']);
            $movie->setRating($data['rating']);
            $movie->setBadge($data['badge']);
            $movie->setIsFeatured($data['isFeatured']);
            $movie->setSynopsis($data['synopsis']);
            $movie->setPosterUrl('https://via.placeholder.com/220x330?text=' . urlencode($data['title']));
            $movie->setBannerUrl('https://via.placeholder.com/1920x800?text=' . urlencode($data['title']));
            $movie->setReleaseDate(new \DateTime('2024-01-01'));
            $movies[$data['slug']] = $movie;
            $manager->persist($movie);
        }
        $manager->flush();

        // ════════════════════════════════════════════════
        // CINEMA (1)
        // ════════════════════════════════════════════════
        $cinema = new Cinema();
        $cinema->setName('CornTime Cinémas');
        $cinema->setAddress('12 Avenue des Films');
        $cinema->setCity('Paris');
        $cinema->setPhone('+33 1 23 45 67 89');
        $manager->persist($cinema);
        $manager->flush();

        // ════════════════════════════════════════════════
        // HALLS (3) + SEATS
        // ════════════════════════════════════════════════
        $hallsConfig = [
            ['name' => 'Salle 1', 'totalSeats' => 120],
            ['name' => 'Salle 2', 'totalSeats' => 80],
            ['name' => 'Salle VIP', 'totalSeats' => 40],
        ];

        $halls = [];
        foreach ($hallsConfig as $hallData) {
            $hall = new Hall();
            $hall->setName($hallData['name']);
            $hall->setTotalSeats($hallData['totalSeats']);
            $hall->setCinema($cinema);
            $halls[] = $hall;
            $manager->persist($hall);

            // Générer les sièges pour cette salle
            $seatsPerRow = 10;
            $rowCount = (int) ceil($hallData['totalSeats'] / $seatsPerRow);
            $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];

            for ($r = 0; $r < $rowCount; $r++) {
                $rowLabel = $rows[$r] ?? 'X';
                for ($s = 1; $s <= $seatsPerRow; $s++) {
                    $seat = new Seat();
                    $seat->setRowLabel($rowLabel);
                    $seat->setSeatNumber($s);
                    $seat->setHall($hall);
                    // Rangées A-B sont VIP, reste standard
                    $seat->setType(in_array($rowLabel, ['A', 'B']) ? 'vip' : 'standard');
                    $manager->persist($seat);
                }
            }
        }
        $manager->flush();

        // ════════════════════════════════════════════════
        // SHOWTIMES (3 par film sur 7 jours)
        // ════════════════════════════════════════════════
        $times = ['14:00', '17:30', '20:45'];
        $languages = ['VF', 'VOST', 'VF 3D'];
        $dayOffset = 0;

        foreach ($movies as $movie) {
            foreach ($halls as $hallIdx => $hall) {
                foreach ($times as $timeIdx => $time) {
                    $showtime = new Showtime();
                    [$hour, $min] = explode(':', $time);
                    $startDateTime = (new \DateTime())
                        ->add(new \DateInterval('P' . ($dayOffset % 7) . 'D'))
                        ->setTime((int) $hour, (int) $min);
                    $endDateTime = clone $startDateTime;
                    $endDateTime->add(new \DateInterval('PT' . $movie->getDuration() . 'M'));

                    $showtime->setStartTime($startDateTime);
                    $showtime->setEndTime($endDateTime);
                    $showtime->setMovie($movie);
                    $showtime->setHall($hall);
                    $showtime->setLanguage($languages[$timeIdx % count($languages)]);

                    // Prix: 12.50€ standard, 15.00€ VIP (pour la Salle VIP)
                    $showtime->setPrice($hallIdx === 2 ? 15.00 : 12.50);

                    $manager->persist($showtime);
                    $dayOffset++;
                }
            }
        }
        $manager->flush();

        // ════════════════════════════════════════════════
        // USER TEST
        // ════════════════════════════════════════════════
        $user = new User();
        $user->setEmail('test@corntime.fr');
        $user->setFirstName('Jean');
        $user->setLastName('Dupont');
        $user->setRoles(['ROLE_USER']);
        $hasher = new NativePasswordHasher();
        $hashedPassword = $hasher->hash('Test1234!');
        $user->setPassword($hashedPassword);
        $user->setPhone('+33 6 12 34 56 78');
        $manager->persist($user);
        $manager->flush();
    }
}
