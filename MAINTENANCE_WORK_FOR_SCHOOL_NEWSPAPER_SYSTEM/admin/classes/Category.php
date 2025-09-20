<?php

require_once 'Database.php';


class Category extends Database {
    
    public function createCategory($name, $description = '') {
        $sql = "INSERT INTO article_categories (name, description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$name, $description]);
    }

   
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM article_categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM article_categories ORDER BY name";
        return $this->executeQuery($sql);
    }

    
    public function updateCategory($id, $name, $description = '') {
        $sql = "UPDATE article_categories SET name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $description, $id]);
    }

    
    public function deleteCategory($id) {
        $sql = "DELETE FROM article_categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    
    public function categoryNameExists($name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM article_categories WHERE name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM article_categories WHERE name = ?";
            $result = $this->executeQuerySingle($sql, [$name]);
        }
        return $result['count'] > 0;
    }

    
    public function getArticleCount($category_id) {
        $sql = "SELECT COUNT(*) as count FROM articles WHERE category_id = ?";
        $result = $this->executeQuerySingle($sql, [$category_id]);
        return $result['count'];
    }
}
?>
