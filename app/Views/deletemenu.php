<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Security check - assuming admin only for menu management
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit();
    }

    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../Controllers/MenuController.php';
    require_once __DIR__ . '/../Controllers/PostController.php';

    $id = $_GET['id'] ?? null;
    if (!$id) {
        die("ID not found");
    }

    // 1. Protect Home Menu (ID 1)
    if ($id == 1) {
        header("Location: menuManage.php?msg=restricted");
        exit();
    }

    $menuController = new MenuController($pdo);
    $postController = new PostController($pdo);

    // 2. Fetch Menu and Post images for cleanup
    $menuData = $menuController->edit($id);
    $relatedPosts = $postController->getByCategory($id);

    if ($menuData) {
        $uploadDir = "../../public/images/Upload/";

        // Cleanup Menu Image
        if (!empty($menuData['image'])) {
            $menuImagePath = $uploadDir . $menuData['image'];
            if (file_exists($menuImagePath)) {
                unlink($menuImagePath);
            }
        }

        // Cleanup associated Post Images
        foreach ($relatedPosts as $post) {
            if (!empty($post['image'])) {
                $postImagePath = $uploadDir . $post['image'];
                if (file_exists($postImagePath)) {
                    unlink($postImagePath);
                }
            }
        }

        // 3. Delete Menu (DB Cascade will handle Post records)
        $menuController->destroy($id);
    }

    header("Location: menuManage.php?msg=deleted");
    exit();
?>