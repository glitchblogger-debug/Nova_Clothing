<?php

namespace App\Controllers;

use Core\Controller;
use Core\Database;

class AuthController extends Controller
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function login(): void
    {
        $this->view('login', [
            'title' => 'Login - NOVA',
        ]);
    }

    public function registerForm(): void
    {
        $this->view('register', [
            'title' => 'Register - NOVA',
        ]);
    }

    public function loginPost(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validate input
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header('Location: /nova-app/public/login');
            return;
        }

        // Check user credentials
        $user = $this->db->query("SELECT * FROM users WHERE email = ?", [$email])->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: /nova-app/public/');
            return;
        }

        $_SESSION['error'] = 'Invalid credentials';
        header('Location: /nova-app/public/login');
    }

    public function register(): void
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate input
        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header('Location: /nova-app/public/login');
            return;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'Passwords do not match';
            header('Location: /nova-app/public/login');
            return;
        }

        // Check if email already exists
        $existingUser = $this->db->query("SELECT id FROM users WHERE email = ?", [$email])->fetch();
        if ($existingUser) {
            $_SESSION['error'] = 'Email already exists';
            header('Location: /nova-app/public/login');
            return;
        }

        // Create new user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $this->db->query(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)",
            [$name, $email, $hashedPassword]
        );

        $_SESSION['success'] = 'Registration successful! Please login.';
        header('Location: /nova-app/public/login');
    }
}
