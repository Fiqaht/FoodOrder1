<?php
// includes/header.php
// $pageTitle must be set before including this file
if (!isset($pageTitle)) $pageTitle = 'Food Ordering System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | NomNom Canteen</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #1a1a2e;
            --brand-accent: #e8b86d;
            --brand-accent-dark: #c9973a;
            --brand-green: #2d6a4f;
            --brand-green-light: #52b788;
            --brand-cream: #fdf8f0;
            --brand-surface: #ffffff;
            --brand-muted: #6c757d;
            --brand-border: #e9ecef;
            --radius-lg: 1.25rem;
            --radius-xl: 2rem;
            --shadow-card: 0 8px 32px rgba(26,26,46,0.10);
            --shadow-hover: 0 16px 48px rgba(26,26,46,0.18);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--brand-cream);
            color: var(--brand-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            flex: 1;
        }

        /* ── NAVBAR ── */
        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--brand-accent) !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand-sub {
            font-size: 0.65rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            display: block;
            margin-top: -4px;
        }
        .navbar {
            background: var(--brand-primary) !important;
            padding: 0.75rem 0;
            box-shadow: 0 2px 20px rgba(26,26,46,0.3);
        }
        .navbar .nav-link {
            color: rgba(255,255,255,0.75) !important;
            font-weight: 500;
            font-size: 0.875rem;
            letter-spacing: 0.3px;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .navbar .nav-link:hover, .navbar .nav-link.active {
            color: var(--brand-accent) !important;
            background: rgba(232,184,109,0.1);
        }
        .btn-logout-nav {
            background: rgba(220,53,69,0.15);
            color: #ff6b6b !important;
            border: 1px solid rgba(220,53,69,0.3);
            border-radius: 0.5rem !important;
            font-size: 0.875rem !important;
            transition: all 0.2s;
        }
        .btn-logout-nav:hover {
            background: rgba(220,53,69,0.3) !important;
            color: #ff6b6b !important;
        }
        .navbar-user-badge {
            background: rgba(232,184,109,0.15);
            border: 1px solid rgba(232,184,109,0.3);
            color: var(--brand-accent);
            border-radius: 2rem;
            padding: 0.3rem 0.9rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* ── PAGE WRAPPER ── */
        .page-wrapper {
            padding: 2.5rem 0 4rem;
        }

        /* ── CARDS ── */
        .card-modern {
            background: var(--brand-surface);
            border: 1px solid var(--brand-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-card);
            transition: box-shadow 0.3s, transform 0.3s;
            overflow: hidden;
        }
        .card-modern:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            border: 1.5px solid var(--brand-border);
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.9375rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fafafa;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-accent);
            box-shadow: 0 0 0 3px rgba(232,184,109,0.18);
            background: #fff;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--brand-primary);
            margin-bottom: 0.4rem;
        }
        .input-group-text {
            background: #f0ebe0;
            border: 1.5px solid var(--brand-border);
            border-radius: 0.75rem 0 0 0.75rem;
            color: var(--brand-accent-dark);
        }
        .input-group .form-control {
            border-radius: 0 0.75rem 0.75rem 0;
        }

        /* ── BUTTONS ── */
        .btn-brand {
            background: linear-gradient(135deg, var(--brand-accent) 0%, var(--brand-accent-dark) 100%);
            color: var(--brand-primary);
            font-weight: 700;
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 2rem;
            font-size: 0.9375rem;
            letter-spacing: 0.3px;
            transition: all 0.25s;
            box-shadow: 0 4px 15px rgba(232,184,109,0.35);
        }
        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(232,184,109,0.5);
            color: var(--brand-primary);
        }
        .btn-brand:active { transform: translateY(0); }

        .btn-green {
            background: linear-gradient(135deg, var(--brand-green-light) 0%, var(--brand-green) 100%);
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 2rem;
            transition: all 0.25s;
            box-shadow: 0 4px 15px rgba(82,183,136,0.35);
        }
        .btn-green:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(82,183,136,0.5);
            color: white;
        }

        .btn-outline-brand {
            border: 1.5px solid var(--brand-accent);
            color: var(--brand-accent-dark);
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-outline-brand:hover {
            background: var(--brand-accent);
            color: var(--brand-primary);
        }

        /* ── ALERTS ── */
        .alert {
            border: none;
            border-radius: 0.875rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef3c7; color: #92400e; }

        /* ── FOOTER ── */
        .site-footer {
            background: var(--brand-primary);
            color: rgba(255,255,255,0.45);
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }
        .site-footer span { color: var(--brand-accent); }

        /* ── VALIDATION ── */
        .form-control.is-invalid { border-color: #ef4444; }
        .form-control.is-valid { border-color: #22c55e; }
        .invalid-feedback { font-size: 0.8rem; color: #ef4444; font-weight: 500; }
        .valid-feedback { font-size: 0.8rem; color: #22c55e; font-weight: 500; }

        /* ── PAGE HEADER ── */
        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 2.25rem;
            color: var(--brand-primary);
        }
        .page-header .accent-line {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--brand-accent), var(--brand-green-light));
            border-radius: 2px;
            margin: 0.75rem auto;
        }
        .page-header p {
            color: var(--brand-muted);
            font-size: 0.95rem;
        }

        /* ── SPINNER ── */
        .spinner-brand { color: var(--brand-accent); }

        /* Responsive tweaks */
        @media (max-width: 576px) {
            .page-header h1 { font-size: 1.75rem; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= isset($_SESSION['username']) ? 'menu.php' : 'login.php' ?>">
            <span class="navbar-brand-text">🍽 NomNom</span>
            <span class="navbar-brand-sub">Canteen System</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'menu.php' ? 'active' : '' ?>" href="menu.php">
                            <i class="bi bi-grid-3x3-gap me-1"></i>Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="bi bi-receipt me-1"></i>My Order
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <span class="navbar-user-badge">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        </span>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="nav-link btn-logout-nav px-3" href="logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'login.php' ? 'active' : '' ?>" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'register.php' ? 'active' : '' ?>" href="register.php">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="container">
