<?php

declare(strict_types=1);

class Produk
{
    public function __construct(
        private string $nama,
        private int $harga,
        private int $stok
    ) {}

    public function info(): string
    {
        return "Nama Produk: {$this->nama}\n"
            . "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "\n"
            . "Stok: {$this->stok}";
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}
