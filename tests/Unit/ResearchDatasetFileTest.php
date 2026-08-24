<?php

test('dataset penelitian berisi tepat 415 mahasiswa Teknik Informatika angkatan 2023', function () {
    $path = dirname(__DIR__, 2).'/database/data/data_mhs_penelitian_2023.csv';

    expect(is_file($path))->toBeTrue();

    $handle = fopen($path, 'rb');
    $header = fgetcsv($handle);
    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

    $count = 0;
    $nims = [];

    while (($values = fgetcsv($handle)) !== false) {
        $row = array_combine($header, array_pad($values, count($header), null));

        expect($row['angkatan'])->toBe('2023');
        expect(str_starts_with($row['nim'], '232') || str_starts_with($row['nim'], '235'))->toBeTrue();
        expect(trim((string) $row['ips_1']))->toBe('');
        expect(trim((string) $row['ips_2']))->toBe('');

        foreach (['ips_3', 'ips_4', 'ips_5', 'ipk_akhir_aktual'] as $field) {
            if (trim((string) $row[$field]) !== '') {
                expect((float) $row[$field])->toBeBetween(0, 4);
            }
        }

        $nims[$row['nim']] = true;
        $count++;
    }

    fclose($handle);

    expect($count)->toBe(415)
        ->and(count($nims))->toBe(415);
});

test('ringkasan dataset sesuai populasi target 415 mahasiswa', function () {
    $path = dirname(__DIR__, 2).'/database/data/dataset_summary.json';
    $summary = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

    expect($summary['source_rows'])->toBe(9913)
        ->and($summary['cohort_2023_students'])->toBe(415)
        ->and($summary['students_with_4_source_terms'])->toBe(375)
        ->and($summary['students_with_incomplete_source_terms'])->toBe(40)
        ->and($summary['research_samples_included'])->toBe(415)
        ->and($summary['research_samples_excluded'])->toBe(0);
});
