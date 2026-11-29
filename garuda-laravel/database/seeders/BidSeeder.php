<?php

namespace Database\Seeders;

use App\Models\Bid;                         // ← tambahkan
use App\Models\Project;                     // ← tambahkan
use Illuminate\Database\Seeder;

class BidSeeder extends Seeder
{
    public function run(): void
    {
        // [project_id, developer_id, harga, durasi_hari, proposal]
        $bids = [
            [1, 5, 9200000, 28, 'Dibangun menggunakan Laravel dan MySQL dengan manajemen katalog, keranjang, serta riwayat pesanan.'],
            [1, 6, 7800000, 35, 'Fokus pada tampilan responsif, halaman detail produk, dan panduan pengelolaan toko untuk admin.'],
            [1, 7, 10500000, 24, 'Desain antarmuka rapi dengan alur checkout yang jelas serta garansi perbaikan bug selama 2 bulan.'],
            [2, 5, 11500000, 40, 'Aplikasi Android menggunakan Kotlin dengan penyimpanan lokal SQLite dan cetak struk thermal Bluetooth.'],
            [2, 8, 9800000, 45, 'Dikembangkan dengan Flutter agar kode lebih mudah dirawat dan siap diperluas ke platform lain.'],
            [3, 6, 3200000, 14, 'Menyediakan 2 opsi arah visual logo, palet warna, tipografi, dan komponen UI kit di Figma.'],
            [3, 7, 3800000, 12, 'Termasuk desain layar utama pemesanan serta 2 putaran revisi minor setelah presentasi konsep.'],
            [4, 8, 8500000, 30, 'Dashboard interaktif untuk melihat tren penjualan, filter cabang, dan unduh laporan PDF.'],
            [4, 5, 10200000, 28, 'Dilengkapi fitur unggah data CSV/Excel dengan validasi kolom dan ringkasan per periode.'],
            [4, 6, 7200000, 38, 'Menekankan visualisasi grafik yang mudah dibaca serta ringkasan stok menipis per cabang.'],
            [5, 7, 6500000, 25, 'Bot tanya-jawab berbasis skenario dan FAQ akademik dengan pengelolaan jawaban yang mudah diperbarui.'],
            [6, 8, 10500000, 35, 'Sistem rekap jadwal dan kehadiran berbasis web dengan ekspor laporan rekapitulasi ke Excel.'],
            [6, 5, 12000000, 30, 'Menambahkan fitur pemindaian QR code untuk pencatatan hadir lebih cepat dan rekap otomatis.'],
            [7, 6, 4800000, 14, 'Skrip migrasi data terstruktur dengan pengecekan duplikasi, log error, dan rollback aman.'],
            [7, 7, 5500000, 12, 'Termasuk dokumentasi struktur tabel, panduan menjalankan migrasi, dan pengujian data sampel.'],
        ];

        foreach ($bids as [$project, $developer, $harga, $durasi, $proposal]) {
            Bid::create([
                'project_id' => $project,
                'developer_id' => $developer,
                'price' => $harga,
                'duration_days' => $durasi,
                'proposal' => $proposal,
            ]);
        }

        // Pemenang lama (dulu is_winner = 1): bid 6, 12, 14
        Project::find(3)->update(['winning_bid_id' => 6]);
        Project::find(6)->update(['winning_bid_id' => 12]);
        Project::find(7)->update(['winning_bid_id' => 14]);
    }
}