<?php
require_once __DIR__ . "/../Models/Menu.php";

class MenuController {
    private $menu;

    public function __construct($pdo) {
        $this->menu = new Menu($pdo);
    }
    public function getMenus() {
        return $this->menu->getAll();
    }
    // LIST
    public function index($limit, $page) {
        $offset = ($page - 1) * $limit;

        return [
            'data' => $this->menu->getAll($limit, $offset),
            'total' => $this->menu->countAll()
        ];
    }
    public function store($title, $subtitle = '', $image = '', $content = '', $created_at = null) {
        return $this->menu->create($title, $subtitle, $image, $content, $created_at);
    }

    public function edit($id) {
        return $this->menu->getById($id);
    }

     public function update($id, $name, $subtitle = '', $image = '', $content = '', $created_at = null) {
        return $this->menu->update($id, $name, $subtitle, $image, $content, $created_at);
    }

    public function destroy($id) {
        return $this->menu->delete($id);
    }
}