<?php

namespace App\Services\Research;

use App\Models\DataIps;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ResearchDatasetService
{
    public const SOURCE_NAME = 'Akm20231.xlsx + Akm20232.xlsx + Data Mhs.xlsx';

    public const PREPROCESSING_CODE = 'filter_prodi_55201_join_nim_v3';

    public const TARGET_PROGRAM_STUDY_CODE = '55201';

    public const TARGET_NIM_PREFIXES = ['232'];

    private const RESEARCH_SOURCE_NAMES = [
        'Data Mhs.xlsx',
        'Akm20231.xlsx + Akm20232.xlsx + Data Mhs.xlsx',
    ];

    private const LEGACY_PREPROCESSING_CODES = [
        'direct_source_terms_v2',
        'filter_prodi_55201_join_nim_v3',
    ];

    public function processedCsvPath(): string
    {
        return database_path('data/data_mhs_penelitian_2023.csv');
    }

    public function rawCsvPath(): string
    {
        return database_path('data/data_mhs_raw.csv');
    }

    public function akm20231CsvPath(): string
    {
        return database_path('data/akm20231_ti_55201.csv');
    }

    public function akm20232CsvPath(): string
    {
        return database_path('data/akm20232_ti_55201.csv');
    }

    public function excludedCsvPath(): string
    {
        return database_path('data/data_mhs_excluded_2023.csv');
    }

    public function summaryPath(): string
    {
        return database_path('data/dataset_summary.json');
    }

    public function summary(): array
    {
        $path = $this->summaryPath();

        if (! is_file($path)) {
            throw new RuntimeException('Ringkasan dataset penelitian tidak ditemukan.');
        }

        $decoded = json_decode(
            (string) file_get_contents($path),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        return array_merge($decoded, [
            'database_students' => Mahasiswa::query()
                ->where('angkatan', 2023)
                ->where('program_studi', 'Teknik Informatika')
                ->where('nim', 'like', '232%')
                ->count(),
            'database_research_samples' => $this->researchDataQuery()->count(),
            'database_estimated_samples' => $this->researchDataQuery()
                ->where('is_estimated', true)
                ->count(),
            'database_prediction_ready_samples' => $this->researchDataQuery()
                ->readyForPrediction()
                ->count(),
            'database_ann_ready_samples' => $this->researchDataQuery()
                ->eligibleForTraining()
                ->count(),
            'processed_csv_exists' => is_file($this->processedCsvPath()),
            'raw_csv_exists' => is_file($this->rawCsvPath()),
            'akm20231_csv_exists' => is_file($this->akm20231CsvPath()),
            'akm20232_csv_exists' => is_file($this->akm20232CsvPath()),
            'excluded_csv_exists' => is_file($this->excludedCsvPath()),
        ]);
    }

    /**
     * Mengambil riwayat akademik mentah dari Data Mhs.xlsx untuk satu NIM.
     * Data ini hanya untuk audit/pencocokan dan tidak mengubah input ANN.
     */
    public function academicHistoryForNim(string $nim): array
    {
        $path = $this->rawCsvPath();

        if (! is_file($path)) {
            return [];
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return [];
        }

        $header = fgetcsv($handle, null, ',', '"', '');

        if ($header === false) {
            fclose($handle);
            return [];
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $rows = [];
        $termOrder = [
            'GANJIL2425' => 1,
            'GENAP2425' => 2,
            'GANJIL2526' => 3,
            'GENAP2526' => 4,
        ];

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            if ($values === [null] || $values === []) {
                continue;
            }

            $row = array_combine($header, array_pad($values, count($header), null));

            if (! is_array($row) || trim((string) ($row['stb'] ?? '')) !== trim($nim)) {
                continue;
            }

            $term = trim((string) ($row['term'] ?? ''));

            $rows[] = [
                'source_row' => (int) ($row['source_row'] ?? 0),
                'stb' => trim((string) ($row['stb'] ?? '')),
                'nama' => trim((string) ($row['name'] ?? '')),
                'smt' => $term,
                'ips' => trim((string) ($row['ips'] ?? '')),
                'ipk' => trim((string) ($row['ipk'] ?? '')),
                'expr1' => $term,
            ];
        }

        fclose($handle);

        usort(
            $rows,
            fn (array $left, array $right): int =>
                ($termOrder[$left['smt']] ?? 999) <=> ($termOrder[$right['smt']] ?? 999)
        );

        return $rows;
    }

    public function import(?int $createdBy = null): array
    {
        $path = $this->processedCsvPath();

        if (! is_file($path)) {
            throw new RuntimeException(
                'Dataset hasil preprocessing tidak ditemukan di database/data.'
            );
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('Dataset penelitian tidak dapat dibuka.');
        }

        $header = fgetcsv($handle, null, ',', '"', '');

        if ($header === false) {
            fclose($handle);
            throw new RuntimeException('Header dataset penelitian tidak valid.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $required = [
            'nim',
            'nama',
            'angkatan',
            'program_studi',
            'kode_prodi',
            'ips_1',
            'ips_2',
            'ips_3',
            'ips_4',
            'ips_5',
            'ipk_akhir_aktual',
            'is_estimated',
            'data_source',
            'source_terms',
            'preprocessing_method',
            'catatan',
        ];

        $missing = array_values(array_diff($required, $header));

        if ($missing !== []) {
            fclose($handle);
            throw new RuntimeException(
                'Kolom dataset tidak lengkap: '.implode(', ', $missing)
            );
        }

        $datasetRows = [];
        $datasetNims = [];

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            if ($values === [null] || $values === []) {
                continue;
            }

            $row = array_combine($header, array_pad($values, count($header), null));

            if (! is_array($row)) {
                continue;
            }

            $nim = trim((string) ($row['nim'] ?? ''));
            $nama = trim((string) ($row['nama'] ?? ''));
            $kodeProdi = trim((string) ($row['kode_prodi'] ?? ''));

            if (
                $nim === ''
                || $nama === ''
                || $kodeProdi !== self::TARGET_PROGRAM_STUDY_CODE
                || ! $this->isTargetNim($nim)
            ) {
                continue;
            }

            $datasetRows[] = $row;
            $datasetNims[] = $nim;
        }

        fclose($handle);

        $datasetNims = array_values(array_unique($datasetNims));

        if (count($datasetNims) !== 415) {
            throw new RuntimeException(
                'Hasil filter Kode Prodi '.self::TARGET_PROGRAM_STUDY_CODE
                .' harus berisi tepat 415 mahasiswa Teknik Informatika angkatan 2023. '
                .'Ditemukan '.count($datasetNims).' mahasiswa.'
            );
        }

        $createdStudents = 0;
        $updatedStudents = 0;
        $createdIps = 0;
        $updatedIps = 0;
        $processedRows = 0;
        $removedStudents = 0;
        $invalidatedModels = 0;

        DB::transaction(function () use (
            $datasetRows,
            $datasetNims,
            $createdBy,
            &$createdStudents,
            &$updatedStudents,
            &$createdIps,
            &$updatedIps,
            &$processedRows,
            &$removedStudents,
            &$invalidatedModels
        ): void {
            $existingResearchQuery = $this->researchDataQuery();

            $existingResearchCount = (clone $existingResearchQuery)->count();
            $hasLegacyPreprocessing = (clone $existingResearchQuery)
                ->where(function ($query): void {
                    $query
                        ->whereNull('preprocessing_method')
                        ->orWhere('preprocessing_method', '!=', self::PREPROCESSING_CODE);
                })
                ->exists();

            $needsDatasetReset = $existingResearchCount !== count($datasetNims)
                || $hasLegacyPreprocessing;

            if ($needsDatasetReset) {
                $researchIds = (clone $existingResearchQuery)->pluck('id');

                if ($researchIds->isNotEmpty()) {
                    $affectedModelIds = DB::table('model_ann_datasets')
                        ->whereIn('data_ips_id', $researchIds->all())
                        ->distinct()
                        ->pluck('model_ann_id');

                    DB::table('model_ann_datasets')
                        ->whereIn('data_ips_id', $researchIds->all())
                        ->delete();

                    if ($affectedModelIds->isNotEmpty()) {
                        DB::table('prediksi_ipks')
                            ->whereIn('model_ann_id', $affectedModelIds->all())
                            ->delete();

                        $invalidatedModels = DB::table('model_anns')
                            ->whereIn('id', $affectedModelIds->all())
                            ->update([
                                'is_active' => false,
                                'updated_at' => now(),
                            ]);
                    }
                }
            }

            $staleData = $this->researchDataQuery()
                ->whereHas('mahasiswa', function ($query) use ($datasetNims): void {
                    $query
                        ->where('angkatan', 2023)
                        ->whereNotIn('nim', $datasetNims);
                })
                ->with('mahasiswa')
                ->get();

            foreach ($staleData as $staleDataIps) {
                $student = $staleDataIps->mahasiswa;

                DB::table('model_ann_datasets')
                    ->where('data_ips_id', $staleDataIps->id)
                    ->delete();

                $staleDataIps->delete();

                if ($student !== null) {
                    $student->delete();
                    $removedStudents++;
                }
            }

            foreach ($datasetRows as $row) {
                $nim = trim((string) $row['nim']);
                $nama = trim((string) $row['nama']);

                $student = Mahasiswa::query()->firstOrNew(['nim' => $nim]);
                $studentWasExisting = $student->exists;
                $student->fill([
                    'nama' => $nama,
                    'angkatan' => 2023,
                    'program_studi' => 'Teknik Informatika',
                    'status' => 'aktif',
                    'created_by' => $student->created_by ?? $createdBy,
                ]);
                $student->save();

                if ($studentWasExisting) {
                    $updatedStudents++;
                } else {
                    $createdStudents++;
                }

                $dataIps = DataIps::query()->firstOrNew([
                    'mahasiswa_id' => $student->id,
                ]);
                $ipsWasExisting = $dataIps->exists;

                $dataIps->fill([
                    'ips_1' => $this->academicValue($row, 'ips_1'),
                    'ips_2' => $this->academicValue($row, 'ips_2'),
                    'ips_3' => $this->academicValue($row, 'ips_3'),
                    'ips_4' => $this->academicValue($row, 'ips_4'),
                    'ips_5' => $this->academicValue($row, 'ips_5'),
                    'ipk_akhir_aktual' => $this->academicValue($row, 'ipk_akhir_aktual'),
                    'validated_at' => null,
                    'catatan' => trim((string) ($row['catatan'] ?? '')),
                    'data_source' => self::SOURCE_NAME,
                    'preprocessing_method' => self::PREPROCESSING_CODE,
                    'is_estimated' => false,
                    'source_terms' => array_values(array_filter(
                        explode('|', (string) ($row['source_terms'] ?? ''))
                    )),
                    'created_by' => $dataIps->created_by ?? $createdBy,
                ]);
                $dataIps->save();

                if ($dataIps->is_complete && $dataIps->validated_at === null) {
                    $dataIps->validated_at = now();
                    $dataIps->saveQuietly();
                }

                if ($ipsWasExisting) {
                    $updatedIps++;
                } else {
                    $createdIps++;
                }

                $processedRows++;
            }
        }, attempts: 3);

        return [
            'processed_rows' => $processedRows,
            'created_students' => $createdStudents,
            'updated_students' => $updatedStudents,
            'created_data_ips' => $createdIps,
            'updated_data_ips' => $updatedIps,
            'removed_students' => $removedStudents,
            'invalidated_models' => $invalidatedModels,
        ];
    }

    private function researchDataQuery(): Builder
    {
        return DataIps::query()
            ->where(function (Builder $query): void {
                $query
                    ->whereIn('data_source', self::RESEARCH_SOURCE_NAMES)
                    ->orWhereIn('preprocessing_method', self::LEGACY_PREPROCESSING_CODES);
            });
    }

    private function isTargetNim(string $nim): bool
    {
        foreach (self::TARGET_NIM_PREFIXES as $prefix) {
            if (str_starts_with($nim, $prefix)) {
                return true;
            }
        }

        return false;
    }

    private function academicValue(array $row, string $key): ?float
    {
        $raw = $row[$key] ?? null;

        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }

        if (! is_numeric($raw)) {
            throw new RuntimeException("Nilai {$key} harus berupa angka.");
        }

        $value = (float) $raw;

        if ($value < 0 || $value > 4) {
            throw new RuntimeException(
                "Nilai {$key} di luar rentang 0.00 sampai 4.00."
            );
        }

        return round($value, 8);
    }
}
