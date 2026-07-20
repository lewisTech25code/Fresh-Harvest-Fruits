<?php
$root_url = '/freshharvest';
require_once __DIR__ . '/db.php';
$currentUser = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fresh Harvest Fruits & Juice Ltd — organic fruits, cold-pressed juices, fast delivery and business solutions.">
    <meta name="theme-color" content="#2E7D32">
    <title>Fresh Harvest Fruits & Juice Ltd</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $root_url; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script defer src="<?php echo $root_url; ?>/assets/js/main.js"></script>
</head>
<body class="theme-light">
<div class="site-shell">