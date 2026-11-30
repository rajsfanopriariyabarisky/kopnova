<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/database.php';
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$user       = $_SESSION['user'];
$role       = $user['role'] ?? '';
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

$role_labels = [
    'konsumen' => 'Koperasi Konsumen (Pusat)',
    'primer'   => 'Koperasi Primer Kecamatan',
    'petani'   => 'Petani / Pemasok Hulu',
    'buyer'    => 'Buyer / Mitra Pasar'
];
$role_badge = $role_labels[$role] ?? strtoupper($role);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOPNOVA | <?= htmlspecialchars($role_badge) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --kop-forest-950: #042F24;
            --kop-forest-900: #064E3B;
            --kop-emerald-800: #1B5E20;
            --kop-emerald-700: #2E7D32;
            --kop-emerald-600: #059669;
            --kop-emerald-500: #10B981;
            --kop-emerald-100: #DCFCE7;
            --kop-emerald-50: #F0FDF4;
            --kop-canvas: #FAFBF7;
            --kop-slate-900: #0F172A;
            --kop-slate-700: #334155;
            --kop-slate-600: #475569;
            --kop-slate-500: #64748B;
            --kop-border: #E2E8F0;
            --kop-ease: 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--kop-canvas);
            color: var(--kop-slate-900);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        body.kop-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .kop-dashboard-wrap .mobile-nav-trigger {
            display: none !important;
        }
    </style>
</head>
<body class="kop-shell">