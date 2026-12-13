<?php
declare(strict_types=1);

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {}

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return $this->nama . ' (' . static::class . ') - Rp'
            . number_format($this->hitungGaji(), 0, ',', '.');
    }
}

class Guru extends Pegawai
{
    private const TARIF_MENGAJAR = 50_000;

    public function __construct(
        string $nama,
        float $gajiPokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->jamMengajar * self::TARIF_MENGAJAR;
    }
}

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, 0.0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }
        return $total;
    }
}

// Percobaan terpisah agar program utama tetap bisa dijalankan:
// class GuruUji extends Guru
// {
//     public function info(): string { return 'Uji'; }
// }
// Fatal error: Cannot override final method Pegawai::info()
