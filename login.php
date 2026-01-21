<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

session_start_safe();

if (is_admin() || current_user_id()) {
    redirect_path(APP_BASE_URL . '/index.php');
}

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!csrf_verify($token)) {
        $error = 'Invalid request (CSRF). Please try again.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');

        // Hardcoded admin
        if (strtolower($email) === strtolower(ADMIN_EMAIL) && $pass === ADMIN_PASSWORD) {
            login_admin();
            redirect_path(APP_BASE_URL . '/admin/dashboard.php');
        }

        $user = user_find_by_email($email);
        if (!$user) {
            $error = 'Email or password is wrong.';
        } else {
            // ban check
            [$banned, $bmsg] = user_is_banned($user);
            if ($banned) {
                $error = $bmsg;
            } elseif (!password_verify_manual($pass, (string)$user['password_salt'], (string)$user['password_hash'])) {
                $error = 'Email or password is wrong.';
            } elseif ((int)$user['is_verified'] !== 1) {
                flash_set('error', 'Please verify your email with OTP first.');
                redirect_path(APP_BASE_URL . '/verify.php?email=' . urlencode((string)$user['email']));
            } else {
                login_user((int)$user['id'], (string)$user['role'], (string)$user['email']);
                // role-based redirect
                switch ((string)$user['role']) {
                    case 'volunteer':
                        redirect_path(APP_BASE_URL . '/dashboard_volunteer.php');
                    case 'vet':
                        redirect_path(APP_BASE_URL . '/dashboard_vet.php');
                    case 'farmer':
                    default:
                        redirect_path(APP_BASE_URL . '/home.php');
                }
            }
        }
    }
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h(APP_NAME) ?> - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold mb-2">Login</h1>
    <p class="text-sm text-gray-600 mb-6">Admin login: <span class="font-mono">admin@gmail.com / admin</span></p>

    <?php if ($flash): ?>
      <div class="mb-4 p-3 rounded <?= $flash['type']==='error' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' ?>">
        <?= h((string)$flash['message']) ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="mb-4 p-3 rounded bg-red-50 text-red-700"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

      <div>
        <label class="block text-sm font-medium">Email</label>
        <input name="email" type="email" value="<?= h($email) ?>" required class="mt-1 w-full rounded-lg border p-2">
      </div>

      <div>
        <label class="block text-sm font-medium">Password</label>
        <input name="password" type="password" required class="mt-1 w-full rounded-lg border p-2">
      </div>

      <button class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg py-2">Login</button>
    </form>

    <div class="mt-4 flex items-center justify-between text-sm">
      <a class="text-green-700 hover:underline" href="<?= h(APP_BASE_URL) ?>/register.php">Create account</a>
      <a class="text-green-700 hover:underline" href="<?= h(APP_BASE_URL) ?>/forgot_password.php">Forgot password?</a>
    </div>
  </div>
</body>
</html>
