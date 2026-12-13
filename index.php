<?php
declare(strict_types=1);
require_once __DIR__ . '/Praktikum-05.php';

$sekolah = new Sekolah();
$daftar = [
    new Guru('Andi', 4_000_000, 24),
    new Staf('Siti', 3_500_000, 500_000),
    new Honorer('Budi', 25_000, 80),
];

echo '<pre>';
foreach ($daftar as $pegawai) {
    $sekolah->tambahPegawai($pegawai);
    echo htmlspecialchars($pegawai->info(), ENT_QUOTES, 'UTF-8'), PHP_EOL;
}
echo 'Total gaji sekolah - Rp', number_format($sekolah->totalGaji(), 0, ',', '.'), PHP_EOL;
echo '</pre>';
