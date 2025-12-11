<?php
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    // Validation
    if (empty($email)) {
        $errors[] = "Email is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (empty($errors)) {
        $usersFile = '../users.json';
        if (file_exists($usersFile)) {
            $users = json_decode(file_get_contents($usersFile), true) ?? [];

            // Find user
            $userFound = false;
            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    $userFound = true;
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        // Login successful
                        $_SESSION['user'] = [
                            'fullname' => $user['fullname'],
                            'username' => $user['username'],
                            'email' => $user['email']
                        ];
                        header('Location: ../dashboard.php');
                        exit;
                    } else {
                        $errors[] = "Invalid email or password";
                    }
                    break;
                }
            }

            if (!$userFound) {
                $errors[] = "Invalid email or password";
            }
        } else {
            $errors[] = "No users registered yet";
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_email'] = $email;
        header('Location: ../login.php');
        exit;
    }
}
