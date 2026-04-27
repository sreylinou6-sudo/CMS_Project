<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . "/../../config/database.php";
    require_once __DIR__ . "/../Controllers/PostController.php";
    require_once __DIR__ . "/../Controllers/MenuController.php";

    if (!isset($_SESSION["username"])) {
        header("Location: ../../public");
        exit();
    }

    $menuController = new MenuController($pdo);
    $allMenus = $menuController->getMenus();

    $msg = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
        $title       = $_POST["title"] ?? "";
        $subtitle    = $_POST["subtitle"] ?? "";
        $content     = $_POST["content"] ?? "";
        $menu_id     = !empty($_POST["menu_id"]) ? $_POST["menu_id"] : null;
        $image_name  = $_FILES["image"]["name"] ?? "";
        $created_at  = $_POST["created_at"] ?? date("Y-m-d H:i:s");
        $updated_at  = $_POST["updated_at"] ?? date("Y-m-d H:i:s");

        $post = new PostController($con);

        if (!empty($image_name)) {
            $targetDir = "../../public/images/Upload/";
            $photoDirectory = $targetDir . basename($image_name);
            $temp = $_FILES['image']['tmp_name'];

            if (move_uploaded_file($temp, $photoDirectory)) {
                $post->store($title, $subtitle, $content, $image_name, $created_at, $updated_at, $menu_id);
                header("Location: dashboard.php?msg=added");
                exit();
            } else {
                $msg = "danger|Image upload failed!";
            }
        } else {
            // No image provided, store with empty string
            $post->store($title, $subtitle, $content, '', $created_at, $updated_at, $menu_id);
            header("Location: dashboard.php?msg=added");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Create New Article</title>
    <?php include "Components/head.php";?>
    <!-- TinyMCE Core -->
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#article-editor',
            height: 400,
            plugins: ['advlist', 'autolink', 'lists', 'link', 'image', 'preview', 'searchreplace', 'wordcount', 'emoticons'],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | image emoticons | removeformat',
            skin: 'oxide',
            entity_encoding: 'raw',
            content_style: 'body { font-family: "Poppins", sans-serif; font-size:14px; color: #444 }'
        });
    </script>
</head>
<body class="bg-light">

    <?php include "Components/header.php"; ?>

    <main class="container-fluid py-5 px-md-5">
    <form method="POST" enctype="multipart/form-data">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
                <h2 class="h3 fw-bold mb-0 text-dark">Create New Article</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small text-muted">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Publisher</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-light border px-4 fw-semibold text-muted">Discard</a>
                <button type="submit" class="btn btn-dark shadow-sm px-4 fw-semibold">
                    <i class="fa-solid fa-paper-plane me-2 small"></i>Publish Article
                </button>
            </div>
        </div>

        <?php if ($msg): list($type, $text) = explode('|', $msg); ?>
            <div class="alert alert-<?= $type ?> border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid <?= $type == 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> me-2"></i>
                <?= $text ?>
                <button type="button" class="btn-close" data-bs-alert="dismiss" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm h-100">
                    <div class="mb-5">
                        <label class="form-label text-muted small fw-bold text-uppercase ls-1">Article Headline</label>
                        <input type="text" name="title" class="form-control form-control-lg border-0 border-bottom rounded-0 px-0 fs-1 fw-bold placeholder-glow" placeholder="Enter post title..." required style="box-shadow: none;">
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold text-uppercase ls-1 mb-3">Writing Canvas</label>
                        <div class="editor-container shadow-none">
                             <textarea id="article-editor" name="content" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-sliders me-2 text-primary small"></i>Post Settings
                    </h5>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">SEO SUBTITLE</label>
                        <textarea name="subtitle" class="form-control bg-light border-0" rows="2" placeholder="Brief summary of the article..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">TARGET MENU</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-list-ul small"></i></span>
                            <select name="menu_id" class="form-select bg-light border-0">
                                <option value="">Select Category</option>
                                <?php foreach ($allMenus as $m): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">SCHEDULE DATE</label>
                        <input type="datetime-local" name="created_at" class="form-control bg-light border-0 text-muted small" value="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-4 border shadow-sm">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-image me-2 text-primary small"></i>Cover Image
                    </h5>
                    
                    <div class="upload-zone p-4 border border-2 border-dashed rounded-4 text-center bg-light transition-all">
                        <i class="fa-solid fa-cloud-arrow-up fa-2x text-muted mb-3 opacity-50"></i>
                        <p class="small text-muted mb-3">Upload a high-resolution cover photo.</p>
                        <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<style>
    body { background-color: #f8f9fa; }
    
    /* Editorial feel for Title */
    .ls-1 { letter-spacing: 0.5px; }
    
    .form-control-lg::placeholder {
        color: #dee2e6;
        font-weight: 700;
    }

    /* Modern Focus Styling */
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        background-color: #fff !important;
        box-shadow: none;
    }

    /* Upload zone hover */
    .upload-zone:hover {
        border-color: #0d6efd !important;
        background-color: #f1f7ff !important;
    }

    /* Button specific look */
    .btn-dark {
        background-color: #111;
        border: none;
    }
    .btn-dark:hover {
        background-color: #333;
    }
    
    .transition-all {
        transition: all 0.2s ease;
    }
</style>

    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>