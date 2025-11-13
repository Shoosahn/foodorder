<?php
require_once __DIR__ . '/../database/config.php';

class Menu {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    /** 
     * Ambil semua menu
     */
    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM menu ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** 
     * Ambil satu menu berdasarkan ID
     */
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil menu berdasarkan kategori
     */
    public function getByKategori($kategori) {
        if (empty($kategori)) return [];
        $stmt = $this->pdo->prepare("SELECT * FROM menu WHERE kategori = ?");
        $stmt->execute([$kategori]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah menu baru
     */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO menu (nama, harga, stok, gambar, kategori)
            VALUES (:nama, :harga, :stok, :gambar, :kategori)
        ");
        return $stmt->execute([
            ':nama' => $data['nama'],
            ':harga' => $data['harga'],
            ':stok' => $data['stok'],
            ':gambar' => $data['gambar'] ?? null,
            ':kategori' => $data['kategori']
        ]);
    }

    /**
     * Update data menu
     */
    public function update($id, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE menu 
            SET nama = :nama, harga = :harga, stok = :stok, gambar = :gambar, kategori = :kategori 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':nama' => $data['nama'],
            ':harga' => $data['harga'],
            ':stok' => $data['stok'],
            ':gambar' => $data['gambar'] ?? null,
            ':kategori' => $data['kategori'],
            ':id' => $id
        ]);
    }

    /**
     * Hapus menu
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM menu WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Kurangi stok setelah pembelian (untuk pelanggan / kasir)
     */
    public function reduceStock($id, $qty) {
        $stmt = $this->pdo->prepare("
            UPDATE menu SET stok = stok - :qty WHERE id = :id AND stok >= :qty
        ");
        $stmt->execute([':qty' => $qty, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Cek apakah stok masih cukup
     */
    public function hasStock($id, $qty) {
        $stmt = $this->pdo->prepare("SELECT stok FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        $stok = $stmt->fetchColumn();
        return $stok !== false && $stok >= $qty;
    }
}
