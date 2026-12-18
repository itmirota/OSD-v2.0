<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('region:test-api')]
#[Description('Menguji API data wilayah Indonesia')]
class TestRegionApi extends Command
{
    public function handle(): int
    {
        $baseUrl = 'https://wilayah.id/api';

        $endpoints = [
            'Provinsi' => '/provinces.json',
            'Kabupaten/Kota' => '/regencies/31.json',
            'Kecamatan' => '/districts/31.74.json',
            'Kelurahan/Desa' => '/villages/31.74.09.json',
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
                    continue;
                }

                $result = $response->json();

                if (!isset($result['data']) ||
                    !is_array($result['data'])) {
                    $this->error('Format respons tidak sesuai.');
                    continue;
                }

                $this->info(
                    'Jumlah data: ' . count($result['data'])
                );

                $this->line(
                    'Pembaruan: ' .
                    ($result['meta']['updated_at'] ?? 'Tidak tersedia')
                );

                $this->table(
                    ['Kode', 'Nama'],
                    collect($result['data'])
                        ->take(5)
                        ->map(fn ($item) => [
                            $item['code'] ?? '-',
                            $item['name'] ?? '-',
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
