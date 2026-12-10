<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [
            [
                'Project' => 'GTN JKT01 FIT OUT PROJECT',
                'Product' => 'Panel Remote dan Local Controller',
                'Logo' => 'edgeconnex.jpg',
                'Customer' => 'EdgeConneX',
                'Lokasi' => 'Cikarang',
                'Tahun' => '2023'
            ],
            [
                'Project' => 'Univ Unjani',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'wika.png',
                'Customer' => 'Wika Persero',
                'Lokasi' => 'Bandung',
                'Tahun' => '2023'
            ],
            [
                'Project' => 'Data Center Allo Bank',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'allobank.jpeg',
                'Customer' => 'Allo Bank',
                'Lokasi' => 'Jakarta Timur',
                'Tahun' => '2023'
            ],
            [
                'Project' => 'PDAM Medan',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'triharta.png',
                'Customer' => 'PT. TRIHARTA SUKSES ABADI',
                'Lokasi' => 'Medan',
                'Tahun' => '2024'
            ],
            [
                'Project' => 'Bandara Batam',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'Angkasa-Pura-1.jpg',
                'Customer' => 'Angkasa Pura 1',
                'Lokasi' => 'Batam',
                'Tahun' => '2024'
            ],
            [
                'Project' => 'Kantor Otoritas IKN',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'PT Adhi Karya (Persero) Tbk. (ADHI).png',
                'Customer' => 'Adhi Karya Persero',
                'Lokasi' => 'Kalimantan Timur',
                'Tahun' => '2024'
            ],
            [
                'Project' => 'Pasar Terban Yogyakarta',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'APIK.jpg',
                'Customer' => 'Pt. Abadi Prima Intikarya',
                'Lokasi' => 'Jawa Tengah',
                'Tahun' => '2025'
            ],
            [
                'Project' => 'PANEL TR BTN ECOPARK GANDUL',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'pp.png',
                'Customer' => 'PT. PP',
                'Lokasi' => 'Cinere',
                'Tahun' => '2025'
            ],
            [
                'Project' => 'Pertambangan PT.Pama',
                'Product' => 'Starter Panel',
                'Logo' => 'pama.jpeg',
                'Customer' => 'PT. Pama Persada Nusantara',
                'Lokasi' => 'Kalimantan Timur',
                'Tahun' => '2025'
            ],
            [
                'Project' => 'PANEL LV SEKOLAH RAKYAT SULAWESI SELATAN 1',
                'Product' => 'Main Distribution Panel',
                'Logo' => 'wakita.jpg',
                'Customer' => 'PT. Waskita Karya Persero',
                'Lokasi' => 'Sulawesi Selatan',
                'Tahun' => '2026'
            ]
        ];
        foreach ($projects as $project) {
            \App\Models\Project::create($project);
        }
    }
}
