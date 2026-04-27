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
    $msg = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
        $title      = $_POST['title'] ?? '';
        $subtitle   = $_POST['subtitle'] ?? '';
        $content    = $_POST['content'] ?? '';
        $created_at = $_POST['created_at'] ?? date('Y-m-d\TH:i');
        $image_name = $_FILES["image"]["name"] ?? "";

        // Convert datetime-local to SQL format
        $sql_date = date('Y-m-d H:i:s', strtotime($created_at));

        try {
            if (!empty($image_name)) {
                $targetDir = "../../public/images/Upload/";
                $photoDirectory = $targetDir . basename($image_name);
                $temp = $_FILES['image']['tmp_name'];

                if (move_uploaded_file($temp, $photoDirectory)) {
                    $menuController->store($title, $subtitle, $image_name, $content, $sql_date);
                    header("Location: menuManage.php?msg=added");
                    exit();
                } else {
                    $msg = "danger|Image upload failed!";
                }
            } else {
                $menuController->store($title, $subtitle, '', $content, $sql_date);
                header("Location: menuManage.php?msg=added");
                exit();
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $msg = "danger|Error: A menu with this title already exists.";
            } else {
                $msg = "danger|System error occurred. Please try again.";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS CORE | Create Navigation & Page</title>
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
        
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
                <h2 class="h3 fw-bold mb-0 text-dark">Create New Menu</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small text-muted">
                        <li class="breadcrumb-item"><a href="menuManage.php" class="text-decoration-none text-muted">Navigation</a></li>
                        <li class="breadcrumb-item active" aria-current="page">New Item</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="menuManage.php" class="btn btn-light border px-4 fw-semibold text-muted shadow-sm">Cancel</a>
                <button type="submit" class="btn btn-primary shadow-sm px-4 fw-bold">
                    <i class="fa-solid fa-plus-circle me-2 small"></i>Save Menu
                </button>
            </div>
        </div>

        <?php if ($msg): list($type, $text) = explode('|', $msg); ?>
            <div class="alert alert-<?= $type ?> border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid <?= $type == 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> me-2"></i>
                <?= $text ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm h-100">
                    
                    <div class="mb-5">
                        <label class="form-label text-muted small fw-bold text-uppercase ls-1">Link Label</label>
                        <input type="text" name="title" class="form-control form-control-lg border-0 border-bottom rounded-0 px-0 fs-1 fw-bold" placeholder="e.g. Services" required autofocus style="box-shadow: none;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase ls-1">Hero Heading (Subtitle)</label>
                        <input type="text" name="subtitle" class="form-control bg-light border-0 p-3" placeholder="Enter the main header for this page...">
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold text-uppercase ls-1 mb-3">Page Content</label>
                        <div class="editor-wrapper rounded-3 overflow-hidden">
                             <textarea id="menu-content-editor" name="content"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center">
                            <i class="fa-solid fa-gear me-2 text-primary small"></i>Menu Settings
                        </h5>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">PUBLICATION DATE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-calendar-alt small"></i></span>
                                <input type="datetime-local" name="created_at" class="form-control bg-light border-0 text-muted" value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>
                        </div>

                        <div class="p-3 bg-primary-subtle rounded-3 border border-primary-subtle">
                            <div class="d-flex">
                                <i class="fa-solid fa-circle-info text-primary mt-1 me-2"></i>
                                <p class="small text-primary mb-0">
                                    Adding a menu item creates a new navigation link and a corresponding landing page.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="fa-solid fa-map-signs fa-3x text-muted opacity-25"></i>
                        </div>
                        <h6 class="fw-bold">Navigation Tip</h6>
                        <p class="small text-muted mb-0">
                            Short labels work best. Try to keep your link labels under 12 characters for better mobile display.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<style>
    /* Styling to match the Article UI */
    body { background-color: #f3f5f7; }
    .ls-1 { letter-spacing: 0.8px; }

    /* Large Title Input styling */
    .form-control-lg::placeholder {
        color: #dee2e6;
        font-weight: 700;
    }

    .form-control:focus {
        background-color: #fff !important;
        box-shadow: none;
        border-color: #0d6efd;
    }

    /* Custom color for alert info */
    .bg-primary-subtle { background-color: #eef2ff !important; }
    
    .editor-wrapper {
        border: 1px solid #dee2e6;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
    }
</style>

    <footer>
        <?php include_once __DIR__ . "/Components/footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
