<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    
    public static function checkRole($allowed_roles) {
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
            header("Location: login.php");
            exit;
        }

        if (!in_array($_SESSION['role'], $allowed_roles)) {
        
            header("Location: dashboard_" . $_SESSION['role'] . ".php");
            exit;
        }
    }

    public static function login($username, $password, $db) {
        $query = "SELECT * FROM users WHERE username = :u LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute(['u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            header("Location: dashboard_" . $user['role'] . ".php");
            exit;
        } else {
            return "Username atau Password salah!";
        }
    }

    public static function logout() {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}