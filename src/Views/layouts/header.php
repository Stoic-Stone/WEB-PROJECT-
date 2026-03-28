<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Store Pro' ?> - Gestion de Stock</title>
    <link rel="stylesheet" href="<?= str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']) ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>const BASE_URL = '<?= BASE_URL ?>';</script>
</head>
<body class="fade-in">
<?php if (isset($_SESSION['user'])): ?>
<div class="dashboard-layout">
    <aside class="sidebar glass">
        <h2>STORE PRO</h2>
        <nav>
            <ul class="nav-links">
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/products" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'products') ? 'active' : '' ?>">
                        <i class="fas fa-boxes-stacked"></i> Produits
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/admin/users" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'users') ? 'active' : '' ?>">
                        <i class="fas fa-users-gear"></i> Utilisateurs
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($_SESSION['role'] === 'seller' || $_SESSION['role'] === 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/sales/new" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'sales/new') ? 'active' : '' ?>">
                        <i class="fas fa-cart-shopping"></i> Vente (Caisse)
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/sales/history" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], 'history') ? 'active' : '' ?>">
                        <i class="fas fa-file-invoice-dollar"></i> Historique
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/logout" class="nav-link" style="margin-top: 3rem; color: var(--danger)">
                        <i class="fas fa-right-from-bracket"></i> Déconnexion
                    </a>
                </li>
            </ul>
        </nav>
    </aside>
    <main class="main-content">
<?php endif; ?>
