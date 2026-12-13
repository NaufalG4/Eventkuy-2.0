<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'rika@gmail.com'],
            [
                'name' => 'Rika Cantik',
                'no_hp' => '081234567890',
                'nomor_identitas' => '3201010101990001',
                'tanggal_lahir' => '1999-01-01',
                'jenis_kelamin' => 'perempuan',
                'password' => '12345678',
                'role_pengguna' => 'Admin',
                'status_akun' => 'Aktif',
            ]
        );

        $organizer = User::updateOrCreate(
            ['email' => 'organizer@eventkuy.test'],
            [
                'name' => 'EventKuy Organizer',
                'no_hp' => '081298765432',
                'nomor_identitas' => '3201011505950002',
                'tanggal_lahir' => '1995-05-15',
                'jenis_kelamin' => 'laki-laki',
                'password' => '12345678',
                'role_pengguna' => 'Organizer',
                'status_akun' => 'Aktif',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@eventkuy.test'],
            [
                'name' => 'Budi Santoso',
                'no_hp' => '081355556666',
                'nomor_identitas' => '3171012008000003',
                'tanggal_lahir' => '2000-08-20',
                'jenis_kelamin' => 'laki-laki',
                'password' => '12345678',
                'role_pengguna' => 'Customer',
                'status_akun' => 'Aktif',
            ]
        );

        
        $promos = [
            [
                'kode' => 'EVENTKUY20',
                'deskripsi' => 'Diskon 20% untuk semua tiket event',
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 20,
                'kuota' => 100,
                'aktif' => true,
            ],
            [
                'kode' => 'HEMAT25K',
                'deskripsi' => 'Potongan langsung Rp 25.000',
                'tipe_diskon' => 'nominal',
                'nilai_diskon' => 25000,
                'kuota' => 100,
                'aktif' => true,
            ],
            [
                'kode' => 'NEWUSER15',
                'deskripsi' => 'Promo pengguna baru diskon 15%',
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 15,
                'kuota' => 100,
                'aktif' => true,
            ],
        ];
        foreach ($promos as $promoData) {
            Promo::updateOrCreate(['kode' => $promoData['kode']], $promoData);
        }

        if (Event::count() > 0) {
            return;
        }

        $eventsData = [
            [
                'judul' => 'Besok Konser Music Fest 2026',
                'kategori_event' => 'Konser Musik',
                'deskripsi' => 'Festival musik tahunan terbesar di Jakarta dengan puluhan musisi papan atas Indonesia dan internasional.',
                'venue' => 'Stadion Gelora Bung Karno, Jakarta',
                'tanggal_event' => '2026-12-28',
                'waktu_mulai' => '14:00 - 23:00 WIB',
                'banner' => 'https://images.unsplash.com/photo-1458560871784-56d23406c091?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'VIP', 'harga' => 500000, 'deskripsi_benefit' => 'Akses area depan panggung + merchandise resmi', 'kuota' => 200, 'terjual' => 45],
                    ['nama_kategori' => 'Reguler', 'harga' => 200000, 'deskripsi_benefit' => 'Akses area festival umum', 'kuota' => 1000, 'terjual' => 320],
                ],
            ],
            [
                'judul' => 'Jakarta Indie Night',
                'kategori_event' => 'Konser Musik',
                'deskripsi' => 'Malam intim bersama band-band indie pilihan dalam suasana akustik dan visual panggung yang hangat.',
                'venue' => 'Istora Senayan, Jakarta',
                'tanggal_event' => '2027-01-10',
                'waktu_mulai' => '18:30 - 22:30 WIB',
                'banner' => 'https://images.unsplash.com/photo-1559519529-0936e4058364?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Early Bird', 'harga' => 150000, 'deskripsi_benefit' => 'Tiket masuk reguler harga hemat', 'kuota' => 300, 'terjual' => 120],
                    ['nama_kategori' => 'VIP Lounge', 'harga' => 350000, 'deskripsi_benefit' => 'Tempat duduk bernomor + snack box', 'kuota' => 100, 'terjual' => 30],
                ],
            ],
            [
                'judul' => 'Bandung Creative Tech Summit',
                'kategori_event' => 'Seminar & Tech',
                'deskripsi' => 'Konferensi teknologi, UI/UX, dan startup kreatif bersama praktisi industri digital Indonesia.',
                'venue' => 'Sabuga ITB, Bandung',
                'tanggal_event' => '2027-01-24',
                'waktu_mulai' => '09:00 - 17:00 WIB',
                'banner' => 'https://images.unsplash.com/photo-1588196749597-9ff075ee6b5b?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Student Pass', 'harga' => 100000, 'deskripsi_benefit' => 'Sertifikat digital & akses seluruh sesi', 'kuota' => 400, 'terjual' => 150],
                    ['nama_kategori' => 'Pro Pass', 'harga' => 275000, 'deskripsi_benefit' => 'Sertifikat, makan siang, & sesi networking', 'kuota' => 250, 'terjual' => 80],
                ],
            ],
            [
                'judul' => 'Senja Akustik Depok',
                'kategori_event' => 'Festival',
                'deskripsi' => 'Konser musik santai di ruang terbuka dengan berbagai tenant kuliner lokal.',
                'venue' => 'Lapangan UI, Depok',
                'tanggal_event' => '2027-02-07',
                'waktu_mulai' => '15:30 - 21:30 WIB',
                'banner' => 'https://i.pinimg.com/1200x/18/31/a3/1831a310d6a8536b7eaf1777b2ab8d3e.jpg',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Festival', 'harga' => 125000, 'deskripsi_benefit' => 'Akses area rumput & voucher minuman', 'kuota' => 600, 'terjual' => 95],
                ],
            ],
            [
                'judul' => 'Surabaya Night Run 10K',
                'kategori_event' => 'Olahraga & Hiburan',
                'deskripsi' => 'Lari malam penuh cahaya di pusat kota Surabaya lengkap dengan panggung hiburan dan medali finisher.',
                'venue' => 'Tunjungan Plaza, Surabaya',
                'tanggal_event' => '2027-01-17',
                'waktu_mulai' => '19:00 - 22:30 WIB',
                'banner' => 'https://images.unsplash.com/photo-1613936360976-8f35cf0e5461?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => '5K Fun Run', 'harga' => 175000, 'deskripsi_benefit' => 'Jersey, BIB, & medali finisher', 'kuota' => 500, 'terjual' => 210],
                    ['nama_kategori' => '10K Race', 'harga' => 250000, 'deskripsi_benefit' => 'Jersey, timing chip, & medali finisher', 'kuota' => 350, 'terjual' => 140],
                ],
            ],
            [
                'judul' => 'Jogja Cultural Light Festival',
                'kategori_event' => 'Festival',
                'deskripsi' => 'Festival lampion, seni tari kontemporer, dan pasar malam kuliner khas Yogyakarta.',
                'venue' => 'Candi Prambanan, Yogyakarta',
                'tanggal_event' => '2027-02-14',
                'waktu_mulai' => '17:00 - 22:00 WIB',
                'banner' => 'https://images.unsplash.com/photo-1567696911980-2eed69a46042?w=1200&h=800&fit=crop&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Reguler', 'harga' => 85000, 'deskripsi_benefit' => 'Tiket masuk area festival & lampion', 'kuota' => 800, 'terjual' => 310],
                    ['nama_kategori' => 'Couple Pack', 'harga' => 160000, 'deskripsi_benefit' => '2 tiket masuk + 1 lampion harapan', 'kuota' => 200, 'terjual' => 75],
                ],
            ],
            [
                'judul' => 'Bali Digital Creator Expo',
                'kategori_event' => 'Seni & Pameran',
                'deskripsi' => 'Pameran instalasi visual interaktif, workshop fotografi, dan temu kreator konten se-Asia Tenggara.',
                'venue' => 'Bali Nusa Dua Convention Center',
                'tanggal_event' => '2027-02-28',
                'waktu_mulai' => '10:00 - 20:00 WITA',
                'banner' => 'https://images.unsplash.com/photo-1780317307594-15b43d794ce6?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Day Pass', 'harga' => 120000, 'deskripsi_benefit' => 'Akses seluruh area pameran 1 hari', 'kuota' => 450, 'terjual' => 110],
                    ['nama_kategori' => 'Creator VIP', 'harga' => 390000, 'deskripsi_benefit' => 'Akses workshop eksklusif & lounge', 'kuota' => 120, 'terjual' => 42],
                ],
            ],
            [
                'judul' => 'Jakarta Jazz & Soul Evening',
                'kategori_event' => 'Konser Musik',
                'deskripsi' => 'Pertunjukan musik jazz dan soul elegan di ruang terbuka bersama musisi lintas generasi.',
                'venue' => 'Hutan Kota GBK, Jakarta',
                'tanggal_event' => '2027-03-06',
                'waktu_mulai' => '17:30 - 23:00 WIB',
                'banner' => 'https://assets.loket.com/images/ss/1793172547_WZh70P.jpg',
                'status_event' => 'Disetujui',
                'categories' => [
                    ['nama_kategori' => 'Lawn Area', 'harga' => 225000, 'deskripsi_benefit' => 'Akses area piknik musik', 'kuota' => 500, 'terjual' => 160],
                    ['nama_kategori' => 'Front Stage', 'harga' => 475000, 'deskripsi_benefit' => 'Akses area VIP dekat panggung', 'kuota' => 150, 'terjual' => 55],
                ],
            ],
            [
                'judul' => 'Nusantara Art & Stage Expo',
                'kategori_event' => 'Seni & Pameran',
                'deskripsi' => 'Pameran seni pertunjukan kontemporer dan instalasi cahaya interaktif.',
                'venue' => 'ICE BSD, Tangerang',
                'tanggal_event' => '2027-02-20',
                'waktu_mulai' => '10:00 - 21:00 WIB',
                'banner' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?auto=format&fit=crop&w=1200&q=80',
                'status_event' => 'Menunggu Moderasi',
                'categories' => [
                    ['nama_kategori' => 'Day Pass', 'harga' => 175000, 'deskripsi_benefit' => 'Akses pameran 1 hari penuh', 'kuota' => 500, 'terjual' => 0],
                ],
            ],
        ];

        $firstEvent = null;
        $firstCategory = null;

        foreach ($eventsData as $item) {
            $categories = $item['categories'];
            unset($item['categories']);
            $item['organizer_id'] = $organizer->id;

            $event = Event::create($item);

            foreach ($categories as $catData) {
                $cat = TicketCategory::create(array_merge($catData, [
                    'event_id' => $event->id,
                    'status_kategori' => 'Tersedia',
                ]));
                if (! $firstEvent) {
                    $firstEvent = $event;
                    $firstCategory = $cat;
                }
            }
        }

        if ($firstEvent && $firstCategory) {
            $order = Order::create([
                'order_number' => 'C123456789',
                'user_id' => $customer->id,
                'event_id' => $firstEvent->id,
                'ticket_category_id' => $firstCategory->id,
                'nama_pemesan' => $customer->name,
                'email_pemesan' => $customer->email,
                'no_hp_pemesan' => $customer->no_hp,
                'nomor_identitas' => $customer->nomor_identitas,
                'tanggal_lahir' => $customer->tanggal_lahir,
                'jenis_kelamin' => $customer->jenis_kelamin,
                'quantity' => 1,
                'total_harga' => $firstCategory->harga,
                'metode_pembayaran' => 'Transfer Bank',
                'status_pembayaran' => 'Sudah Bayar',
                'paid_at' => now(),
            ]);

            Ticket::create([
                'order_id' => $order->id,
                'kode_tiket' => '1GV-87H-39V',
                'status_tiket' => 'Aktif',
            ]);
        }
    }
}
