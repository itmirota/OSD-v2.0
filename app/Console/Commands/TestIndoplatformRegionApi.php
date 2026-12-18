<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('region:test-indoplatform')]
#[Description('Menguji API wilayah Indoplatform')]
class TestIndoplatformRegionApi extends Command
{
    public function handle(): int
    {
        $baseUrl = 'https://wilayah.indoplatform.id/api/v1';

        $endpoints = [
            'Provinsi' => '/provinsi?page=1&pageSize=100',
            'Kabupaten/Kota' => '/kabupaten?provinsi=31&pageSize=100',
            'Kecamatan' => '/kecamatan?kabupaten=3174&pageSize=100',
            'Kelurahan/Desa' => '/kelurahan?kecamatan=317409&pageSize=100',
        ];

        foreach ($endpoints as $level => $endpoint) {
            $this->newLine();
            $this->info("Menguji: {$level}");

            try {
                $response = Http::timeout(20)
                    ->get($baseUrl . $endpoint);

                if (!$response->successful()) {
                    $this->error(
                        "HTTP Error: {$response->status()}"
                    );

                    $this->line($response->body());

                    continue;
                }

                $result = $response->json();

                if (!isset($result['data']) ||
                    !is_array($result['data'])) {
                    $this->error('Format respons tidak sesuai.');
                    continue;
                }

                $this->info(
                    'Jumlah data halaman ini: ' .
                    count($result['data'])
                );

                $this->line(
                    'Total data: ' .
                    ($result['meta']['total'] ?? 'Tidak tersedia')
                );

                $this->table(
                    ['Kode', 'Nama'],
                    collect($result['data'])
                        ->take(5)
                        ->map(fn ($item) => [
                            $item['kode'] ?? '-',
                            $item['nama'] ?? '-',
                        ])
                        ->toArray()
                );

            } catch (\Throwable $e) {
                $this->error($e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
