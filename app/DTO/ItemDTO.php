<?php

namespace App\DTO;

class ItemDTO
{
    public ?string $namaBahan;
    public ?string $kategori;
    public ?string $satuan;
    public ?float $harga;
    public ?string $waktuPengiriman;
    public ?string $noPo;
    public ?string $deskripsiProduk;
    public ?string $fotoBahan;

    public function __construct(array $data)
    {
        $this->namaBahan = $data['nama_bahan'] ?? null;
        $this->kategori = $data['kategori'] ?? null;
        $this->satuan = $data['satuan'] ?? null;
        $this->harga = isset($data['harga']) ? (float)$data['harga'] : null;
        $this->waktuPengiriman = $data['waktu_pengiriman'] ?? null;
        $this->noPo = $data['no_po'] ?? null;
        $this->deskripsiProduk = $data['deskripsi_produk'] ?? null;
        $this->fotoBahan = $data['foto_bahan'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'nama_bahan' => $this->namaBahan,
            'kategori' => $this->kategori,
            'satuan' => $this->satuan,
            'harga' => $this->harga,
            'waktu_pengiriman' => $this->waktuPengiriman,
            'no_po' => $this->noPo,
            'deskripsi_produk' => $this->deskripsiProduk,
            'foto_bahan' => $this->fotoBahan,
        ];
    }
}