<?php

namespace App\Services;

use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RegionSyncService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) config(
                'services.wilayah.url',
                'https://wilayah.id/api'
            ),
            '/'
        );
    }

    /**
     * Sinkronisasi seluruh tingkatan wilayah.
     */
    public function syncAll(): array
    {
        $results = [];

        $results['provinces'] = $this->syncProvinces();
        $results['regencies'] = $this->syncRegencies();
        $results['districts'] = $this->syncDistricts();
        $results['villages'] = $this->syncVillages();

        return $results;
    }

    /**
     * Sinkronisasi provinsi.
     */
    public function syncProvinces(): int
    {
        $data = $this->fetchAll('/provinces.json');

        if (empty($data)) {
            throw new RuntimeException(
                'Data provinsi kosong. Sinkronisasi dibatalkan.'
            );
        }

        $rows = [];

        foreach ($data as $item) {
            $rows[] = [
                'code' => $item['code'],
                'name' => $item['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->upsertRows('provinces', $rows);

        return count($rows);
    }

    /**
     * Sinkronisasi kabupaten/kota.
     */
    public function syncRegencies(): int
    {
        return $this->syncChildren(
            Province::class,
            'province_id',
            'regencies',
            'regencies'
        );
    }

    /**
     * Sinkronisasi kecamatan.
     */
    public function syncDistricts(): int
    {
        return $this->syncChildren(
            Regency::class,
            'regency_id',
            'districts',
            'districts'
        );
    }

    /**
     * Sinkronisasi desa/kelurahan.
     */
    public function syncVillages(): int
    {
        return $this->syncChildren(
            District::class,
            'district_id',
            'villages',
            'villages'
        );
    }

    /**
     * Sinkronisasi data anak berdasarkan parent.
     */
    protected function syncChildren(
        string $parentModel,
        string $foreignKey,
        string $table,
        string $endpoint
    ): int {
        $total = 0;

        $parentModel::query()
            ->select(['id', 'code'])
            ->orderBy('id')
            ->chunkById(100, function ($parents) use (
                $foreignKey,
                $table,
                $endpoint,
                &$total
            ) {
                foreach ($parents as $parent) {

                    $data = $this->fetchAll(
                        "/{$endpoint}/{$parent->code}.json"
                    );

                    if (empty($data)) {
                        continue;
                    }

                    $rows = [];

                    foreach ($data as $item) {
                        $rows[] = [
                            $foreignKey => $parent->id,
                            'code' => $item['code'],
                            'name' => $item['name'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    $this->upsertRows($table, $rows);

                    $total += count($rows);
                }
            });

        return $total;
    }

    /**
     * Mengambil data dari endpoint wilayah.id.
     *
     * API menggunakan file JSON statis,
     * sehingga tidak memerlukan pagination.
     */
    protected function fetchAll(string $endpoint): array
    {
        $response = Http::acceptJson()
            ->timeout(30)
            ->retry(3, 500)
            ->get($this->baseUrl . $endpoint);

        if (!$response->successful()) {
            throw new RuntimeException(
                "API Error: {$response->status()} pada {$endpoint}"
            );
        }

        $payload = $response->json();

        if (
            !is_array($payload) ||
            !isset($payload['data']) ||
            !is_array($payload['data'])
        ) {
            throw new RuntimeException(
                "Format respons API tidak valid pada {$endpoint}"
            );
        }

        $result = [];

        foreach ($payload['data'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['code'], $item['name']) ||
                !is_string($item['code']) ||
                !is_string($item['name']) ||
                $item['code'] === '' ||
                $item['name'] === ''
            ) {
                throw new RuntimeException(
                    "Format item wilayah tidak valid pada {$endpoint}"
                );
            }

            $result[] = [
                'code' => $item['code'],
                'name' => $item['name'],
            ];
        }

        return $result;
    }

    /**
     * Insert atau update berdasarkan kode wilayah.
     */
    protected function upsertRows(
        string $table,
        array $rows
    ): void {
        if (empty($rows)) {
            return;
        }

        $updateColumns = array_values(
            array_diff(
                array_keys($rows[0]),
                ['code', 'created_at']
            )
        );

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table($table)->upsert(
                $chunk,
                ['code'],
                $updateColumns
            );
        }
    }
}
