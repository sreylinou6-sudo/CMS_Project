<?php
require_once __DIR__ . "/../../config/database.php";

    class Post
    {
        private $db;

        public function __construct($con)
        {
            $this->db = $con;
        }
        public function createPost(
            $title, 
            $subtitle, 
            $content, 
            $image, 
            $created_at, 
            $updated_at,
            $menu_id = null)
        { 
            $stmt = $this->db->prepare("
                INSERT INTO posts(title, subtitle, content, image, created_at, updated_at, menu_id) 
                VALUES(:title, :subtitle, :content, :image, :created_at, :updated_at, :menu_id)
            ");
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':subtitle', $subtitle);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image);
            $stmt->bindParam(':created_at', $created_at);
            $stmt->bindParam(':updated_at', $updated_at);
            $stmt->bindValue(':menu_id', $menu_id, $menu_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            return $stmt->execute();
        }                         
        public function getAllPosts()
        {
            $stmt = $this->db->prepare("SELECT * FROM posts ORDER BY created_at DESC");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        }
        public function getPostById($id)
        {
            $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getPostsByMenuId($menu_id)
        {
            $stmt = $this->db->prepare("SELECT * FROM posts WHERE menu_id = :menu_id ORDER BY created_at DESC");
            $stmt->bindParam(':menu_id', $menu_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function updatePost(
            $id,
            $title,
            $subtitle,
            $content,
            $image,
            $created_at,
            $updated_at,
            $menu_id = null
        ) {
            $stmt = $this->db->prepare("
                UPDATE posts 
                SET title = :title, 
                    subtitle = :subtitle, 
                    content = :content, 
                    image = :image, 
                    created_at = :created_at, 
                    updated_at = :updated_at,
                    menu_id = :menu_id
                WHERE id = :id
            ");

            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':subtitle', $subtitle);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image);
            $stmt->bindParam(':created_at', $created_at);
            $stmt->bindParam(':updated_at', $updated_at);
            $stmt->bindValue(':menu_id', $menu_id, $menu_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindParam(':id', $id);

            return $stmt->execute();
        }
        
        public function deletePost($id)
        {
            $stmt = $this->db->prepare("DELETE FROM posts WHERE id = :id");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }
    }
?>