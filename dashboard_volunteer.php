<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
$user = require_user_access();
if (is_admin()) redirect_path(APP_BASE_URL . '/admin/dashboard.php');
if ((string)$user['role'] !== 'volunteer') redirect_path(APP_BASE_URL . '/index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h(APP_NAME) ?> - Volunteer Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Volunteer Dashboard</h1>
      <a class="text-sm text-red-600 hover:underline" href="<?= h(APP_BASE_URL) ?>/logout.php">Logout</a>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
      <p class="text-gray-700">Hi <b><?= h((string)$user['full_name']) ?></b> 👋</p>
      <p class="text-gray-600 mt-2">Role: <span class="font-semibold">Volunteer</span></p>

      <div class="mt-4 p-4 rounded-lg bg-yellow-50 text-yellow-800 text-sm">
        <b>Note:</b> Community Blog & Private Messages are available for <b>Farmers only</b>.
      </div>

      <p class="mt-6 text-sm text-gray-500">(You can customize this dashboard later.)</p>
    </div>
  </div>
</body>
</html>
