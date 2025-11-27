<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'judul_buku' => 'Pemrograman Web dengan Laravel',
                'tgl_terbit' => '2023-01-10',
                'status_buku' => 1,
                'nama_pengarang' => 'Andi Saputra',
                'nama_penerbit' => 'Informatika Press',
            ],
            [
                'judul_buku' => 'Algoritma dan Struktur Data',
                'tgl_terbit' => '2022-05-15',
                'status_buku' => 1,
                'nama_pengarang' => 'Budi Raharjo',
                'nama_penerbit' => 'Erlangga',
            ],
            [
                'judul_buku' => 'Sistem Basis Data Modern',
                'tgl_terbit' => '2021-11-03',
                'status_buku' => 0,
                'nama_pengarang' => 'Citra Putri',
                'nama_penerbit' => 'Gramedia',
            ],
            [
                'judul_buku' => 'Jaringan Komputer Tingkat Lanjut',
                'tgl_terbit' => '2020-09-20',
                'status_buku' => 1,
                'nama_pengarang' => 'Dedi Santoso',
                'nama_penerbit' => 'Komputer Media',
            ],
            [
                'judul_buku' => 'Desain UI/UX untuk Pemula',
                'tgl_terbit' => '2023-06-25',
                'status_buku' => 0,
                'nama_pengarang' => 'Fajar Ihsan',
                'nama_penerbit' => 'CreativeLab',
            ],
            [
                'judul_buku' => 'Pemrograman Python Dasar',
                'tgl_terbit' => '2019-08-12',
                'status_buku' => 1,
                'nama_pengarang' => 'Gilang Permadi',
                'nama_penerbit' => 'Tekno Publisher',
            ],
            [
                'judul_buku' => 'Kecerdasan Buatan Terapan',
                'tgl_terbit' => '2021-03-05',
                'status_buku' => 1,
                'nama_pengarang' => 'Hendri Wijaya',
                'nama_penerbit' => 'AI Books',
            ],
            [
                'judul_buku' => 'Etika Profesi Teknologi Informasi',
                'tgl_terbit' => '2020-10-10',
                'status_buku' => 1,
                'nama_pengarang' => 'Indah Lestari',
                'nama_penerbit' => 'Akademika',
            ],
            [
                'judul_buku' => 'Pemrograman Mobile Android',
                'tgl_terbit' => '2023-07-18',
                'status_buku' => 0,
                'nama_pengarang' => 'Joko Pranoto',
                'nama_penerbit' => 'MobileDev Press',
            ],
            [
                'judul_buku' => 'Cloud Computing Fundamentals',
                'tgl_terbit' => '2022-01-02',
                'status_buku' => 1,
                'nama_pengarang' => 'Kenan Pratama',
                'nama_penerbit' => 'CloudWorks',
            ],
            [
                'judul_buku' => 'Belajar HTML & CSS Lengkap',
                'tgl_terbit' => '2018-04-10',
                'status_buku' => 1,
                'nama_pengarang' => 'Lisa Amelia',
                'nama_penerbit' => 'WebMaster ID',
            ],
            [
                'judul_buku' => 'Dasar-Dasar PHP untuk Web',
                'tgl_terbit' => '2017-12-20',
                'status_buku' => 1,
                'nama_pengarang' => 'Miko Ardiansyah',
                'nama_penerbit' => 'DevStudio',
            ],
            [
                'judul_buku' => 'ReactJS Modern Development',
                'tgl_terbit' => '2022-09-01',
                'status_buku' => 0,
                'nama_pengarang' => 'Nadia Firmansyah',
                'nama_penerbit' => 'JS Global',
            ],
            [
                'judul_buku' => 'Cyber Security Awareness',
                'tgl_terbit' => '2021-05-14',
                'status_buku' => 1,
                'nama_pengarang' => 'Oscar Mahendra',
                'nama_penerbit' => 'SecureTech',
            ],
            [
                'judul_buku' => 'Machine Learning Dasar',
                'tgl_terbit' => '2020-02-11',
                'status_buku' => 1,
                'nama_pengarang' => 'Putri Ramadhani',
                'nama_penerbit' => 'DataScience Press',
            ],
            [
                'judul_buku' => 'Teknik Penulisan Ilmiah',
                'tgl_terbit' => '2019-10-22',
                'status_buku' => 1,
                'nama_pengarang' => 'Quinn Ayu',
                'nama_penerbit' => 'EduBooks',
            ],
            [
                'judul_buku' => 'Desain Grafis dengan Figma',
                'tgl_terbit' => '2023-02-14',
                'status_buku' => 0,
                'nama_pengarang' => 'Rangga Saputra',
                'nama_penerbit' => 'CreativeLab',
            ],
            [
                'judul_buku' => 'Java Dasar Hingga Mahir',
                'tgl_terbit' => '2020-06-30',
                'status_buku' => 1,
                'nama_pengarang' => 'Siska Nurlita',
                'nama_penerbit' => 'Tekno Publisher',
            ],
            [
                'judul_buku' => 'Pemrograman Golang Untuk Pemula',
                'tgl_terbit' => '2021-08-09',
                'status_buku' => 1,
                'nama_pengarang' => 'Teguh Prasetyo',
                'nama_penerbit' => 'Backend Press',
            ],
            [
                'judul_buku' => 'Dasar-Dasar Pengolahan Citra Digital',
                'tgl_terbit' => '2019-01-05',
                'status_buku' => 1,
                'nama_pengarang' => 'Utami Handayani',
                'nama_penerbit' => 'Vision Media',
            ],
        ];

        // Insert banyak data langsung
        foreach ($data as $row) {
            DB::table('bukus')->insert([
                'judul_buku' => $row['judul_buku'],
                'tgl_terbit' => $row['tgl_terbit'],
                'status_buku' => $row['status_buku'],
                'nama_pengarang' => $row['nama_pengarang'],
                'nama_penerbit' => $row['nama_penerbit'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
