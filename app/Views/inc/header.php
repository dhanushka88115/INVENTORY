<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITENAME ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= URLROOT ?>/public/assets/css/style.css" rel="stylesheet">
    <style>
        body { background-color:#f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #343a40; }
        .sidebar a { color: #c2c7d0; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(255,255,255,0.1); border-radius: 4px; }
        .main-content { padding: 20px; width: 100%; transition: all 0.3s; }
        
        @media (max-width: 768px) {
            .sidebar { display: none; position: fixed; z-index: 1000; height: 100%; }
            .sidebar.show { display: block; width: 250px; }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <?php if(isset($_SESSION['user_id'])) : ?>
        <?php require_once dirname(__FILE__) . '/sidebar.php'; ?>
    <?php endif; ?>
    
    <div class="main-content flex-grow-1">
        <?php if(isset($_SESSION['user_id'])) : ?>
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4 rounded shadow-sm">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary d-md-none me-3" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
                        <i class="bi bi-list"></i>
                    </button>
                    <a class="navbar-brand fw-bold" href="#"><?= SITENAME ?></a>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-muted"><i class="bi bi-person-circle"></i> <?= $_SESSION['username'] ?></span>
                        <a href="<?= URLROOT ?>/auth/logout" class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </div>
                </div>
            </nav>
        <?php endif; ?>
