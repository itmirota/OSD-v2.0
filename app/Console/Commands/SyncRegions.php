<?php

namespace App\Console\Commands;

use App\Services\RegionSyncService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('region:sync {--only= : Sinkronisasi berdasarkan tingkatan wilayah (provinces, regencies, districts, villages)}')]
#[Description('Sinkronisasi data wilayah Indonesia dari wilayah.id')]
class SyncRegions extends Command
{
    public function handle(RegionSyncService $service): int
    {
        $only = $this->option('only');

        $syncMethods = [
            'provinces' => [
                'label' => 'Provinsi',
                'method' => 'syncProvinces',
            ],
            'regencies' => [
                'label' => 'Kabupaten/Kota',
                'method' => 'syncRegencies',
            ],
            'districts' => [
                'label' => 'Kecamatan',
                'method' => 'syncDistricts',
            ],
            'villages' => [
                'label' => 'Desa/Kelurahan',
                'method' => 'syncVillages',
            ],
        ];

        // Validasi opsi --only
        if ($only && !array_key_exists($only, $syncMethods)) {
            $this->components->error(
                "Tingkatan wilayah '{$only}' tidak dikenal."
            );

            $this->line(
                'Pilihan: ' . implode(', ', array_keys($syncMethods))
            );

            return self::FAILURE;
        }

        // Tentukan tingkatan yang akan disinkronkan
        $targets = $only
            ? [$only => $syncMethods[$only]]
            : $syncMethods;

        $this->components->info(
            'Memulai sinkronisasi data wilayah dari wilayah.id'
        );

        $results = [];

        try {
            foreach ($targets as $key => $config) {
                $this->components->task(
                    "Sinkronisasi {$config['label']}",
                    function () use ($service, $config, &$results, $key) {
                        $count = $service->{$config['method']}();

                        $results[$key] = $count;

                        return true;
                    }
                );
            }
        } catch (Throwable $e) {
            $this->newLine();

            $this->components->error(
                'Sinkronisasi gagal: ' . $e->getMessage()
            );

            return self::FAILURE;
        }

        $this->newLine();

        $this->components->success(
            'Sinkronisasi berhasil diselesaikan.'
        );

        $this->table(
            ['Tingkatan Wilayah', 'Jumlah Data'],
            collect($results)->map(
                fn ($count, $key) => [
                    $syncMethods[$key]['label'],
                    number_format($count),
                ]
            )->values()->all()
        );

        return self::SUCCESS;
    }
}
