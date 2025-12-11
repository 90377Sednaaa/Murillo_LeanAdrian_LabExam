<?php
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    // Validation
    if (empty($fullname)) {
        $errors[] = "Full name is required";
    }

    if (empty($username)) {
        $errors[] = "Username is required";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    // Load existing users (go up one directory)
    $usersFile = '../users.json';
    $users = [];
    if (file_exists($usersFile)) {
        $users = json_decode(file_get_contents($usersFile), true) ?? [];
    }

    // Check if email already exists
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            $errors[] = "Email already registered";
            break;
        }
        if ($user['username'] === $username) {
            $errors[] = "Username already taken";
            break;
        }
    }

    if (empty($errors)) {
        // Add new user
        $users[] = [
            'fullname' => $fullname,
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Save to file
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

        $_SESSION['success'] = "Registration successful! Please login.";
        header('Location: ../login.php');
        exit;
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = [
            'fullname' => $fullname,
            'username' => $username,
            'email' => $email
        ];
        header('Location: ../register.php');
        exit;
    }
}
