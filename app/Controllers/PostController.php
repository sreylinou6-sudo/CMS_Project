<?php
require_once __DIR__ . "/../Models/Post.php";

class PostController
{
    private $postModel;

    public function __construct($db)
    {
        $this->postModel = new Post($db);
    }
    public function getAllPosts() 
    {
        return $this->postModel->getAllPosts();
    }
    public function store(
        $title, 
        $subtitle, 
        $content, 
        $image, 
        $created_at, 
        $updated_at,
        $menu_id = null) 
    {
        return $this->postModel->createPost(
            $title, 
            $subtitle, 
            $content, 
            $image, 
            $created_at, 
            $updated_at,
            $menu_id);
    }
        
    public function showById($id)
    {
        return $this->postModel->getPostById($id);
    }

    public function getByCategory($menu_id)
    {
        return $this->postModel->getPostsByMenuId($menu_id);
    }

    public function update(
        $id, 
        $title, 
        $subtitle, 
        $content, 
        $image, 
        $created_at, 
        $updated_at,
        $menu_id = null)
    {
        return $this->postModel->updatePost(
            $id, 
            $title, 
            $subtitle, 
            $content, 
            $image, 
            $created_at, 
            $updated_at,
            $menu_id);
    }
    
    public function destroy($id)
    {
        return $this->postModel->deletePost($id);
    }
}
