<?php
require_once 'config.php';

class SimpleAuth
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Register new user
    public function register($firstName, $lastName, $email, $phone, $password)
    {
        // Check if email exists
        $stmt = $this->pdo->prepare("SELECT id FROM roamingroutes WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            return "Email already exists!";
        }

        // Insert new user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO roamingroutes (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");

        if ($stmt->execute([$firstName, $lastName, $email, $phone, $hashedPassword])) {
            return "success";
        } else {
            return "Registration failed!";
        }
    }

    // Login user
    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roamingroutes WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            return "success";
        } else {
            return "Invalid email or password!";
        }
    }

    // Get current user
    public function getCurrentUser()
    {
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM roamingroutes WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        }
        return null;
    }
}

// Create auth instance
$auth = new SimpleAuth($pdo);
