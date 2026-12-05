<?php
$pageTitle = $pageTitle ?? 'Employee Directory';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A PHP and MySQL employee CRUD application.">
    <title><?= e($pageTitle) ?> &middot; Employee Directory</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-body-tertiary">
<a class="visually-hidden-focusable skip-link" href="#main-content">Skip to main content</a>

<nav class="navbar navbar-expand-lg navbar-dark app-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-mark"><i class="bi bi-people-fill"></i></span>
            <span>Employee Directory</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-table me-1"></i>Employees
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'create.php' ? 'active' : '' ?>" href="create.php">
                        <i class="bi bi-person-plus me-1"></i>Add employee
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="container py-4 py-lg-5">
<?php require __DIR__ . '/flash.php'; ?>
