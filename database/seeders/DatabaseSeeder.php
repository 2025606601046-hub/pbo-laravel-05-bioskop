<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Studio;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Zahra Naila Fauziah (Kurator)',
            'email'    => 'admin@layarnusantara.id',
            'phone'    => '081234567890',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $penonton1 = User::create([
            'name'     => 'Raka Pratama',
            'email'    => 'user@layarnusantara.id',
            'phone'    => '082198765432',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);

        $penonton2 = User::create([
            'name'     => 'Nadia Larasati',
            'email'    => 'nadia@layarnusantara.id',
            'phone'    => '085711223344',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);

        $studio1 = Studio::create([
            'name'          => 'Studio 1 - LayarNusantara Cinema',
            'theater_type'  => 'Micro Cinema',
            'rows_count'    => 6,
            'cols_count'    => 8,
            'premiere_rows' => 'A,B',
            'sound_system'  => 'Dolby Atmos 7.1',
        ]);

        $studio2 = Studio::create([
            'name'          => 'Teater Besar TIM - Jakarta',
            'theater_type'  => 'Blackbox Stage',
            'rows_count'    => 6,
            'cols_count'    => 10,
            'premiere_rows' => 'A,B',
            'sound_system'  => 'Acoustic Stage Array 360',
        ]);

        $studio3 = Studio::create([
            'name'          => 'Graha Bhakti Budaya & Art Hall',
            'theater_type'  => 'Art House Hall',
            'rows_count'    => 7,
            'cols_count'    => 10,
            'premiere_rows' => 'A,B',
            'sound_system'  => 'Meyer Sound Theater Precision',
        ]);

        $filmsData = [
            ['title' => 'Desember Jani', 'director' => 'Kolektif Sinema Nusantara', 'category' => 'Film Indie', 'genre' => 'Drama Keluarga', 'duration_minutes' => 114, 'age_rating' => 'SU', 'synopsis' => 'Kisah hangat keluarga di penghujung tahun. Rilis 10 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-12', 'start_time' => '14:30:00', 'base_price' => 45000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 10 Desember 2026.'],
            ['title' => 'Sara', 'director' => 'Ismail Basbeth', 'category' => 'Film Indie', 'genre' => 'Drama', 'duration_minutes' => 99, 'age_rating' => '17+', 'synopsis' => 'Perjalanan emosional pulang ke desa kelahiran merawat ibu. Rilis 10 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-12', 'start_time' => '17:00:00', 'base_price' => 45000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 10 Desember 2026.'],
            ['title' => 'Pok Ame Ame', 'director' => 'Sutradara Horor Indonesia', 'category' => 'Film Indie', 'genre' => 'Horor Misteri', 'duration_minutes' => 105, 'age_rating' => '17+', 'synopsis' => 'Lagu permainan masa kecil berubah menjadi teror mencekam. Rilis 10 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-12', 'start_time' => '20:00:00', 'base_price' => 50000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 10 Desember 2026.'],
            ['title' => '12 Mile: Guiding the Archipelago', 'director' => 'Tim Dokumenter Maritim', 'category' => 'Dokumenter', 'genre' => 'Biopik Sejarah', 'duration_minutes' => 120, 'age_rating' => 'SU', 'synopsis' => 'Biopik sejarah penjaga mercusuar dan navigator laut Nusantara. Rilis Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-13', 'start_time' => '15:00:00', 'base_price' => 45000, 'studio_id' => $studio3->id, 'curator_note' => 'Rilis Desember 2026.'],
            ['title' => '3726 MDPL', 'director' => 'Hestu Saputra', 'category' => 'Film Indie', 'genre' => 'Drama Romantis', 'duration_minutes' => 118, 'age_rating' => '13+', 'synopsis' => 'Kisah pendaki muda di puncak Rinjani 3726 MDPL. Rilis 3 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-13', 'start_time' => '18:30:00', 'base_price' => 50000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 3 Desember 2026.'],
            ['title' => 'Hajatan Setan', 'director' => 'Komedi Layar Lebar', 'category' => 'Film Indie', 'genre' => 'Horor Komedi', 'duration_minutes' => 102, 'age_rating' => '13+', 'synopsis' => 'Pesta pernikahan kampung kacau akibat tenda hajatan di persimpangan gaib. Rilis 3 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-14', 'start_time' => '19:00:00', 'base_price' => 45000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 3 Desember 2026.'],
            ['title' => 'Meja Tanpa Laci', 'director' => 'Studio Thriller Jakarta', 'category' => 'Film Indie', 'genre' => 'Drama Misteri/Thriller', 'duration_minutes' => 108, 'age_rating' => '17+', 'synopsis' => 'Arsiparis menemukan pesan tersembunyi di balik meja kerja tua. Rilis 3 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-14', 'start_time' => '21:00:00', 'base_price' => 45000, 'studio_id' => $studio3->id, 'curator_note' => 'Rilis 3 Desember 2026.'],
            ['title' => 'Yang Datang dan Yang Pergi', 'director' => 'Sineas Independen Jogja', 'category' => 'Film Indie', 'genre' => 'Drama', 'duration_minutes' => 96, 'age_rating' => '13+', 'synopsis' => 'Potret pertemuan singkat di kedai kopi stasiun menjelang akhir tahun. Rilis 3 Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-15', 'start_time' => '16:00:00', 'base_price' => 40000, 'studio_id' => $studio1->id, 'curator_note' => 'Rilis 3 Desember 2026.'],
            ['title' => 'Ratu Petaka', 'director' => 'Kimo & Kolektif Horor', 'category' => 'Film Indie', 'genre' => 'Horor', 'duration_minutes' => 110, 'age_rating' => '17+', 'synopsis' => 'Kutukan mahkota pusaka keraton kuno menuntut tumbal pewarisnya. Rilis Awal Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-15', 'start_time' => '19:30:00', 'base_price' => 50000, 'studio_id' => $studio1->id, 'curator_note' => 'Awal Desember 2026.'],
            ['title' => 'Violent Night 2', 'director' => 'Tommy Wirkola', 'category' => 'Film Indie', 'genre' => 'Aksi Komedi Gelap', 'duration_minutes' => 115, 'age_rating' => '21+', 'synopsis' => 'Sekuel aksi komedi gelap penuh adrenalin saat liburan akhir tahun. Rilis Awal Desember 2026.', 'poster_url' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-16', 'start_time' => '21:15:00', 'base_price' => 55000, 'studio_id' => $studio3->id, 'curator_note' => 'Awal Desember 2026.'],
        ];

        $firstSchedule = null;
        foreach ($filmsData as $idx => $item) {
            $film = Film::create([
                'title'            => $item['title'],
                'director'         => $item['director'],
                'category'         => $item['category'],
                'genre'            => $item['genre'],
                'duration_minutes' => $item['duration_minutes'],
                'age_rating'       => $item['age_rating'],
                'synopsis'         => $item['synopsis'],
                'poster_url'       => $item['poster_url'],
                'status'           => $item['status'],
            ]);

            $schedule = Schedule::create([
                'film_id'      => $film->id,
                'studio_id'    => $item['studio_id'],
                'show_date'    => $item['show_date'],
                'start_time'   => $item['start_time'],
                'base_price'   => $item['base_price'],
                'curator_note' => $item['curator_note'],
            ]);

            if ($idx === 0) {
                $firstSchedule = $schedule;
            }
        }

        $theatersData = [
            ['title' => 'Omnibus Teater Perang Djawa: 6 Fragmen dalam Satu Hari', 'director' => 'Komunitas Teater Bandung', 'category' => 'Teater Panggung', 'genre' => 'Teater Sejarah & Omnibus', 'duration_minutes' => 180, 'age_rating' => '13+', 'synopsis' => 'Pementasan 6 fragmen drama sejarah Perang Djawa. Pentas 4-5 Desember 2026, Bandung.', 'poster_url' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=600&q=80', 'status' => 'archived', 'show_date' => '2026-12-05', 'start_time' => '15:00:00', 'base_price' => 75000, 'studio_id' => $studio2->id, 'curator_note' => '4-5 Desember 2026, Bandung.'],
            ['title' => 'Musikal Sidik', 'director' => 'Produksi Teater Musikal TIM', 'category' => 'Teater Panggung', 'genre' => 'Teater Musikal', 'duration_minutes' => 135, 'age_rating' => 'SU', 'synopsis' => 'Drama musikal tentang pencarian jejak kebenaran. Pentas 4-6 Desember 2026, Teater Besar TIM, Jakarta.', 'poster_url' => 'https://images.unsplash.com/photo-1503095396549-807759245b35?auto=format&fit=crop&w=600&q=80', 'status' => 'archived', 'show_date' => '2026-12-06', 'start_time' => '19:30:00', 'base_price' => 100000, 'studio_id' => $studio2->id, 'curator_note' => '4-6 Desember 2026, Teater Besar TIM, Jakarta.'],
            ['title' => 'Musikal Senja Teduh Pelita', 'director' => 'Sanggar Seni Pelita Jakarta', 'category' => 'Teater Panggung', 'genre' => 'Teater Musikal Puitis', 'duration_minutes' => 140, 'age_rating' => 'SU', 'synopsis' => 'Kisah musikal tentang harapan di bawah cahaya pelita senja. Pentas 5-13 Desember 2026, Graha Bhakti Budaya TIM, Jakarta.', 'poster_url' => 'https://images.unsplash.com/photo-1514306191717-452ec28c7814?auto=format&fit=crop&w=600&q=80', 'status' => 'now_showing', 'show_date' => '2026-12-13', 'start_time' => '19:30:00', 'base_price' => 95000, 'studio_id' => $studio3->id, 'curator_note' => '5-13 Desember 2026, Graha Bhakti Budaya TIM, Jakarta.'],
            ['title' => 'Kala Senja: Pesan dari Masa Depan', 'director' => 'Teater Eksperimental Jakarta', 'category' => 'Teater Panggung', 'genre' => 'Teater Fiksi Ilmiah', 'duration_minutes' => 110, 'age_rating' => '13+', 'synopsis' => 'Pertunjukan panggung dialog lintas generasi tentang masa depan bumi. Pentas 9 Desember 2026, Jakarta.', 'poster_url' => 'https://images.unsplash.com/photo-1460723237483-7a6dc9d0b212?auto=format&fit=crop&w=600&q=80', 'status' => 'archived', 'show_date' => '2026-12-09', 'start_time' => '20:00:00', 'base_price' => 80000, 'studio_id' => $studio2->id, 'curator_note' => '9 Desember 2026, Jakarta.'],
            ['title' => 'Berita Acara dari Kepala, Mata dan Lutut', 'director' => 'Kolektif Teater Makassar', 'category' => 'Teater Panggung', 'genre' => 'Teater Tubuh & Monolog', 'duration_minutes' => 95, 'age_rating' => '17+', 'synopsis' => 'Eksplorasi teater tubuh dan satire sosial. Pentas Akhir Desember 2026, Makassar.', 'poster_url' => 'https://images.unsplash.com/photo-1507924538820-ede94a04019d?auto=format&fit=crop&w=600&q=80', 'status' => 'coming_soon', 'show_date' => '2026-12-27', 'start_time' => '19:30:00', 'base_price' => 70000, 'studio_id' => $studio2->id, 'curator_note' => 'Akhir Desember 2026, Makassar.'],
        ];

        $secondSchedule = null;
        foreach ($theatersData as $tItem) {
            $theater = Film::create([
                'title'            => $tItem['title'],
                'director'         => $tItem['director'],
                'category'         => $tItem['category'],
                'genre'            => $tItem['genre'],
                'duration_minutes' => $tItem['duration_minutes'],
                'age_rating'       => $tItem['age_rating'],
                'synopsis'         => $tItem['synopsis'],
                'poster_url'       => $tItem['poster_url'],
                'status'           => $tItem['status'],
            ]);

            $sch = Schedule::create([
                'film_id'      => $theater->id,
                'studio_id'    => $tItem['studio_id'],
                'show_date'    => $tItem['show_date'],
                'start_time'   => $tItem['start_time'],
                'base_price'   => $tItem['base_price'],
                'curator_note' => $tItem['curator_note'],
            ]);

            if ($tItem['title'] === 'Musikal Senja Teduh Pelita') {
                $secondSchedule = $sch;
            }
        }

        Promo::create([
            'code'             => 'DESEMBER20',
            'title'            => 'Promo Akhir Tahun Sinema & Teater 20%',
            'discount_percent' => 20,
            'max_discount'     => 25000,
            'min_purchase'     => 40000,
            'quota'            => 100,
            'valid_until'      => '2026-12-31',
            'is_active'        => true,
        ]);

        Promo::create([
            'code'             => 'TEATERMAHASISWA',
            'title'            => 'Promo Mahasiswa & Komunitas Seni 30%',
            'discount_percent' => 30,
            'max_discount'     => 35000,
            'min_purchase'     => 50000,
            'quota'            => 50,
            'valid_until'      => '2026-12-31',
            'is_active'        => true,
        ]);

        $service = new ReservationService();
        if ($firstSchedule) {
            $service->createReservation($penonton1->id, $firstSchedule, ['A3', 'A4', 'C4'], 'DESEMBER20');
        }
        if ($secondSchedule) {
            $service->createReservation($penonton2->id, $secondSchedule, ['B2', 'B3'], null);
        }
    }
}
