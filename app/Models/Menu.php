<?php

    class Menu {
        private $pdo;

        public function __construct($pdo) {
            $this->pdo = $pdo;
        }
        public function getAll() {
            $stmt = $this->pdo->query("SELECT * FROM menus ORDER BY id ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function countAll() {
            return $this->pdo->query("SELECT COUNT(*) FROM menus")->fetchColumn();
        }

        // CREATE
        public function create($title, $subtitle = '', $image = '', $content = '', $created_at = null) {
            $created_at = $created_at ?: date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare("
                INSERT INTO menus (title, subtitle, image, content, created_at)
                VALUES (?, ?, ?, ?, ?)
            ");
            return $stmt->execute([$title, $subtitle, $image, $content, $created_at]);
        }

        // GET BY ID
        public function getById($id) {
            $stmt = $this->pdo->prepare("SELECT * FROM menus WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // UPDATE
        public function update($id, $title, $subtitle = '', $image = '', $content = '', $created_at = null) {
            $query = "UPDATE menus SET title = ?, subtitle = ?, image = ?, content = ?";
            $params = [$title, $subtitle, $image, $content];
            
            if ($created_at !== null) {
                $query .= ", created_at = ?";
                $params[] = $created_at;
            }
            
            $query .= " WHERE id = ?";
            $params[] = $id;

            $stmt = $this->pdo->prepare($query);
            return $stmt->execute($params);
        }

        // DELETE
        public function delete($id) {
            $stmt = $this->pdo->prepare("DELETE FROM menus WHERE id = ?");
            return $stmt->execute([$id]);
        }
    }
?>