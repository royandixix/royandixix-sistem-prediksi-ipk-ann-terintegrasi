@extends('layouts.admin')

@section('title', 'Dataset Penelitian')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Dataset Penelitian
            </h1>
            <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-500">
                Integrasi data akademik mahasiswa Teknik Informatika angkatan 2023 untuk input ANN
                IPS Semester 1-5 dan target IPK kumulatif Semester 6.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.dataset.sync') }}">
            @csrf
            <button
                type="submit"
                class="inline-flex h-11 items-center justify-center rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-300"
            >
                Sinkronkan Dataset
            </button>
        </form>
    </div>

    <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-sm leading-6 text-emerald-950">
        <p class="font-semibold">Filter khusus Teknik Informatika sudah diterapkan</p>
        <p class="mt-1">
            Populasi penelitian sekarang diambil dari <strong>Akm20231.xlsx</strong> sebagai data master,
            kemudian difilter berdasarkan <strong>Kode Prodi = 55201</strong>. Dari {{ number_format($summary['filter']['master_rows_all_programs']) }} mahasiswa seluruh prodi,
            hasil filter adalah tepat <strong>{{ number_format($summary['filter']['master_rows_after_filter']) }} mahasiswa Teknik Informatika</strong>.
            NIM awalan 232 hanya digunakan sebagai pemeriksaan tambahan, bukan sebagai cara utama menentukan prodi.
            Mahasiswa yang tidak memiliki data pada semester berikutnya tetap dipertahankan sebagai anggota populasi dan tidak diganti mahasiswa dari prodi lain.
        </p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Data Awal AKM 20231', 'value' => $summary['filter']['master_rows_all_programs'], 'desc' => 'Seluruh program studi sebelum filter'],
                ['label' => 'Mahasiswa Teknik Informatika', 'value' => $summary['cohort_2023_students'], 'desc' => 'Hasil filter Kode Prodi 55201'],
                ['label' => 'Siap Training ANN', 'value' => $summary['ann_ready_samples'], 'desc' => 'IPS 1-5 dan target IPK lengkap'],
                ['label' => 'Data Belum Lengkap', 'value' => $summary['incomplete_samples'], 'desc' => 'Tetap tercatat, tidak dipakai training'],
            ];
        @endphp

        @foreach($cards as $card)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-400">{{ $card['label'] }}</p>
                <p class="mt-3 text-3xl font-bold text-slate-800">{{ number_format($card['value']) }}</p>
                <p class="mt-2 text-xs text-slate-400">{{ $card['desc'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Pemetaan Variabel Penelitian</h2>
            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Variabel Sistem</th>
                            <th class="px-4 py-3">Sumber Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($summary['mapping'] as $variable => $source)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ strtoupper($variable) }}</td>
                                <td class="px-4 py-3 leading-6 text-slate-600">{{ $source }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Kelengkapan Variabel</h2>
            <dl class="mt-4 space-y-3 text-sm">
                @foreach([
                    'IPS Semester 1' => $summary['availability']['ips_1'],
                    'IPS Semester 2' => $summary['availability']['ips_2'],
                    'IPS Semester 3' => $summary['availability']['ips_3'],
                    'IPS Semester 4' => $summary['availability']['ips_4'],
                    'IPS Semester 5' => $summary['availability']['ips_5'],
                    'Target IPK Semester 6' => $summary['availability']['ipk_akhir_aktual'],
                ] as $label => $value)
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="font-bold text-slate-800">{{ number_format($value) }} / {{ number_format($summary['cohort_2023_students']) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Status Database</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <dt class="text-slate-500">Mahasiswa TI di database</dt>
                    <dd class="font-bold text-slate-800">{{ number_format($summary['database_students']) }}</dd>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <dt class="text-slate-500">Sampel penelitian di database</dt>
                    <dd class="font-bold text-slate-800">{{ number_format($summary['database_research_samples']) }}</dd>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <dt class="text-slate-500">Siap prediksi (IPS 1-5 lengkap)</dt>
                    <dd class="font-bold text-blue-600">{{ number_format($summary['database_prediction_ready_samples']) }}</dd>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <dt class="text-slate-500">Siap training (IPS 1-5 + target)</dt>
                    <dd class="font-bold text-violet-600">{{ number_format($summary['database_ann_ready_samples']) }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Pembagian Dataset ANN Default</h2>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-xl bg-blue-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Training 80%</p>
                    <p class="mt-2 text-3xl font-bold text-blue-700">{{ number_format($summary['default_split']['training_count']) }}</p>
                </div>
                <div class="rounded-xl bg-violet-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-violet-500">Testing 20%</p>
                    <p class="mt-2 text-3xl font-bold text-violet-700">{{ number_format($summary['default_split']['testing_count']) }}</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-6 text-slate-500">
                Pembagian dihitung dari {{ number_format($summary['ann_ready_samples']) }} data lengkap dengan random seed
                {{ $summary['default_split']['random_seed'] }}. Data kosong tidak diubah menjadi 0 dan tidak digunakan untuk training.
            </p>
        </section>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Berkas Audit Dataset</h2>
                <p class="mt-1 text-sm text-slate-400">
                    Unduh hasil filter prodi, data penelitian 415 mahasiswa, data belum lengkap, dan ringkasan preprocessing.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach([
                    'akm20231' => 'Filter AKM 20231',
                    'akm20232' => 'Filter AKM 20232',
                    'raw' => 'Data Mhs Mentah',
                    'processed' => 'Data Penelitian',
                    'excluded' => 'Data Belum Lengkap',
                    'summary' => 'Ringkasan JSON',
                ] as $type => $label)
                    <a href="{{ route('admin.dataset.download', $type) }}"
                        class="inline-flex h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
