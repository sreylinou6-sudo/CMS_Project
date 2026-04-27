<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/../app/Controllers/MenuController.php";
    require_once __DIR__ . "/../app/Controllers/PostController.php";

    $id = $_GET['id'] ?? null;
    if (!$id) {
        header("Location: index.php");
        exit();
    }

    $menuController = new MenuController($pdo);
    $postController = new PostController($con);

    $menu = $menuController->edit($id); 
    
    // Get associated posts for this menu section
    $relatedPosts = $postController->getByCategory($id);

    if (!$menu) {
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | <?= htmlspecialchars($menu['title']) ?> </title>
    <?php include_once __DIR__ . '/../app/Views/Components/head.php'; ?>
    <style>
        .fw-black { font-weight: 900; }
        .ls-wide { letter-spacing: 2px; }
        .ls-1 { letter-spacing: 1px; }
        .bg-gradient-dark {
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 100%);
        }
        .hover-zoom {
            transition: transform 0.5s ease;
        }
        .hover-zoom:hover {
            transform: scale(1.05);
        }
        .transition-up {
            transition: transform 0.3s ease;
        }
        .transition-up:hover {
            transform: translateY(-8px);
        }
        .min-vh-50 { min-height: 50vh; }
    </style>
</head>
<body class="bg-light">
    <?php include_once __DIR__ . '/../app/Views/Components/header.php'; ?>
    <?php 
    $heroTitle = !empty($menu['subtitle']) ? $menu['subtitle'] : $menu['title'];
    $heroImage = !empty($menu['image']) ? "images/Upload/" . $menu['image'] : "";
    ?>
    <main class="container py-5">
        <div class="mb-5 d-flex align-items-end justify-content-between">
            <div>
                <span class="badge bg-primary mb-2 px-3 py-2 rounded-0 text-uppercase ls-wide">Collection</span>
                <h2 class="display-6 fw-black text-dark mb-0"><?= htmlspecialchars($menu['title']) ?></h2>
            </div>
            <div class="text-muted small fw-bold text-uppercase d-none d-md-block">
                Showing <?= count($relatedPosts) ?> Stories
            </div>
        </div>
        <div class="row g-4">
            <?php if (empty($relatedPosts)): ?>
                <div class="col-12">
                    <div class="py-5 border-top border-bottom border-2 text-center">
                        <h3 class="text-muted fw-light">The archive is currently quiet.</h3>
                        <p class="text-secondary">Check back soon for new updates in <?= htmlspecialchars($menu['title']) ?>.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($relatedPosts as $index => $post): ?>
                    <?php if ($index === 0): ?>
                        <div class="col-12 mb-2">
                            <div class="card border-0 bg-dark text-white overflow-hidden shadow-lg rounded-0 min-vh-50">
                                <?php if (!empty($post['image'])): ?>
                                    <img src="images/Upload/<?= htmlspecialchars($post['image']) ?>" class="card-img opacity-50 object-fit-cover" alt="..." style="height: 450px;">
                                <?php endif; ?>
                                <div class="card-img-overlay d-flex flex-column justify-content-end p-4 p-md-5 bg-gradient-dark">
                                    <div class="col-lg-7">
                                        <div class="mb-2">
                                            <span class="text-primary fw-bold">NEWEST STORY</span> — 
                                            <span class="small opacity-75"><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                                        </div>
                                        <h2 class="display-5 fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h2>
                                        <p class="lead mb-4 opacity-75 d-none d-md-block"><?= htmlspecialchars($post['subtitle'] ?? '') ?></p>
                                        <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary btn-lg rounded-0 px-4">Read Featured Post</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="h-100 d-flex flex-column border-0 border-top border-dark border-3 pt-3 transition-up">
                                <div class="mb-3">
                                    <?php if (!empty($post['image'])): ?>
                                        <div class="overflow-hidden">
                                            <img src="images/Upload/<?= htmlspecialchars($post['image']) ?>" 
                                                class="img-fluid object-fit-cover hover-zoom" 
                                                style="height: 240px; width: 100%;" 
                                                alt="<?= htmlspecialchars($post['title']) ?>">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex align-items-center mb-2">
                                    <span class="small text-muted fw-bold text-uppercase ls-1">
                                        <?= date('M d, Y', strtotime($post['created_at'])) ?>
                                    </span>
                                </div>

                                <h4 class="fw-bold">
                                    <a href="post.php?id=<?= $post['id'] ?>" class="text-dark text-decoration-none">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </h4>
                                
                                <p class="text-muted small mb-4">
                                    <?= htmlspecialchars(mb_strimwidth($post['subtitle'] ?? '', 0, 100, "...")) ?>
                                </p>

                                <div class="mt-auto">
                                    <a href="post.php?id=<?= $post['id'] ?>" class="link-dark fw-black text-uppercase small text-decoration-none border-bottom border-2 border-primary">
                                        Full Story <i class="fa-solid fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>


    <footer>
        <?php include_once __DIR__ . '/../app/Views/Components/footer.php'; ?>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .transition-hover { transition: transform 0.3s ease; }
        .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
        .object-fit-cover { object-fit: cover !important; }
    </style>
</body>
</html>
