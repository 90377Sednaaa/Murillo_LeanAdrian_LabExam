<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['success'], $_SESSION['old_data']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="styles.css" />
  <title>Register Page</title>
</head>

<body>
  <div class="Header">
    <p>UM CCE</p>
  </div>
  <div class="content">
    <div class="form-container">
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
        <p>Create an account</p>
        <p>Signup now</p>
      </div>
      <form action="php-handlers/register.php" method="POST">
        <div class="input-fields">
          <p>Full Name</p>
          <input type="text" name="fullname" value="<?php echo htmlspecialchars($old_data['fullname'] ?? ''); ?>" />
        </div>
        <div class="input-fields">
          <p>Username</p>
          <input type="text" name="username" value="<?php echo htmlspecialchars($old_data['username'] ?? ''); ?>" />
        </div>
        <div class="input-fields">
          <p>Email</p>
          <input type="email" name="email" value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>" />
        </div>
        <div class="input-fields">
          <p>Password</p>
          <input type="password" name="password" />
        </div>
        <button>Submit</button>
      </form>
      <div class="sign">
        <p>Have an account? <a href="login.php">Sign in.</a></p>
      </div>
    </div>
    <div class="image-container">
      <img class="cce_logo" src="cce_logo.png" alt="cce logo" />
    </div>
  </div>
</body>

</html>