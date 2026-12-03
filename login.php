<?php
/*
  login.php - manager login
  Sets $_SESSION['manager'] on success, then goes to manage.php.
  Assumes settings.php defines $host, $user, $pwd, $sql_db.
*/
session_start();

if (!empty($_SESSION['manager'])) {
    header('Location: manage.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

const MAX_ATTEMPTS = 5;     // failed tries allowed
const LOCK_SECONDS = 60;    // lock-out time after that

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $locked = isset($_SESSION['locked_until']) && time() < $_SESSION['locked_until'];

    if ($locked) {
        $error = 'Too many failed attempts. Please wait a minute and try again.';
    } elseif (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please enter your username and password.';
        } else {
            require_once 'settings.php';
            $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
            if (!$conn) {
                $error = 'Service unavailable. Please try again later.';
            } else {
                mysqli_set_charset($conn, 'utf8mb4');
                $stmt = mysqli_prepare($conn, 'SELECT password_hash FROM users WHERE username = ?');
                mysqli_stmt_bind_param($stmt, 's', $username);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $storedHash);
                $found = mysqli_stmt_fetch($stmt);
                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                if ($found && password_verify($password, $storedHash)) {
                    session_regenerate_id(true);       // stop session fixation
                    $_SESSION['manager']  = $username;
                    $_SESSION['csrf']     = bin2hex(random_bytes(32));
                    unset($_SESSION['failed_attempts'], $_SESSION['locked_until']);
                    header('Location: manage.php');
                    exit;
                }

                // Same message for "no such user" and "wrong password"
                $error = 'Incorrect username or password.';
                $_SESSION['failed_attempts'] = ($_SESSION['failed_attempts'] ?? 0) + 1;
                if ($_SESSION['failed_attempts'] >= MAX_ATTEMPTS) {
                    $_SESSION['locked_until']    = time() + LOCK_SECONDS;
                    $_SESSION['failed_attempts'] = 0;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manager login - SwinBURN</title>
  <!-- TODO: replace this head/header/footer with your shared includes -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
  <div class="login-box">
    <h1>Manager login</h1>

    <?php if ($error): ?>
      <p class="form-error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <fieldset>
        <legend>Sign in</legend>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div class="form-row">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($username) ?>"
                 autocomplete="username" required>
        </div>
        <div class="form-row">
          <label for="password">Password</label>
          <input type="password" id="password" name="password"
                 autocomplete="current-password" required>
        </div>
        <div class="form-buttons">
          <button type="submit">Log in</button>
        </div>
      </fieldset>
    </form>
  </div>
</main>
</body>
</html>
