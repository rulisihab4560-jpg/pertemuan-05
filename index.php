<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$sekolah = new Sekolah('SDN 2 Ketapang');$sekolah->tambahPegawai(new Guru('Ruli Sihab', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Aulia Pratama', 3500000, 500000));$sekolah->tambahPegawai(new Honorer('Nadia Rahmah', 25000, 80));

echo "=== {$sekolah->getNamaSekolah()} ===\n";
foreach ($sekolah->getDaftarPegawai() as$pegawai) {
    echo $pegawai->info() . "\n";
}

echo "Total Gaji Semua Pegawai: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

/*
 * Catatan percobaan override method final info() pada class anak:
 * Jika di dalam Guru (atau class anak lain) ditulis:
 * public function info(): string { return 'Override'; }
 * PHP akan menolak dengan Fatal error:
 * Cannot override final method Pegawai::info()
 */
