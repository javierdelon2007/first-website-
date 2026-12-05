<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Laporan Basis Data',        'Selesaikan bab 1 sampai 3.',           'todo'],
            ['Presentasi Web Development', 'Siapkan slide dan demo aplikasi.',     'doing'],
            ['Belajar Routing Laravel',    'Baca dokumentasi dan coba contohnya.', 'done'],
            ['Latihan SQL JOIN',           'Kerjakan 10 soal latihan.',            'todo'],
            ['Kerja Kelompok Algoritma',   'Rapat dengan tim jam 4 sore.',         'doing'],
            ['Review Pull Request',        'Cek kode teman satu tim.',             'todo'],
            ['Push Proyek ke GitHub',      'Pastikan README sudah ada.',           'done'],
            ['Bayar Kos',                  null,                                    'todo'],
            ['Olahraga Pagi',              'Lari 30 menit.',                       'done'],
            ['Baca Dokumentasi Eloquent',  'Fokus ke bagian relasi.',              'doing'],
            ['Rapikan Catatan Kuliah',     null,                                    'todo'],
            ['Daftar Lomba Hackathon',     'Cek syarat dan tenggat pendaftaran.',  'todo'],
        ];

        foreach ($samples as $i => [$title, $description, $status]) {
            Task::create([
                'title'       => $title,
                'description' => $description,
                'status'      => $status,
                'due_date'    => now()->addDays($i + 1)->toDateString(),
            ]);
        }
    }
}
