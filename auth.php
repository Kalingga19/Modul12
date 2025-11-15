<?php
    class auth {
        
        public static function startSession() {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        }

        public static function login($userData) {
            self::startSession();
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['nama'] = $userData['nama'];
            $_SESSION['nim'] = $userData['nim'];
            $_SESSION['angkatan'] = $userData['angkatan'];
            $_SESSION['role'] = $userData['role'];
            $_SESSION['departemen'] = $userData['departemen'];
            $_SESSION['foto'] = $userData['foto'];
        }

        public static function logout() {
            self::startSession();
            session_unset();
            session_destroy();
        }

        public static function isLoggedIn() {
            self::startSession();
            return isset($_SESSION['user_id']);
        }

        public static function requireLogin() {
            if (!self::isLoggedIn()) {
                header("Location: login.php");
                exit;
            }
        }

        public static function getUser() {
            self::startSession();
            if (!self::isLoggedIn()) {
                return null;
            }
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'nama' => $_SESSION['nama'],
                'nim' => $_SESSION['nim'],
                'angkatan' => $_SESSION['angkatan'],
                'role' => $_SESSION['role'],
                'departemen' => $_SESSION['departemen'],
                'foto' => $_SESSION['foto']
            ];
        }

        public static function isMenteri() {
            $user = self::getUser();
            return $user && $user['role'] === 'menteri';
        }

        public static function isKepalaDepartemen() {
            $user = self::getUser();
            return $user && $user['role'] === 'kepala_departemen';
        }

        public static function requireKepalaDepartemen() {
            self::requireLogin();
            if (!self::isKepalaDepartemen()) {
                header("Location: index.php?msg=forbidden");
                exit;
            }
        }
    }
?>
