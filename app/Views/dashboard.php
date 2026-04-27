<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Security check
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    require_once __DIR__ . "/../../config/database.php";
    require_once __DIR__ . "/../Controllers/PostController.php";
    
    $postController = new PostController($con); // Using $con as expected by Post model
    $result = $postController->getAllPosts();

    function e($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Admin Dashboard</title>
    <?php include_once __DIR__ . '/Components/head.php'; ?>
    <style>
        /* Essential helper for this "Advanced" look */
        .hover-border-primary:hover {
            border-color: #0d6efd !important;
            background-color: #f8fbff !important;
            cursor: pointer;
        }
        .transition-all {
            transition: all 0.2s ease-in-out;
        }
        .ls-1 {
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body class="bg-light">

    <?php include_once __DIR__ . "/Components/header.php"; ?>

    <main class="container py-4">
        <!-- Dashboard Intro -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">All Posts </h2>
                <p class="text-muted small">Create or add your posts  here!!!! Enjoy your posts!</p>
            </div>
            <a href="addpost.php" class="btn btn-success">
                <i class="fa-solid fa-plus me-1"></i> Add New Post
            </a>
        </div>

        <!-- Alert Notification -->
        <?php if (isset($_GET['msg'])): ?>
            <?php
                $alertType = 'info';
                $alertText = '';
                switch($_GET['msg']) {
                    case 'added': $alertType = 'success'; $alertText = 'Successfully published!'; break;
                    case 'updated': $alertType = 'warning'; $alertText = 'Post revised!'; break;
                    case 'deleted': $alertType = 'danger'; $alertText = 'Post discarded.'; break;
                }
            ?>
            <div class="alert alert-<?= $alertType ?> alert-dismissible fade show shadow-sm" role="alert">
                <strong><?= ucfirst($alertType) ?>:</strong> <?= $alertText ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">All Posts <span class="badge bg-light text-primary border ms-2 fw-normal"><?= count($result) ?></span></h5>
                <div class="input-group input-group-sm w-25 d-none d-lg-flex">
                    <input type="text" class="form-control" placeholder="Search...">
                    <span class="input-group-text"><i class="fa-solid fa-search text-muted"></i></span>
                </div>
            </div>
            <div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 fw-bold mb-0 text-dark">Article Management</h2>
    </div>

    <div class="row">
        <div class="col-12">
            <?php if (!empty($result)): ?>
                <?php foreach ($result as $post): ?>
                    <div class="p-3 mb-3 bg-white rounded-3 border shadow-sm hover-border-primary transition-all">
                        <div class="row align-items-center g-3">
                            
                            <div class="col-md-5">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <?php if (!empty($post['image'])): ?>
                                            <img src="../../public/images/Upload/<?= e($post['image']) ?>" 
                                                 class="rounded-3 border" 
                                                 style="width: 64px; height: 64px; object-fit: cover;" 
                                                 alt="">
                                        <?php else: ?>
                                            <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center" 
                                                 style="width: 64px; height: 64px;">
                                                <i class="fa-solid fa-image text-muted opacity-25 fa-lg"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ms-3 overflow-hidden">
                                        <h6 class="text-dark fw-bold mb-1 text-truncate"><?= e($post['title']) ?></h6>
                                        <p class="text-muted small mb-0 text-truncate">
                                            <?= e(mb_strimwidth($post['subtitle'] ?? '', 0, 60, "...")) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="d-flex justify-content-around align-items-center">
                                    <div class="text-center">
                                        <span class="d-block small text-muted text-uppercase fw-bold ls-1" style="font-size: 0.7rem;">Published</span>
                                        <span class="text-dark small fw-medium"><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                                    </div>
                                    <div class="text-center">
                                        <span class="d-block small text-muted text-uppercase fw-bold ls-1" style="font-size: 0.7rem;">Status</span>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3">Live</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 text-md-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="editpost.php?id=<?= e($post['id']) ?>" 
                                       class="btn btn-light border btn-sm px-3 py-2 rounded-2" 
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square text-primary"></i>
                                    </a>
                                    <a href="deletepost.php?id=<?= e($post['id']) ?>" 
                                       class="btn btn-light border btn-sm px-3 py-2 rounded-2" 
                                       onclick="return confirm('Archive post?');" 
                                       title="Delete">
                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button class="btn btn-light border btn-sm px-2 py-2 rounded-2" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li><a class="dropdown-item small" href="#"><i class="fa-solid fa-eye me-2"></i>Preview</a></li>
                                            <li><a class="dropdown-item small" href="#"><i class="fa-solid fa-share me-2"></i>Share link</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 bg-white border rounded-3 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" style="width: 80px;" class="opacity-25 mb-3" alt="">
                    <h5 class="text-muted">No content found</h5>
                    <a href="addpost.php" class="btn btn-primary mt-2 px-4">Create your first story</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


        </div>
    </main>

    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>