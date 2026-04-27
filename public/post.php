<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/../app/Controllers/PostController.php";
    require_once __DIR__ . "/../app/Controllers/MenuController.php";

    $id = $_GET['id'] ?? null;
    if (!$id) {
        header("Location: index.php");
        exit();
    }

    $postController = new PostController($con);
    $post = $postController->showById($id);

    if (!$post) {
        header("Location: index.php");
        exit();
    }

    // Get menu for breadcrumb or context
    $menuController = new MenuController($pdo);
    $parentMenu = $post['menu_id'] ? $menuController->edit($post['menu_id']) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | <?= htmlspecialchars($post['title']) ?> </title>
    <?php include_once __DIR__ . '/../app/Views/Components/head.php'; ?>
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .ls-1 { letter-spacing: 1px; }
        .ls-2 { letter-spacing: 3px; }
        .post-hero-wrapper {
            position: relative;
            overflow: hidden;
        }
        .post-hero-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 20%, rgba(0,0,0,0.8) 100%);
        }
        .post-hero-content {
            position: absolute;
            bottom: 0;
            left: 0;
            z-index: 2;
        }
        .article-body {
            font-size: 1.15rem;
            color: #334155 !important;
        }
        .dropcap::first-letter {
            float: left;
            font-size: 4rem;
            line-height: 0.8;
            padding-top: 4px;
            padding-right: 8px;
            padding-left: 3px;
            font-weight: 800;
            color: #0d6efd;
        }
        .btn-white { background: white; border: 1px solid #eee; }
        .btn-white:hover { background: #f8f9fa; transform: translateY(-2px); }
        .hover-lift:hover { transform: translateY(-3px); }
        .transition-all { transition: all 0.3s ease; }
        .reading-progress-container {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 4px;
            background: transparent; z-index: 9999;
        }
        #reading-progress-bar {
            height: 100%; background: #0d6efd; width: 0%; transition: width 0.1s;
        }
    </style>
</head>
<body class="bg-light">
    <?php include_once __DIR__ . '/../app/Views/Components/header.php'; ?>
    <main class="container py-5 mt-md-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="bg-white rounded-5 shadow-lg border-0 overflow-hidden animate__animated animate__fadeInUp">
                    <?php if (!empty($post['image'])): ?>
                        <div class="post-hero-wrapper position-relative">
                            <img src="images/Upload/<?= htmlspecialchars($post['image']) ?>" 
                                class="w-100 object-fit-cover" 
                                style="height: 500px;" 
                                alt="<?= htmlspecialchars($post['title']) ?>">
                            <div class="post-hero-overlay"></div>
                            <div class="post-hero-content p-4 p-md-5 text-white">
                                <span class="badge rounded-pill bg-primary px-3 py-2 mb-3 shadow-sm ls-1 text-uppercase">Featured Article</span>
                                <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
                                <div class="d-flex align-items-center gap-3 opacity-75">
                                    <span class="small"><i class="fa-regular fa-calendar me-1"></i> <?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                                    <span class="small"><i class="fa-regular fa-clock me-1"></i> 6 min read</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-5 border-bottom">
                            <h1 class="display-4 fw-bold mb-3 text-dark"><?= htmlspecialchars($post['title']) ?></h1>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4 p-md-5">
                        <?php if (!empty($post['subtitle'])): ?>
                            <p class="lead fw-medium text-dark mb-5 ps-3 border-start border-primary border-4 italic" style="font-size: 1.4rem;">
                                <?= htmlspecialchars($post['subtitle']) ?>
                            </p>
                        <?php endif; ?>
                        <div class="article-body text-secondary lh-lg mb-5 dropcap">
                            <?= $post['content'] ?>
                        </div>    
                        <a href="index.php" class="btn btn-dark rounded-pill px-5 py-2 shadow transition-all hover-lift">
                            <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Post
                        </a>
                    </div>
                </article>
                <div class="mt-5 text-center">
                    <p class="text-muted small text-uppercase ls-2">Thanks for reading</p>
                    <div class="divider mx-auto mb-4" style="width: 50px; height: 3px; background: #0d6efd;"></div>
                </div>
            </div>
        </div>
    </main>



<script>
    // Cool Reading Progress Logic
    window.onscroll = function() {
        let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        let scrolled = (winScroll / height) * 100;
        document.getElementById("reading-progress-bar").style.width = scrolled + "%";
    };
</script>

    <!-- Footer -->
    <footer>
        <?php include_once __DIR__ . '/../app/Views/Components/footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .article-body p { margin-bottom: 1.5rem; }
        .uppercase { text-transform: uppercase; }
        .tracking-wider { letter-spacing: 0.1em; }
        .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }
    </style>
</body>
</html>
