<?php
class UserController
{
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user'])) {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $users = json_decode(file_get_contents('data/users.json'), true) ?? [];

            foreach ($users as $user) {
                if ($user['email'] === $email && password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $email;

                    header('Location: index.php?controller=buku&action=index');
                    exit;
                }
            }

            $error = "Email atau password salah.";
        }

        include 'views/user/login.php';
    }

    public function register()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $users = json_decode(file_get_contents('data/users.json'), true) ?? [];

            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    $error = "Email sudah terdaftar.";
                    include 'views/user/register.php';
                    return;
                }
            }

            $users[] = [
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ];

            file_put_contents('data/users.json', json_encode($users, JSON_PRETTY_PRINT));

            $_SESSION['user'] = $email;
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        include 'views/user/register.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header('Location: index.php?controller=user&action=login');
        exit;
    }
}