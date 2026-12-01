<?php

namespace Database\Seeders;

use App\Models\SafetyReport;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummySafetyReportSeeder extends Seeder
{
    public function run(): void
    {
        SafetyReport::whereNull('sheet_row_id')->delete();

        $employees = [
            ['nrp' => '21045', 'name' => 'Ahmad Fauzi', 'dept' => 'SVC'],
            ['nrp' => '21088', 'name' => 'Budi Santoso', 'dept' => 'PARTS'],
            ['nrp' => '22012', 'name' => 'Cahyo Pratama', 'dept' => 'BC'],
            ['nrp' => '22034', 'name' => 'Dedi Kurniawan', 'dept' => 'SVC'],
            ['nrp' => '22067', 'name' => 'Eko Prasetyo', 'dept' => 'ADM'],
            ['nrp' => '23009', 'name' => 'Fajar Nugroho', 'dept' => 'PARTS'],
            ['nrp' => '23021', 'name' => 'Gilang Ramadhan', 'dept' => 'ESR'],
            ['nrp' => '23045', 'name' => 'Hendra Wijaya', 'dept' => 'SVC'],
            ['nrp' => '23078', 'name' => 'Indra Permana', 'dept' => 'PARTS'],
            ['nrp' => '23091', 'name' => 'Joko Susilo', 'dept' => 'BC'],
            ['nrp' => '24011', 'name' => 'Kurniawan Putra', 'dept' => 'ADM'],
            ['nrp' => '24025', 'name' => 'Lukman Hakim', 'dept' => 'SVC'],
            ['nrp' => '24039', 'name' => 'Muhammad Rizky', 'dept' => 'CORPU'],
            ['nrp' => '24052', 'name' => 'Nanda Saputra', 'dept' => 'PARTS'],
            ['nrp' => '24064', 'name' => 'Oki Setiawan', 'dept' => 'PARTS'],
            ['nrp' => '24077', 'name' => 'Putra Mahendra', 'dept' => 'BC'],
            ['nrp' => '24089', 'name' => 'Rudi Hartono', 'dept' => 'SVC'],
            ['nrp' => '25003', 'name' => 'Sigit Purnomo', 'dept' => 'ADM'],
            ['nrp' => '25018', 'name' => 'Taufik Hidayat', 'dept' => 'ESR'],
            ['nrp' => '25031', 'name' => 'Umar Bakri', 'dept' => 'CORPU'],
            ['nrp' => '25044', 'name' => 'Wahyu Hidayat', 'dept' => 'PARTS'],
            ['nrp' => '25059', 'name' => 'Yudianto', 'dept' => 'SVC'],
            ['nrp' => '25072', 'name' => 'Zainal Abidin', 'dept' => 'ADM'],
            ['nrp' => '25085', 'name' => 'Arif Rahman', 'dept' => 'BC'],
            ['nrp' => '25096', 'name' => 'Bayu Anggara', 'dept' => 'CORPU'],
        ];

        $locations = [
            'Workshop Area A',
            'Gudang Sparepart Utama',
            'Area Parkir Alat Berat',
            'Pit Mining Sektor 2',
            'Kantor Administrasi Lt. 1',
            'Loading Dock',
            'Fuel Station',
            'Washbay Unit',
        ];

        $descriptions = [
            'Kabel ekstensi terkelupas di dekat area kerja basah, berpotensi korsleting.',
            'Pekerja tidak menggunakan kacamata pelindung saat menggerinda komponen.',
            'Usulan pemasangan cermin cembung di tikungan keluar workshop agar blind spot terlihat.',
            'Langsung membersihkan tumpahan oli di lantai workshop menggunakan absorbent.',
            'Mengikuti kegiatan safety talk pagi dan inspeksi APAR bulanan.',
            'Berpartisipasi dalam kegiatan donor darah dan penanaman pohon CSR.',
            'Menjadi pemateri sosialisasi prosedur LOTO (Lockout/Tagout) untuk tim mekanik.',
            'Posisi penyimpanan tabung oksigen belum dirantai dengan aman.',
        ];

        $now = Carbon::now();
        $periodStart = $now->day >= 25
            ? $now->copy()->day(25)->startOfDay()
            : $now->copy()->subMonth()->day(25)->startOfDay();

        $totalCreated = 0;

        for ($i = 0; $i < 100; $i++) {
            $emp = $employees[array_rand($employees)];

            $unsafeCond = rand(0, 10) < 4;
            $unsafeAct = rand(0, 10) < 3;
            $suggestion = rand(0, 10) < 3;
            $directAction = rand(0, 10) < 3;
            $ehsAct = rand(0, 10) < 3;
            $csrAct = rand(0, 10) < 2;
            $speakerAct = rand(0, 10) < 1;

            if (!$unsafeCond && !$unsafeAct && !$suggestion && !$directAction && !$ehsAct && !$csrAct && !$speakerAct) {
                $unsafeCond = true;
            }

            $points = SafetyReport::calculatePoints(
                $unsafeCond,
                $unsafeAct,
                $suggestion,
                $directAction,
                $directAction,
                $ehsAct,
                $csrAct,
                $speakerAct
            );

            $indicators = [];
            if ($unsafeCond) $indicators[] = 'Kondisi Tidak Aman';
            if ($unsafeAct) $indicators[] = rand(0, 1) ? 'Tindakan Tidak Aman' : 'Near Miss (Hampir Celaka)';
            if ($suggestion) $indicators[] = 'Rekomendasi Perbaikan / Pencegahan';
            if ($directAction) $indicators[] = 'Penanganan Langsung';
            if ($ehsAct) $indicators[] = 'Mengikuti Kegiatan EHS';
            if ($csrAct) $indicators[] = 'Mengikuti Kegiatan CSR';
            if ($speakerAct) $indicators[] = 'Menjadi Narasumber / Pemateri EHS & CSR';

            $reportedAt = $periodStart->copy()->addMinutes(rand(60, max(120, $periodStart->diffInMinutes($now))));

            SafetyReport::create([
                'sheet_row_id' => null,
                'reported_at' => $reportedAt,
                'nrp' => $emp['nrp'],
                'reporter_name' => $emp['name'],
                'department' => $emp['dept'],
                'activity_indicator' => implode(', ', $indicators),
                'indicator_category' => ($csrAct && !$unsafeCond && !$unsafeAct) ? 'CSR' : 'EHS',
                'has_unsafe_condition' => $unsafeCond,
                'has_unsafe_act' => $unsafeAct,
                'has_suggestion' => $suggestion,
                'has_direct_action' => $directAction,
                'has_action' => $directAction,
                'has_ehs_activity' => $ehsAct,
                'has_csr_activity' => $csrAct,
                'has_speaker_activity' => $speakerAct,
                'points' => $points,
                'description' => $descriptions[array_rand($descriptions)],
                'photo_url' => rand(0, 10) < 7 ? 'https://picsum.photos/seed/safety' . rand(1, 15) . '/800/600' : null,
                'location' => $locations[array_rand($locations)],
                'raw_payload' => null,
            ]);

            $totalCreated++;
        }

        $this->command->info("Berhasil membuat {$totalCreated} data laporan dummy.");
    }
}
