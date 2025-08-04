<?php
class Favorit {
    private $db;

    public function __construct($dbPath) {
        $this->db = new PDO("sqlite:" . $dbPath);
        $this->db->exec("PRAGMA foreign_keys = ON;");
    }

    public function tambahFavorit($user_id, $buku_id) {
        $stmt = $this->db->prepare("INSERT OR IGNORE INTO user_favorit_buku (user_id, buku_id) VALUES (?, ?)");
        return $stmt->execute([$user_id, $buku_id]);
    }

    public function hapusFavorit($user_id, $buku_id) {
        $stmt = $this->db->prepare("DELETE FROM user_favorit_buku WHERE user_id = ? AND buku_id = ?");
        return $stmt->execute([$user_id, $buku_id]);
    }

    public function getFavoritByUser($user_id) {
        $stmt = $this->db->prepare("SELECT b.* FROM buku b
                                    JOIN user_favorit_buku f ON b.id = f.buku_id
                                    WHERE f.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}