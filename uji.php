<?php
declare(strict_types=1);
require_once __DIR__ . '/Praktikum-05.php';

function cek(bool $sesuai, string $uji): void
{
    if (!$sesuai) {
        throw new RuntimeException("Gagal - $uji");
    }
    echo "Lulus - $uji", PHP_EOL;
}

$s = new Sekolah();
cek($s->totalGaji() === 0.0, 'Sekolah kosong');
cek((new Pegawai('A', 100))->hitungGaji() === 100.0, 'Gaji pokok');
cek((new ReflectionMethod(Pegawai::class, 'info'))->isFinal(), 'info() final');
foreach ([
    [new Guru('Andi', 4000000, 24), 5200000.0],
    [new Staf('Siti', 3500000, 500000), 4000000.0],
    [new Honorer('Budi', 25000, 80), 2000000.0],
] as [$p, $target]) {
    $kelas = get_class($p);
    cek(is_subclass_of($p, Pegawai::class), "$kelas turunan Pegawai");
    cek((new ReflectionMethod($p, 'hitungGaji'))->getDeclaringClass()->name === $kelas, "$kelas override hitungGaji");
    cek($p->hitungGaji() === $target, $p->info());
    $s->tambahPegawai($p);
}
cek($s->totalGaji() === 11200000.0, 'Total Rp11.200.000');
cek((new Honorer('C', 25000, 0))->hitungGaji() === 0.0, 'Nol jam kerja');
