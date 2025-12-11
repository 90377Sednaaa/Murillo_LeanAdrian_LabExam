<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$old_email = $_SESSION['old_email'] ?? '';
unset($_SESSION['errors'], $_SESSION['success'], $_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="styles.css" />
  <title>Login Page</title>
</head>

<body>
  <div class="Header">
    <p>UM CCE</p>
  </div>
  <div class="content">
    <div class="form-container2">
      <?php if (!empty($errors)): ?>
        <div class="error">
          <?php foreach ($errors as $error): ?>
            <?php echo htmlspecialchars($error); ?><br>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <div class="header-container">
        <p>Log in your account</p>
        <p>Login now</p>
      </div>
      <form action="php-handlers/login.php" method="POST">
        <div class="input-fields">
          <p>Email</p>
          <input type="email" name="email" value="<?php echo htmlspecialchars($old_email); ?>" />
        </div>
        <div class="input-fields">
          <p>Password</p>
          <input type="password" name="password" />
        </div>
        <button>Submit</button>
      </form>
      <div class="sign">
        <p>Don't have an account? <a href="register.php">Sign up.</a></p>
      </div>
    </div>
    <div class="image-container">
      <img class="cce_logo" src="cce_logo.png" alt="cce logo" />
    </div>
  </div>
</body>

</html>