<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["username"])) {
        header("Location: ../../public");
        exit();
    }
    require_once __DIR__ . "/../../config/database.php"; 
    require_once __DIR__ . "/../Controllers/PostController.php";
    require_once __DIR__ . "/../Controllers/MenuController.php";

    $id = $_GET["id"] ?? null;
    if (!$id) { header("Location: dashboard.php"); exit(); }
    
    $postController = new PostController($pdo);
    $menuController = new MenuController($pdo);
    $allMenus = $menuController->getMenus();

    $row = $postController->showById($id);
    if (!$row) { header("Location: dashboard.php"); exit(); }
    
    $msg = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
        $title      = $_POST["title"];
        $subtitle   = $_POST["subtitle"];
        $content    = $_POST["content"];
        $menu_id    = !empty($_POST["menu_id"]) ? $_POST["menu_id"] : null;
        $created_at = $_POST['created_at'] ?? $row['created_at']; 
        $updated_at = date("Y-m-d H:i:s"); 
        $oldImage   = $_POST["oldPhoto"]; 
        $newImageName = basename($_FILES["image"]["name"]);
        $temp = $_FILES['image']['tmp_name'];
        $finalImagePath = $oldImage;

        // Convert datetime-local to SQL format
        $sql_date = date('Y-m-d H:i:s', strtotime($created_at));

        if (!empty($newImageName)) {
            $targetDir = "../../public/images/Upload/";
            $newFilePath = $targetDir . $newImageName;
            if (move_uploaded_file($temp, $newFilePath)) {
                $oldFullPath = $targetDir . $oldImage;
                if (!empty($oldImage) && file_exists($oldFullPath)) { unlink($oldFullPath); }
                $finalImagePath = $newImageName;
            } else { $msg = "danger|Failed to upload new image."; }
        }

        if (!$msg) {
            if ($postController->update($id, $title, $subtitle, $content, $finalImagePath, $sql_date, $updated_at, $menu_id)) {
                header("Location: dashboard.php?msg=updated");
                exit();
            } else { $msg = "danger|Database update failed."; }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Edit Post</title>
    <?php include "Components/head.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#article-editor',
            height: 400,
            plugins: ['advlist', 'autolink', 'lists', 'link', 'image', 'preview', 'wordcount', 'emoticons'],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | link image media | removeformat',
            skin: 'oxide',
            entity_encoding: 'raw',
            content_style: 'body { font-family: "Poppins", sans-serif; font-size:14px }'
        });
    </script>
</head>
<body class="bg-light">

    <?php include "Components/header.php"; ?>

    <main class="container-fluid py-5 px-md-5">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="oldPhoto" value="<?= htmlspecialchars($row['image']); ?>">

        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="bg-warning-subtle p-3 rounded-3 me-3">
                    <i class="fa-solid fa-pen-nib text-warning fs-4"></i>
                </div>
                <div>
                    <h2 class="h3 fw-bold mb-0 text-dark">Edit Article</h2>
                    <p class="mb-0 small text-muted">Document ID: #<?= $row['id'] ?> • Last modified <?= date('M d, H:i', strtotime($row['created_at'])) ?></p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-outline-secondary px-4 border-0">Discard Changes</a>
                <button type="submit" class="btn btn-warning shadow-sm px-4 fw-bold">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i>Update Story
                </button>
            </div>
        </div>

        <?php if ($msg): list($type, $text) = explode('|', $msg); ?>
            <div class="alert alert-<?= $type ?> border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                <?= $text ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase ls-1">Headline</label>
                            <input type="text" name="title" class="form-control form-control-lg fw-bold border-0 bg-light p-3" value="<?= htmlspecialchars($row['title']); ?>" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label text-muted small fw-bold text-uppercase ls-1 mb-3">Story Content</label>
                            <textarea id="article-editor" name="content"><?= $row['content']; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h6 class="fw-bold mb-0 text-uppercase small text-muted">Featured Media</h6>
                    </div>
                    <div class="card-body px-4 pb-4 text-center">
                        <div class="mb-3 position-relative group">
                            <?php if (!empty($row['image'])): ?>
                                <img src="../../public/images/Upload/<?= htmlspecialchars($row['image']) ?>" 
                                     class="img-fluid rounded-4 shadow-sm border" 
                                     style="height: 200px; width: 100%; object-fit: cover;" alt="">
                            <?php else: ?>
                                <div class="rounded-4 bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fa-solid fa-image fa-3x text-muted opacity-25"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="image" class="form-control form-control-sm bg-light border-0">
                        <div class="mt-2 text-start">
                            <small class="text-muted italic">Current: <?= $row['image'] ?: 'No image set' ?></small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 text-uppercase small text-muted">Meta Settings</h6>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Subtitle / Intro</label>
                            <textarea name="subtitle" class="form-control border-0 bg-light" rows="3"><?= htmlspecialchars($row['subtitle'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Menu Assignment</label>
                            <select name="menu_id" class="form-select border-0 bg-light">
                                <option value="">— Uncategorized —</option>
                                <?php foreach ($allMenus as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= ($row['menu_id'] == $m['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold">Publication Date</label>
                            <input type="datetime-local" name="created_at" class="form-control border-0 bg-light text-muted" value="<?= date('Y-m-d\TH:i', strtotime($row['created_at'])); ?>" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<style>
    body { background-color: #f3f5f7; }
    
    /* Editorial styling */
    .ls-1 { letter-spacing: 0.8px; }
    
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #ffc107 !important;
    }

    /* Custom scrollbar for better look */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>