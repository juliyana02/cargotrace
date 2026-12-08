<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\Cities;
use App\Support\Pricing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        // ---- Pengguna: 1 admin, 4 pelanggan, 3 kurir, 1 staf gudang (kata sandi semua: password) ----
        $admin = User::create([
            'name' => 'Juliyana', 'email' => 'admin@cargotrace.test',
            'password' => 'password', 'role' => 'admin', 'phone' => '0812-3456-7890',
        ]);

        $customerRows = [
            ['Toko Kosmetik Aulia', 'pelanggan@cargotrace.test', '0821-1111-2222'],
            ['PT Maju Jaya Abadi', 'majujaya@cargotrace.test', '061-7771122'],
            ['CV Berkah Sentosa', 'berkah@cargotrace.test', '0852-3333-4444'],
            ['Retail Hub Indonesia', 'retailhub@cargotrace.test', '021-5559090'],
        ];
        $customers = [];
        foreach ($customerRows as $r) {
            $customers[] = User::create([
                'name' => $r[0], 'email' => $r[1], 'password' => 'password',
                'role' => 'customer', 'phone' => $r[2],
            ]);
        }

        $courierRows = [
            ['Rizky Ramadhan', 'kurir@cargotrace.test', '0813-5555-6666'],
            ['Andi Saputra', 'andi.kurir@cargotrace.test', '0857-7777-8888'],
            ['Siti Nurhaliza', 'siti.kurir@cargotrace.test', '0878-9999-0000'],
        ];
        $couriers = [];
        foreach ($courierRows as $r) {
            $couriers[] = User::create([
                'name' => $r[0], 'email' => $r[1], 'password' => 'password',
                'role' => 'courier', 'phone' => $r[2],
            ]);
        }

        $this->call(WarehouseUserSeeder::class);

        // ---- Produk (gambar contoh ada di public/images/products) ----
        $productRows = [
            ['Serum Vitamin C 30ml', 'KCT-001', 'Kecantikan', 89000, 0.12, 'serum', 'Serum pencerah wajah dengan vitamin C untuk kulit tampak lebih segar.'],
            ['Moisturizer Ceramide 50ml', 'KCT-002', 'Kecantikan', 119000, 0.20, 'moisturizer', 'Pelembap untuk menjaga skin barrier dan kelembapan seharian.'],
            ['Sunscreen SPF50 PA++++ 40ml', 'KCT-003', 'Kecantikan', 75000, 0.10, 'sunscreen', 'Tabir surya ringan, tidak lengket, cocok dipakai sehari-hari.'],
            ['Facial Wash Gentle 100ml', 'KCT-004', 'Kecantikan', 45000, 0.15, 'facewash', 'Pembersih wajah lembut untuk semua jenis kulit.'],
            ['Lipstik Matte Velvet', 'KCT-005', 'Kecantikan', 65000, 0.05, 'lipstick', 'Lipstik matte warna tahan lama dengan hasil lembut.'],
            ['Parfum Floral 50ml', 'KCT-006', 'Kecantikan', 159000, 0.25, 'parfum', 'Parfum beraroma bunga yang segar dan elegan.'],
            ['Power Bank 10.000 mAh', 'ELK-001', 'Elektronik', 189000, 0.25, 'powerbank', 'Power bank ringkas dengan dua port pengisian cepat.'],
            ['Earbuds Wireless', 'ELK-002', 'Elektronik', 249000, 0.08, 'earbuds', 'Earbuds nirkabel dengan casing pengisian dan suara jernih.'],
            ['Tote Bag Kanvas', 'FSH-001', 'Fashion', 79000, 0.30, 'totebag', 'Tas kanvas kuat dan luas untuk kegiatan harian.'],
            ['Kemeja Batik Pria', 'FSH-002', 'Fashion', 215000, 0.40, 'batik', 'Kemeja batik motif modern berbahan adem.'],
            ['Tumbler Stainless 500ml', 'RMT-001', 'Rumah Tangga', 99000, 0.45, 'tumbler', 'Tumbler stainless penahan panas dan dingin hingga 12 jam.'],
            ['Set Peralatan Makan', 'RMT-002', 'Rumah Tangga', 135000, 1.20, 'dinnerware', 'Set peralatan makan keluarga dalam kotak penyimpanan.'],
        ];
        $products = [];
        foreach ($productRows as $r) {
            $products[] = Product::create([
                'name' => $r[0], 'sku' => $r[1], 'category' => $r[2], 'price' => $r[3],
                'weight_kg' => $r[4], 'stock' => mt_rand(8, 60),
                'image_path' => 'images/products/'.$r[5].'.svg',
                'description' => $r[6], 'is_active' => true,
            ]);
        }
        // satu produk dengan stok menipis untuk contoh tampilan
        $products[4]->update(['stock' => 3]);

        // ---- Lokasi: pelabuhan, bandara, hub, gudang (koordinat perkiraan) ----
        $locationRows = [
            ['Pelabuhan Belawan', 'port', 'Medan', 3.7830, 98.6830],
            ['Pelabuhan Tanjung Priok', 'port', 'Jakarta', -6.1050, 106.8800],
            ['Pelabuhan Tanjung Perak', 'port', 'Surabaya', -7.2000, 112.7330],
            ['Pelabuhan Makassar', 'port', 'Makassar', -5.1330, 119.4110],
            ['Pelabuhan Batu Ampar', 'port', 'Batam', 1.1600, 104.0000],
            ['Bandara Kualanamu', 'airport', 'Deli Serdang', 3.6420, 98.8850],
            ['Bandara Soekarno-Hatta', 'airport', 'Tangerang', -6.1256, 106.6559],
            ['Bandara Juanda', 'airport', 'Sidoarjo', -7.3798, 112.7870],
            ['Hub Distribusi Medan', 'hub', 'Medan', 3.5952, 98.6722],
            ['Hub Distribusi Jakarta', 'hub', 'Jakarta', -6.2088, 106.8456],
            ['Hub Lhokseumawe', 'hub', 'Lhokseumawe', 5.1801, 97.1507],
            ['Gudang Surabaya', 'warehouse', 'Surabaya', -7.2575, 112.7521],
        ];
        foreach ($locationRows as $r) {
            Location::create([
                'name' => $r[0], 'type' => $r[1], 'city' => $r[2], 'country' => 'Indonesia',
                'latitude' => $r[3], 'longitude' => $r[4], 'is_active' => true,
            ]);
        }

        // ---- Ekspedisi ----
        $carrierRows = [
            ['Samudra Express', 'SMX', 'Budi Santoso', '061-4521100', 'cs@samudraexpress.test', 'Jl. Gatot Subroto No. 21, Medan'],
            ['CargoPro Nusantara', 'CPN', 'Rina Marlina', '021-5550188', 'halo@cargopro.test', 'Jl. Raya Bekasi KM 22, Jakarta'],
            ['Mitra Logistik', 'MTL', 'Ahmad Fauzi', '031-8812345', 'info@mitralogistik.test', 'Jl. Rungkut Industri No. 5, Surabaya'],
            ['Kilat Antar Sumatera', 'KAS', 'Dewi Lestari', '0645-41234', 'cs@kilatantar.test', 'Jl. Merdeka No. 8, Lhokseumawe'],
        ];
        $carriers = [];
        foreach ($carrierRows as $row) {
            $carriers[] = Carrier::create([
                'name' => $row[0], 'code' => $row[1], 'contact_person' => $row[2],
                'phone' => $row[3], 'email' => $row[4], 'address' => $row[5], 'is_active' => true,
            ]);
        }

        // ---- Pengiriman ----
        $hubs = ['Jakarta', 'Surabaya', 'Medan', 'Makassar'];
        $modeChoices = ['land', 'land', 'sea', 'air'];
        $cities = Cities::names();

        $plan = array_merge(
            array_fill(0, 18, 'delivered'),
            array_fill(0, 14, 'in_transit'),
            array_fill(0, 6, 'delayed'),
            array_fill(0, 4, 'pending')
        );
        shuffle($plan);

        $created = [];

        foreach ($plan as $status) {
            $carrier = $status === 'delayed'
                ? $carriers[[0, 1, 1, 2, 2, 2, 3][mt_rand(0, 6)]]
                : $carriers[mt_rand(0, count($carriers) - 1)];

            $customer = $customers[mt_rand(0, count($customers) - 1)];
            $courier = $status === 'pending' ? null : $couriers[mt_rand(0, count($couriers) - 1)];

            $origin = $cities[mt_rand(0, count($cities) - 1)];
            do {
                $destination = $cities[mt_rand(0, count($cities) - 1)];
            } while ($destination === $origin);

            [$oLat, $oLng] = Cities::coords($origin);
            [$dLat, $dLng] = Cities::coords($destination);

            // isi paket: 1-3 produk
            $count = mt_rand(1, 3);
            $chosen = [];
            while (count($chosen) < $count) {
                $p = $products[mt_rand(0, count($products) - 1)];
                $chosen[$p->id] = ['product' => $p, 'qty' => mt_rand(1, 3)];
            }
            $weight = 0.0;
            $itemsTotal = 0.0;
            $names = [];
            foreach ($chosen as $c) {
                $weight += $c['product']->weight_kg * $c['qty'];
                $itemsTotal += $c['product']->price * $c['qty'];
                $names[] = $c['product']->name.' ×'.$c['qty'];
            }
            $weight = max(0.5, round($weight, 2));

            $mode = $modeChoices[mt_rand(0, count($modeChoices) - 1)];
            $estimate = Pricing::estimate($mode, $weight, $oLat, $oLng, $dLat, $dLng);

            $daysAgo = match ($status) {
                'delivered' => mt_rand(6, 20),
                'in_transit' => mt_rand(1, 3),
                'delayed' => mt_rand(5, 9),
                default => mt_rand(0, 1),
            };

            $shipped = now()->subDays($daysAgo)->startOfDay();

            $eta = match ($status) {
                'delivered' => $shipped->copy()->addDays(mt_rand(3, 5)),
                'in_transit' => now()->addDays(mt_rand(1, 4)),
                'delayed' => now()->subDays(mt_rand(1, 3)),
                default => now()->addDays(mt_rand(4, 7)),
            };

            $deliveredAt = $status === 'delivered' ? $shipped->copy()->addDays(mt_rand(2, 5)) : null;
            $hub = $hubs[mt_rand(0, count($hubs) - 1)];

            $shipment = Shipment::create([
                'shipment_no' => Shipment::generateNumber(),
                'customer' => $customer->name,
                'customer_id' => $customer->id,
                'courier_id' => $courier?->id,
                'carrier_id' => $carrier->id,
                'origin' => $origin,
                'destination' => $destination,
                'origin_lat' => $oLat,
                'origin_lng' => $oLng,
                'dest_lat' => $dLat,
                'dest_lng' => $dLng,
                'transport_mode' => $mode,
                'shipping_cost' => $estimate['cost'],
                'items_total' => $itemsTotal,
                'weight_kg' => $weight,
                'description' => implode(', ', $names),
                'shipped_at' => $shipped->toDateString(),
                'eta' => $eta->toDateString(),
                'delivered_at' => $deliveredAt?->toDateString(),
                'status' => $status,
            ]);

            foreach ($chosen as $c) {
                $shipment->items()->create([
                    'product_id' => $c['product']->id,
                    'name' => $c['product']->name,
                    'price' => $c['product']->price,
                    'quantity' => $c['qty'],
                    'weight_kg' => $c['product']->weight_kg,
                ]);
            }

            $events = [[
                'pending', $origin, 'Pengiriman terdaftar dan diterima di gudang asal.',
                $shipped->copy()->setTime(9, 15),
            ]];

            if ($status !== 'pending') {
                $events[] = [
                    'in_transit', $origin, 'Paket diambil kurir dan berangkat dari hub asal.',
                    $shipped->copy()->setTime(17, 40),
                ];
                $events[] = [
                    'in_transit', 'Hub '.$hub, 'Paket tiba di hub transit.',
                    $status === 'in_transit'
                        ? now()->subMinutes(mt_rand(30, 180))
                        : $shipped->copy()->addDays(2)->setTime(14, 5),
                ];
            }

            if ($status === 'delayed') {
                $events[] = [
                    'delayed', 'Hub '.$hub, 'Pengiriman tertahan, estimasi tiba mundur.',
                    now()->subHours(mt_rand(3, 20)),
                ];
            }

            if ($status === 'delivered') {
                $events[] = [
                    'delivered', $destination, 'Paket diterima oleh penerima.',
                    $deliveredAt->copy()->setTime(15, 20),
                ];
            }

            foreach ($events as $e) {
                $shipment->trackingEvents()->create([
                    'status' => $e[0], 'location' => $e[1],
                    'description' => $e[2], 'event_time' => $e[3],
                ]);
            }

            $created[] = $shipment;
        }

        // ---- Kendala pengiriman ----
        $all = collect($created);

        foreach ($all->where('status', 'delayed') as $s) {
            ShipmentException::create([
                'shipment_id' => $s->id,
                'reported_by' => $s->courier_id,
                'type' => 'delay',
                'description' => 'Pengiriman melewati estimasi tiba (ETA) dan masih dalam proses penanganan.',
                'status' => 'open',
                'reported_at' => now()->subHours(mt_rand(2, 30)),
            ]);
        }

        $extras = [
            ['address', 'Alamat penerima kurang lengkap, kurir menunggu konfirmasi pelanggan.'],
            ['weather', 'Cuaca buruk menghambat jadwal keberangkatan di hub transit.'],
            ['customs', 'Dokumen pengiriman menunggu verifikasi administrasi.'],
        ];
        foreach ($all->where('status', 'in_transit')->take(3)->values() as $i => $s) {
            ShipmentException::create([
                'shipment_id' => $s->id,
                'reported_by' => $s->courier_id,
                'type' => $extras[$i][0],
                'description' => $extras[$i][1],
                'status' => 'open',
                'reported_at' => now()->subHours(mt_rand(2, 40)),
            ]);
        }

        $resolved = [
            ['damaged', 'Kemasan penyok saat bongkar muat, sudah diganti dan dikirim ulang.', 'Kemasan diganti dan paket dikirim ulang.'],
            ['delay', 'Keterlambatan karena antrean bongkar muat di hub.', 'Paket diprioritaskan dan tiba di tujuan.'],
        ];
        foreach ($all->where('status', 'delivered')->take(2)->values() as $i => $s) {
            ShipmentException::create([
                'shipment_id' => $s->id,
                'reported_by' => $s->customer_id,
                'type' => $resolved[$i][0],
                'description' => $resolved[$i][1],
                'status' => 'resolved',
                'reported_at' => now()->subDays(mt_rand(4, 9)),
                'resolved_at' => now()->subDays(mt_rand(1, 3)),
                'resolution' => $resolved[$i][2],
            ]);
        }

        // ---- Notifikasi contoh ----
        $firstPending = $all->firstWhere('status', 'pending');
        UserNotification::create([
            'user_id' => $admin->id, 'type' => 'info', 'title' => 'Permintaan pengiriman baru',
            'message' => ($firstPending?->customer ?? 'Pelanggan').' membuat permintaan pengiriman baru.',
            'url' => $firstPending ? route('shipments.edit', $firstPending) : null,
        ]);
        UserNotification::create([
            'user_id' => $admin->id, 'type' => 'warning', 'title' => 'Kendala pengiriman baru',
            'message' => 'Ada kendala pengiriman yang membutuhkan penanganan.',
            'url' => route('exceptions.index', ['status' => 'open']),
        ]);

        $custShipment = $all->firstWhere('customer_id', $customers[0]->id);
        UserNotification::create([
            'user_id' => $customers[0]->id, 'type' => 'status', 'title' => 'Status pengiriman diperbarui',
            'message' => 'Pengiriman Anda '.($custShipment?->shipment_no ?? '').' sedang diproses oleh kurir.',
            'url' => $custShipment ? route('tracking.show', $custShipment) : null,
        ]);

        $courShipment = $all->firstWhere('courier_id', $couriers[0]->id);
        UserNotification::create([
            'user_id' => $couriers[0]->id, 'type' => 'task', 'title' => 'Tugas pengiriman baru',
            'message' => 'Anda ditugaskan mengantar '.($courShipment?->shipment_no ?? '').'.',
            'url' => $courShipment ? route('tracking.show', $courShipment) : null,
        ]);

        // ---- Audit log contoh ----
        $logs = [
            [$admin->id, 'login', 'Pengguna masuk ke sistem.', null],
            [$admin->id, 'create', 'Ekspedisi Samudra Express ditambahkan.', 'SMX'],
            [$admin->id, 'create', 'Pengguna kurir@cargotrace.test (Kurir) ditambahkan.', 'kurir@cargotrace.test'],
            [$couriers[0]->id, 'status', 'Status pengiriman diperbarui menjadi Dalam Perjalanan.', null],
            [$customers[0]->id, 'create', 'Permintaan pengiriman dibuat oleh pelanggan.', null],
            [$admin->id, 'export', 'Data pengiriman diekspor ke CSV.', null],
        ];
        foreach ($logs as $i => $l) {
            $log = AuditLog::create([
                'user_id' => $l[0], 'action' => $l[1], 'description' => $l[2],
                'subject' => $l[3], 'ip' => '127.0.0.1',
            ]);
            $log->forceFill(['created_at' => now()->subHours(count($logs) - $i)])->save();
        }
    }
}
