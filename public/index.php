<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/../app/Controllers/PostController.php";
    require_once __DIR__ . "/../app/Controllers/MenuController.php";

    $postController = new PostController($con);
    $posts = $postController->getAllPosts();

    $menuController = new MenuController($pdo);
    $homeMenu = $menuController->edit(1);

    $heroTitle = !empty($homeMenu['subtitle']) ? $homeMenu['subtitle'] : (!empty($homeMenu['title']) ? $homeMenu['title'] : "Explore the Unknown");
    $heroText  = !empty($homeMenu['content']) ? $homeMenu['content'] : "Welcome to our modern CMS platform. Discover insightful articles, latest news, and deep dives into the world of technology and beyond.";
    $heroImage = !empty($homeMenu['image']) ? "images/Upload/" . $homeMenu['image'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | <?= htmlspecialchars($heroTitle) ?></title>
    <?php include_once __DIR__ . '/../app/Views/Components/head.php'; ?>
    <style>
        .hero {
            background: #262f56;
            color: #fff;
            padding: 56px 28px 52px;
        }
        .hero-inner { max-width: 580px; }
        .hero-tag {
            display: inline-block;
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 18px;
        }
        .hero h1 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.18;
            margin-bottom: 16px;
        }
        .hero .hero-sub {
            font-size: 15px;
            color: rgba(255,255,255,0.65);
            line-height: 1.7;
            margin-bottom: 28px;
            max-width: 480px;
        }
        .hero .hero-sub p { 
            margin: 0; 
        }
        .hero-btn {
            display: inline-block;
            background: #fff;
            color: #111;
            font-size: 14px;
            font-weight: 600;
            padding: 11px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.15s;
        }
        .hero-btn:hover { 
            background: #e8e8e8; 
        }
        .ls-1 { 
            letter-spacing: 1px; 
        }
        .ls-2 { 
            letter-spacing: 3px; 
        }
        .post-card-premium {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            padding: 20px;
            border-radius: 20px;
        }
        .post-card-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            flex-shrink: 0;
            width: 100%;
            max-width: 380px;
            height: 280px;
        }
        .post-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .post-card-premium:hover .post-card-img {
            transform: scale(1.1);
        }
        .img-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .hover-text-primary:hover {
            color: #0d6efd !important;
        }
        .action-hover {
            opacity: 0.6;
            transition: 0.2s;
        }
        .action-hover:hover {
            opacity: 1;
            transform: translateY(-1px);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.6;
        }
        body {
            background-color: #fdfdfd;
        }
        .post-card-premium:hover {
            background-color: #ffffff;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <?php include_once __DIR__ . '/../app/Views/Components/header.php'; ?>
    <section class="hero">
        <div class="hero-inner">
            <span class="hero-tag">Featured</span>
            <h1><?= htmlspecialchars($heroTitle) ?></h1>
            <div class="hero-sub"><?= $heroText ?></div>
            <a href="#feed" class="hero-btn">Get started</a>
        </div>
    </section>
    <main class="site-main py-5" id="feed">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="d-flex align-items-center mb-5 gap-3">
                        <span class="h6 fw-bold text-uppercase ls-2 mb-0 text-primary">Journal</span>
                        <div class="flex-grow-1 border-top opacity-10"></div>
                        <span class="text-muted small fw-medium">Latest Stories</span>
                    </div>
                    <?php if (!empty($posts)): ?>
                        <div class="row g-5">
                            <?php foreach ($posts as $post): ?>
                                <div class="col-12">
                                    <article class="post-card-premium d-md-flex gap-lg-5 gap-4 align-items-center">
                                        <?php if (!empty($post['image'])): ?>
                                            <div class="post-card-img-wrapper shadow-lg">
                                                <a href="post.php?id=<?= $post['id'] ?>">
                                                    <img
                                                        class="post-card-img"
                                                        src="images/Upload/<?= htmlspecialchars($post['image']) ?>"
                                                        alt="<?= htmlspecialchars($post['title']) ?>"
                                                    >
                                                </a>
                                                <div class="img-badge">New</div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="post-body mt-4 mt-md-0">
                                            <div class="post-meta mb-2 d-flex align-items-center gap-3">
                                                <span class="text-uppercase small fw-bold text-primary ls-1">Post on:</span>
                                                <span class="text-muted small"><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                                                <span class="text-muted small d-none d-sm-inline">· 5 min read</span>
                                            </div>
                                            <h2 class="post-title display-6 fw-bold mb-3">
                                                <a href="post.php?id=<?= $post['id'] ?>" class="text-decoration-none text-dark hover-text-primary transition-all">
                                                    <?= htmlspecialchars($post['title']) ?>
                                                </a>
                                            </h2>
                                            <?php if (!empty($post['subtitle'])): ?>
                                                <p class="post-subtitle text-muted lead mb-3"><?= htmlspecialchars($post['subtitle']) ?></p>
                                            <?php endif; ?>
                                            <div class="post-excerpt text-secondary mb-4 line-clamp-2">
                                                <?= strip_tags($post['content'] ?? '') ?>
                                            </div>
                                            <div class="post-footer d-flex align-items-center justify-content-between pt-3 border-top">
                                                <div class="d-flex gap-3">
                                                    <button class="btn btn-link p-0 text-decoration-none text-dark fw-bold small d-flex align-items-center gap-1 action-hover">
                                                        <i class="fa-regular fa-heart"></i> Like
                                                    </button>
                                                    <button class="btn btn-link p-0 text-decoration-none text-dark fw-bold small d-flex align-items-center gap-1 action-hover">
                                                        <i class="fa-regular fa-comment"></i> Comment
                                                    </button>
                                                </div>
                                                <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                                                    Read Entry <i class="fa-solid fa-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-4 opacity-25">
                                <i class="fa-solid fa-feather-pointed fa-4x text-muted"></i>
                            </div>
                            <h4 class="fw-bold">Silence in the library</h4>
                            <p class="text-muted">We are currently preparing new stories for you.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <?php include_once __DIR__ . '/../app/Views/Components/footer.php'; ?>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>