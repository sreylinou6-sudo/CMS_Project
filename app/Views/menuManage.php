<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit();
    }

    require_once __DIR__ . "/../../config/database.php";
    require_once __DIR__ . "/../Controllers/MenuController.php";

    $menuController = new MenuController($pdo);
    $page   = $_GET['page'] ?? 1;
    $limit  = 10;
    $result = $menuController->index($limit, $page);
    $menus  = $result['data'];
    $total  = $result['total'];
    $pages  = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Menu Management</title>
    <?php include_once __DIR__ . '/Components/head.php'; ?>
    <style>
        body { 
            background-color: #f8f9fa; 
        }
        .hover-active-border:hover {
            border-color: #0d6efd !important;
            background-color: #ffffff;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08) !important;
            transform: translateY(-2px);
        }
        .bg-success-subtle { 
            background-color: #e8f5e9 !important; 
        }
        .bg-primary-subtle { 
            background-color: #eef2ff !important; 
        }
        .transition-all {
            transition: all 0.2s ease-in-out;
        }
        label {
            text-transform: uppercase;
            color: #adb5bd !important;
        }
        .btn:focus, .form-control:focus {
            box-shadow: none !important;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <?php include_once __DIR__ . "/Components/header.php"; ?>
    <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <h1 class="h4 fw-bold mb-0 text-dark">Menu Management</h1>
                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                    <?= count($menus) ?> Total
                </span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="input-group shadow-sm d-none d-md-flex" style="width: 250px;">
                    <input type="text" class="form-control border-end-0" placeholder="Search menus...">
                    <span class="input-group-text bg-white border-start-0 text-muted">
                        <i class="fa-solid fa-magnifying-glass small"></i>
                    </span>
                </div>
                <a href="createmenu.php" class="btn btn-primary shadow-sm px-4 py-2 fw-bold rounded-3">
                    <i class="fa-solid fa-plus me-2"></i>Add New Menu
                </a>
            </div>
        </div>
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-info border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-info me-2"></i>
                Menu operation processed.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="row g-3">
            <?php if (!empty($menus)): ?>
                <?php foreach ($menus as $menu): ?>
                    <div class="col-12">
                        <div class="card border border-light-subtle shadow-sm rounded-3 hover-active-border transition-all">
                            <div class="card-body p-3">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="ms-3">
                                                <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($menu['title']) ?></h6>
                                                <p class="text-muted small mb-0">ID: #<?= $menu['id'] ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-center text-md-start">
                                        <label class="d-block text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">TARGET URL</label>
                                        <code class="text-primary small fw-medium"><?= htmlspecialchars($menu['url'] ?? '/') ?></code>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <label class="d-block text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">ORDER</label>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <?php if ($menu['id'] == 1): ?>
                                                <button class="btn btn-light text-muted border px-3 disabled" title="System Locked">
                                                    <i class="fa-solid fa-lock"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="editmenu.php?id=<?= $menu['id'] ?>" class="btn btn-outline-primary border-light-subtle shadow-sm px-3 bg-white">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="deletemenu.php?id=<?= $menu['id'] ?>" class="btn btn-outline-danger border-light-subtle shadow-sm px-3 bg-white" onclick="return confirm('Delete this menu?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                                <button class="btn btn-outline-secondary border-light-subtle shadow-sm px-2 bg-white" type="button">
                                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5 bg-white border rounded-3 shadow-sm">
                    <i class="fa-solid fa-list-check fa-3x text-muted opacity-25 mb-3"></i>
                    <h5 class="text-muted">No menu items found.</h5>
                    <a href="createmenu.php" class="btn btn-primary mt-2">Create New Menu</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>