<?php
require_once __DIR__ . '/../database/config.php';

class Riwayat {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Ambil semua pesanan user
    public function getAllByUser($user_id) {
        $stmt = $this->pdo->prepare("SELECT id, total, status, dibuat_pada FROM pesanan WHERE id_pengguna=? ORDER BY dibuat_pada DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update status pesanan
    public function updateStatus($order_id, $status, $user_id) {
        if (empty($status) || empty($order_id) || empty($user_id)) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE pesanan SET status=? WHERE id=? AND id_pengguna=?");
        $stmt->execute([$status, $order_id, $user_id]);
        return $stmt->rowCount() > 0;
    }
}
