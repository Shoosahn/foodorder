<?php
require_once __DIR__ . '/../database/config.php';

class Order {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Buat pesanan
    public function createOrder($user_id, $items) {
        try {
            if (!isset($user_id) || empty($user_id)) {
                throw new Exception("User ID tidak boleh kosong");
            }

            $this->pdo->beginTransaction();

            if (!isset($items) || !is_array($items) || empty($items)) {
                throw new Exception("Items tidak boleh kosong");
            }

            $total = 0;
            $stmtMenu = $this->pdo->prepare("SELECT harga, stok FROM menu WHERE id=? FOR UPDATE");

            // Simpan harga menu untuk detail pesanan
            $menuData = [];

            foreach ($items as $it) {
                $stmtMenu->execute([$it['menu_id']]);
                $menu = $stmtMenu->fetch(PDO::FETCH_ASSOC);
                if (!$menu) throw new Exception("Menu tidak ditemukan");
                if ($menu['stok'] < $it['qty']) throw new Exception("Stok untuk {$it['name']} tidak cukup");

                $total += $menu['harga'] * $it['qty'];

                // Simpan harga dari DB agar tidak bergantung dari frontend
                $menuData[$it['menu_id']] = $menu['harga'];
            }

            // Simpan pesanan
            $stmtOrder = $this->pdo->prepare("INSERT INTO pesanan (id_pengguna, total, status) VALUES (?,?, 'menunggu')");
            $stmtOrder->execute([$user_id, $total]);
            $order_id = $this->pdo->lastInsertId();

            // Simpan detail pesanan & kurangi stok
            $stmtDetail = $this->pdo->prepare("INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga) VALUES (?,?,?,?)");
            $stmtStock = $this->pdo->prepare("UPDATE menu SET stok=stok-? WHERE id=?");

            foreach ($items as $it) {
                $harga = $menuData[$it['menu_id']];
                $stmtDetail->execute([$order_id, $it['menu_id'], $it['qty'], $harga]);
                $stmtStock->execute([$it['qty'], $it['menu_id']]);
            }

            $this->pdo->commit();
            return $order_id;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
