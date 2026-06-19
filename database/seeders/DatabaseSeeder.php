<?php

namespace Database\Seeders;

use App\Models\Market;
use App\Models\User;
use App\Models\ChatMessage;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin & Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@tarungisu.com'],
            [
                'name' => 'King of Vibes',
                'password' => Hash::make('password'),
                'hype_coins' => 1000000,
                'is_premium' => true,
                'is_admin' => true,
            ]
        );

        $users = [];
        $names = ['DegenTrader', 'CryptoBro', 'FomoKing', 'DiamondHands'];
        foreach ($names as $name) {
            $users[] = User::firstOrCreate(
                ['email' => strtolower($name) . '@example.com'],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'hype_coins' => rand(1000, 50000),
                    'is_premium' => rand(0, 1) == 1,
                    'is_admin' => false,
                ]
            );
        }

        // 2. Create Markets
        $marketsData = [
            // Isu Politik & Unjuk Rasa Terkini (Kawal Putusan MK & RUU Pilkada)
            ['title' => 'Apakah DPR RI akan resmi membatalkan pengesahan revisi UU Pilkada setelah gelombang protes massa?', 'category' => 'Politik', 'pool_yes' => 850000, 'pool_no' => 150000, 'status' => 'active', 'ref_url' => 'https://nasional.kompas.com/', 'ref_name' => 'Kompas Nasional'],
            ['title' => 'Apakah KPU akan segera menerbitkan PKPU baru yang sepenuhnya mengadopsi putusan Mahkamah Konstitusi?', 'category' => 'Politik', 'pool_yes' => 500000, 'pool_no' => 350000, 'status' => 'active', 'ref_url' => 'https://news.detik.com/', 'ref_name' => 'Detik News'],
            ['title' => 'Apakah aparat kepolisian akan menetapkan tersangka baru terkait insiden kekerasan saat demo mahasiswa di Senayan?', 'category' => 'Politik', 'pool_yes' => 200000, 'pool_no' => 450000, 'status' => 'active', 'ref_url' => 'https://www.cnnindonesia.com/', 'ref_name' => 'CNN Indonesia'],
            ['title' => 'Apakah Presiden akan memberikan pernyataan pers resmi menanggapi tuntutan demonstran \'Peringatan Darurat\'?', 'category' => 'Politik', 'pool_yes' => 600000, 'pool_no' => 200000, 'status' => 'active', 'ref_url' => 'https://tirto.id/', 'ref_name' => 'Tirto.id'],
            ['title' => 'Apakah ada menteri dari kabinet petahana yang akan mengundurkan diri pasca polemik RUU Pilkada?', 'category' => 'Politik', 'pool_yes' => 150000, 'pool_no' => 800000, 'status' => 'active', 'ref_url' => 'https://www.cnbcindonesia.com/', 'ref_name' => 'CNBC Indonesia'],
            ['title' => 'Apakah DPR akan menjadwalkan ulang rapat paripurna RUU Pilkada dalam masa sidang ini?', 'category' => 'Politik', 'pool_yes' => 90000, 'pool_no' => 700000, 'status' => 'active', 'ref_url' => 'https://www.kompas.tv/', 'ref_name' => 'Kompas TV'],
            ['title' => 'Apakah elemen buruh akan menggelar mogok kerja nasional sebagai bentuk protes lanjutan?', 'category' => 'Politik', 'pool_yes' => 350000, 'pool_no' => 450000, 'status' => 'active', 'ref_url' => 'https://www.suara.com/', 'ref_name' => 'Suara.com'],

            // Isu Ekonomi Kontroversial
            ['title' => 'Apakah pemerintah akan menunda rencana kenaikan PPN menjadi 12% pada tahun depan?', 'category' => 'Ekonomi', 'pool_yes' => 600000, 'pool_no' => 400000, 'status' => 'active', 'ref_url' => 'https://bisnis.tempo.co/', 'ref_name' => 'Tempo Bisnis'],
            ['title' => 'Apakah aturan pembatasan pembelian BBM bersubsidi (Pertalite) akan mulai diterapkan bulan depan?', 'category' => 'Ekonomi', 'pool_yes' => 750000, 'pool_no' => 250000, 'status' => 'active', 'ref_url' => 'https://finance.detik.com/', 'ref_name' => 'Detik Finance'],
            ['title' => 'Apakah polemik pemotongan gaji pekerja untuk program Tapera akan dibatalkan tahun ini?', 'category' => 'Ekonomi', 'pool_yes' => 850000, 'pool_no' => 120000, 'status' => 'active', 'ref_url' => 'https://ekonomi.bisnis.com/', 'ref_name' => 'Bisnis.com'],

            // Isu Lainnya
            ['title' => 'Apakah harga Bitcoin akan menyentuh level $100.000 sebelum akhir tahun menurut data CoinMarketCap?', 'category' => 'Crypto', 'pool_yes' => 500000, 'pool_no' => 450000, 'status' => 'active', 'ref_url' => 'https://coinmarketcap.com/', 'ref_name' => 'CoinMarketCap'],
            ['title' => 'Apakah Timnas Indonesia akan mengamankan tiket putaran final Piala Dunia 2026?', 'category' => 'Olahraga', 'pool_yes' => 250000, 'pool_no' => 50000, 'status' => 'active', 'ref_url' => 'https://www.pssi.org/', 'ref_name' => 'PSSI'],

            // Resolved markets (History)
            ['title' => 'Apakah Mahkamah Konstitusi akan mengabulkan gugatan terkait batas usia minimal calon kepala daerah?', 'category' => 'Politik', 'pool_yes' => 800000, 'pool_no' => 200000, 'status' => 'resolved', 'outcome' => 'no', 'ref_url' => 'https://www.mkri.id/', 'ref_name' => 'MK RI'],
            ['title' => 'Apakah pemerintah akan secara resmi mencabut blokir terhadap platform TikTok Shop?', 'category' => 'Ekonomi', 'pool_yes' => 70000, 'pool_no' => 250000, 'status' => 'resolved', 'outcome' => 'yes', 'ref_url' => 'https://www.kemendag.go.id/', 'ref_name' => 'Kemendag'],
        ];

        foreach ($marketsData as $index => $data) {
            $virtualPool = 1000;
            $totalPool = ($data['pool_yes'] + $virtualPool) + ($data['pool_no'] + $virtualPool);
            $priceYes = round((($data['pool_yes'] + $virtualPool) / $totalPool) * 100);
            
            $priceYes = max(1, min(99, $priceYes));
            $priceNo = 100 - $priceYes;

            // Generate some random images based on category
            $imageMap = [
                'Crypto' => 'https://images.unsplash.com/photo-1518546305927-5a555bb7020d?q=80&w=800&auto=format&fit=crop',
                'Politik' => 'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?q=80&w=800&auto=format&fit=crop',
                'Ekonomi' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?q=80&w=800&auto=format&fit=crop',
                'Hiburan' => 'https://images.unsplash.com/photo-1603190287605-e6ade32fa852?q=80&w=800&auto=format&fit=crop',
                'Olahraga' => 'https://images.unsplash.com/photo-1518605368461-1ee511687286?q=80&w=800&auto=format&fit=crop',
            ];

            $market = Market::create([
                'title' => $data['title'],
                'description' => 'Pasar prediksi untuk ' . $data['title'],
                'category' => $data['category'] ?? 'Umum',
                'status' => $data['status'],
                'end_time' => Carbon::now()->addDays(rand(1, 60)),
                'pool_yes' => $data['pool_yes'],
                'pool_no' => $data['pool_no'],
                'current_price_yes' => $priceYes,
                'current_price_no' => $priceNo,
                'resolved_outcome' => $data['outcome'] ?? null,
                'image_url' => $imageMap[$data['category']] ?? null,
                'reference_url' => $data['ref_url'] ?? null,
                'reference_name' => $data['ref_name'] ?? null,
            ]);

            // Add Price History (Random Walk for the chart)
            $historyPoints = 30;
            $now = time();
            $interval = 3600; // 1 hour intervals
            
            $simPriceYes = rand(20, 80);
            
            for ($i = $historyPoints; $i >= 0; $i--) {
                $change = rand(-5, 5);
                $simPriceYes = max(1, min(99, $simPriceYes + $change));
                $simPriceNo = 100 - $simPriceYes;
                
                if ($i === 0) {
                    $simPriceYes = $priceYes;
                    $simPriceNo = $priceNo;
                }
                
                $timestamp = $now - ($i * $interval);
                
                \App\Models\MarketPriceHistory::create([
                    'market_id' => $market->id,
                    'price_yes' => $simPriceYes,
                    'price_no' => $simPriceNo,
                    'created_at' => Carbon::createFromTimestamp($timestamp),
                    'updated_at' => Carbon::createFromTimestamp($timestamp),
                ]);
            }

            // Add some positions
            foreach ($users as $user) {
                if (rand(0, 2) == 1) {
                    $type = rand(0, 1) == 1 ? 'yes' : 'no';
                    Position::create([
                        'user_id' => $user->id,
                        'market_id' => $market->id,
                        'type' => $type,
                        'shares' => rand(100, 5000),
                        'average_buy_price' => rand(20, 80),
                    ]);
                }
            }
        }
    }
}
