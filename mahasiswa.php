<?php

declare(strict_types=1);

require_once 'Akademik.php';

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlahObject = 0;

    public function __construct(
        public readonly string $nim,
        private string $nama,
        private string $prodi,
        private float $ipk
    ) {
        self::$jumlahObject++;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Prodi: {$this->prodi}\n"
            . "IPK: {$this->ipk}";
    }

    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.51) {
            return Predikat::CUMLAUDE;
        } elseif ($this->ipk >= 3.01) {
            return Predikat::SANGAT_MEMUASKAN;
        }

        return Predikat::MEMUASKAN;
    }

    public static function getJumlahObject(): int
    {
        return self::$jumlahObject;
    }
}
