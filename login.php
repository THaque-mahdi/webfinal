<?php
require_once 'auth.php';

if ($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill all fields!'); window.history.back();</script>";
        exit;
    }
    
    $result = $auth->login($email, $password);
    
    if ($result === "success") {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('$result'); window.history.back();</script>";
    }
    exit;
}
?>