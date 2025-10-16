<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_helper.php';
$title = $title ?? 'Restaurant Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="/assets/css/main.css" />
  <link rel="stylesheet" href="/style.css" />
</head>
<body>
  <?php include __DIR__ . '/navbar.php'; ?>
  <main class="container">
