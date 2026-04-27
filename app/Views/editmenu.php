<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    // Security check
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit();
    }

    require_once __DIR__ . "/../../config/database.php";
    require_once __DIR__ . "/../Controllers/MenuController.php";

    $menuController = new MenuController($pdo);
    $id = $_GET['id'] ?? null;
    if (!$id) {
        header("Location: menuManage.php");
        exit();
    }

    $msg = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name       = $_POST['name'] ?? '';
        $subtitle   = $_POST['subtitle'] ?? '';
        $content    = $_POST['content'] ?? '';
        $created_at = $_POST['created_at'] ?? '';
        $image_name = $_FILES["image"]["name"] ?? "";
        $old_image  = $_POST['old_image'] ?? "";

        // Convert datetime-local to SQL format if provided
        $sql_date = !empty($created_at) ? date('Y-m-d H:i:s', strtotime($created_at)) : null;

        if (!empty($name)) {
            try {
                $final_image = $old_image;

                if (!empty($image_name)) {
                    $targetDir = "../../public/images/Upload/";
                    $photoDirectory = $targetDir . basename($image_name);
                    $temp = $_FILES['image']['tmp_name'];

                    if (move_uploaded_file($temp, $photoDirectory)) {
                        $final_image = $image_name;
                    }
                }

                $menuController->update($id, $name, $subtitle, $final_image, $content, $sql_date);
                header("Location: menuManage.php?msg=updated");
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $msg = "danger|Error: A menu with this title already exists.";
                } else {
                    $msg = "danger|System error occurred. Please try again.";
                }
            }
        }
    }
    $menu = $menuController->edit($id);
    if (!$menu) {
        header("Location: menuManage.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Edit Menu & Page</title>
    <?php include_once __DIR__ . '/Components/head.php'; ?>
    <!-- TinyMCE -->
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#menu-content-editor',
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

    <?php include_once __DIR__ . "/Components/header.php"; ?>

    <main class="container-fluid py-5 px-md-5 bg-light min-vh-100">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="old_image" value="<?= htmlspecialchars($menu['image'] ?? '') ?>">

        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="bg-primary-subtle p-3 rounded-3 me-3">
                    <i class="fa-solid fa-route text-primary fs-4"></i>
                </div>
                <div>
                    <h2 class="h3 fw-bold mb-0 text-dark">Update Menu</h2>
                    <p class="mb-0 small text-muted">Editing: <span class="fw-bold text-primary"><?= htmlspecialchars($menu['title'] ?? 'Menu Item') ?></span> • ID: #<?= $menu['id'] ?></p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="menuManage.php" class="btn btn-outline-secondary px-4 border-0">Discard Changes</a>
                <button type="submit" class="btn btn-primary shadow-sm px-4 fw-bold">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                </button>
            </div>
        </div>

        <?php if ($msg): list($type, $text) = explode('|', $msg); ?>
            <div class="alert alert-<?= $type ?> border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-info me-2"></i>
                <?= $text ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-5">
                            <label class="form-label text-muted small fw-bold text-uppercase ls-1">Link Label</label>
                            <input type="text" name="name" class="form-control form-control-lg fw-bold border-0 border-bottom rounded-0 px-0 fs-2" value="<?= htmlspecialchars($menu['title'] ?? '') ?>" required autofocus style="box-shadow: none;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase ls-1">Hero Heading (Subtitle)</label>
                            <input type="text" name="subtitle" class="form-control bg-light border-0 p-3" value="<?= htmlspecialchars($menu['subtitle'] ?? '') ?>" placeholder="Update the main heading...">
                        </div>

                        <div class="mb-0">
                            <label class="form-label text-muted small fw-bold text-uppercase ls-1 mb-3">Page Content</label>
                            <textarea id="menu-content-editor" name="content"><?= $menu['content'] ?? '' ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 text-uppercase small text-muted ls-1">Publication Settings</h6>
                        
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Publication Date</label>
                            <div class="input-group bg-light rounded-3 overflow-hidden">
                                <span class="input-group-text border-0 bg-transparent text-muted"><i class="fa-solid fa-calendar-days"></i></span>
                                <input type="datetime-local" name="created_at" class="form-control border-0 bg-transparent text-muted ps-0" value="<?= date('Y-m-d\TH:i', strtotime($menu['created_at'])) ?>" required>
                            </div>
                        </div>
                        <hr class="my-4 opacity-5">
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<style>
    .ls-1 { letter-spacing: 0.8px; }
    
    /* Title styling */
    .form-control-lg:focus {
        border-color: #0d6efd !important;
    }

    /* Soft accents */
    .bg-primary-subtle { background-color: #eef2ff !important; }
    
    /* Select text inside light inputs */
    .bg-light:focus {
        background-color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>

    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>