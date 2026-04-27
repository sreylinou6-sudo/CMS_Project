<?php
    session_start();
    if (!isset($_SESSION["username"])) {
        header("Location: ../../public");
        exit(); 
    }

    require_once __DIR__ . "/../../config/database.php"; 
    require_once __DIR__ . "/../Controllers/PostController.php";

    $id = $_GET["id"] ?? null;

    if ($id) {
        $postController = new PostController($con);
        
        $postData = $postController->showById($id);
        if ($postData) {
            $imagePath = "../../public/images/Upload/" . $postData["image"];
            
            // Delete physical image file
            if (!empty($postData["image"]) && file_exists($imagePath)) {
                unlink($imagePath);
            }
            
            // Use PostController to delete from database ("Old Function" logic)
            if ($postController->destroy($id)) {
                // Success redirect handled by dashboard.php check
            }
        }
    }
    header("Location: dashboard.php?msg=deleted");
    exit();
?>