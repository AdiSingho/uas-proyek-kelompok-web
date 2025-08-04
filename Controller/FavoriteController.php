<?php
require_once 'Model/Favorit.php';
require_once 'Model/Buku.php';

class FavoritController {
    private $model;

    public function __construct() {
        $this->model = new Favorit('data/database.db');
    }

    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $favorit = $this->model->getFavoritByUser($_SESSION['user_id']);
        include 'views/user/favorit.php';
    }

    public function tambah() {
        session_start();
        if (isset($_GET['buku_id']) && isset($_SESSION['user_id'])) {
            $this->model->tambahFavorit($_SESSION['user_id'], $_GET['buku_id']);
        }
        header("Location: index.php?page=buku");
    }

    public function hapus() {
        session_start();
        if (isset($_GET['buku_id']) && isset($_SESSION['user_id'])) {
            $this->model->hapusFavorit($_SESSION['user_id'], $_GET['buku_id']);
        }
        header("Location: index.php?page=favorit");
    }
}