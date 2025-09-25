<?php
require_once 'auth.php';

if ($_POST) {
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    
    // Simple validation
    $errors = [];
    
    if (empty($firstName)) $errors[] = "First name is required";
    if (empty($lastName)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($password)) $errors[] = "Password is required";
    if ($password !== $confirmPassword) $errors[] = "Passwords don't match";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    
    if (empty($errors)) {
        $result = $auth->register($firstName, $lastName, $email, $phone, $password);
        
        if ($result === "success") {
            echo "<script>alert('Registration successful! Please login.'); window.location.href='login.html';</script>";
        } else {
            echo "<script>alert('$result'); window.history.back();</script>";
        }
    } else {
        $errorMessage = implode("\\n", $errors);
        echo "<script>alert('$errorMessage'); window.history.back();</script>";
    }
    exit;
}
?>