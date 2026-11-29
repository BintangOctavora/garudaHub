<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [2, 1, 'Portal E-Commerce Produk Kopi', 'Pembuatan website toko kopi nusantara dengan katalog biji kopi, keranjang belanja, dan integrasi pembayaran.', 6000000, 12000000, '2027-12-15', 'open'],
            [2, 2, 'Aplikasi POS Kasir Toko Kelontong', 'Aplikasi kasir berbasis Android untuk pencatatan transaksi harian, stok barang, dan cetak struk thermal.', 7500000, 14000000, '2027-11-20', 'open'],
            [3, 3, 'Identitas Brand dan UI Kit Aplikasi', 'Perancangan ulang logo, panduan warna, dan komponen UI kit untuk aplikasi pemesanan jasa kebersihan.', 2500000, 4500000, '2026-09-15', 'awarded'],
            [3, 4, 'Dashboard Monitoring Stok & Penjualan', 'Dashboard interaktif untuk memantau omzet harian, performa cabang, dan ekspor laporan ke Excel/PDF.', 5500000, 11000000, '2027-10-30', 'open'],
            [4, 5, 'Asisten Virtual Layanan Mahasiswa', 'Bot tanya-jawab otomatis untuk informasi akademik dan jadwal kuliah di portal kampus.', 4500000, 8500000, '2026-08-25', 'open'],
            [4, 1, 'Sistem Informasi Jadwal & Kehadiran', 'Aplikasi web untuk pengelolaan jadwal kelas, rekap kehadiran harian, dan laporan rekapitulasi semester.', 6500000, 13000000, '2026-07-18', 'awarded'],
            [2, 4, 'Sinkronisasi Data ke PostgreSQL', 'Migrasi data operasional dari file CSV/Excel ke database relasional beserta skrip validasi dan backup.', 3500000, 6500000, '2026-07-05', 'awarded'],
            [3, 1, 'Landing Page Konferensi & Workshop', 'Halaman promosi acara teknologi lengkap dengan agenda sesi, profil pembicara, dan form registrasi peserta.', 2000000, 3500000, '2027-09-10', 'open'],
        ];

        foreach ($projects as [$client, $kategori, $judul, $desk, $min, $max, $deadline, $status]) {
            Project::create([
                'client_id' => $client,
                'category_id' => $kategori,
                'title' => $judul,
                'description' => $desk,
                'budget_min' => $min,
                'budget_max' => $max,
                'deadline' => $deadline,
                'status' => $status,
            ]);
        }
    }
}