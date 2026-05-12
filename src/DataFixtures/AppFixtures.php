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
                'title' => 'Saving Bikini Bottom',
                'slug' => 'saving-bikini-bottom',
                'genre' => 'comedie',
                'duration' => 91,
                'rating' => 7.4,
                'badge' => 'NOUVEAU',
                'isFeatured' => false,
                'synopsis' => 'SpongeBob et ses amis doivent sauver Bikini Bottom d\'une menace imminente.',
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

        $posterUrls = [
            'dune-part-two'      => '/proxy/image/w500/8b8R8l88Qje9dn9OE8PY05Nxl1X',
            'oppenheimer'        => '/proxy/image/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua',
            'gladiator-ii'       => '/proxy/image/w500/2cxhvwyEwRlysAmRH4iodkvo0z5',
            'wicked'             => 'https://img.leboncoin.fr/api/v1/lbcpb1/images/5b/c5/36/5bc536e33f4e5417218402da054640eb2b3c47e6.jpg?rule=ad-large',
            'the-batman'         => '/proxy/image/w500/b0PlSFdDwbyK0cf5RxwDpaOJQvQ',
            'alien-romulus'      => '/proxy/image/w500/b33nnKl1GSFbao4l3fZDDqsMx0F',
            'saving-bikini-bottom' => '/proxy/image/w500/30YnfZdMNIV7noWLdvmcJS0cbnQ',
            'interstellar'       => '/proxy/image/w500/gEU2QniE6E77NI6lCU6MxlNBvIx',
            'avatar-2'           => '/proxy/image/w500/t6HIqrRAclMCA60NsSmeqe9RmNV',
            'mission-impossible' => '/proxy/image/w500/NNxYkU70HPurnNCSiCjYAmacwm',
        ];

        $bannerUrls = [
            'dune-part-two'      => '/proxy/image/original/tmU7GeKVzu67d3JRh5nkYrXZivE',
            'oppenheimer'        => '/proxy/image/original/rLb2cwF3Pazuxaj0sRXQ037tGI1',
            'gladiator-ii'       => '/proxy/image/original/euYIwmwkmz95mnXvuf8TYOTOfFQ',
            'wicked'             => '/proxy/image/original/9IfCLNFGBKe5N7RoAiNBbPasEh0',
            'the-batman'         => '/proxy/image/original/5P8SmMzSNYikXpxil6BYzJ16611',
            'alien-romulus'      => '/proxy/image/original/9SSEUrSqhljBMzRe4aBTh17LVSQ',
            'saving-bikini-bottom' => '/proxy/image/original/avedvodAZUcwqevBfm8p4G2NziQ',
            'interstellar'       => '/proxy/image/original/xJHokMbljvjADYdit5fK5VQsXEG',
            'avatar-2'           => '/proxy/image/original/s16H6tpK2utvwpapmrhImagemg58N',
            'mission-impossible' => '/proxy/image/original/4HWAQu28e2yaWrtupFPGFkdNU7V',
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
            $movie->setPosterUrl($posterUrls[$data['slug']] ?? 'https://placehold.co/220x330/1a0000/E50914?text=' . urlencode($data['title']));
            $movie->setBannerUrl($bannerUrls[$data['slug']] ?? 'https://placehold.co/1920x800/1a0000/E50914?text=' . urlencode($data['title']));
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
        // USER ADMIN
        // ════════════════════════════════════════════════
        $hasher = new NativePasswordHasher();

        $adminUser = new User();
        $adminUser->setEmail('admin@corntime.fr');
        $adminUser->setFirstName('Admin');
        $adminUser->setLastName('CornTime');
        $adminUser->setRoles(['ROLE_ADMIN']);
        $adminUser->setPassword($hasher->hash('admin'));
        $adminUser->setPhone('+33 6 00 00 00 00');
        $manager->persist($adminUser);

        // ════════════════════════════════════════════════
        // USER TEST
        // ════════════════════════════════════════════════
        $user = new User();
        $user->setEmail('test@corntime.fr');
        $user->setFirstName('Jean');
        $user->setLastName('Dupont');
        $user->setRoles(['ROLE_USER']);
        $hashedPassword = $hasher->hash('Test1234!');
        $user->setPassword($hashedPassword);
        $user->setPhone('+33 6 12 34 56 78');
        $manager->persist($user);
        $manager->flush();
    }
}
