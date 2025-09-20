<?php

require_once 'Database.php';

/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {
    /**
     * Retrieves categories from the database.
     * @param int|null $id The category ID to retrieve, or null for all categories.
     * @return array
     */
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM article_categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM article_categories ORDER BY name";
        return $this->executeQuery($sql);
    }

    /**
     * Gets the number of articles in a category.
     * @param int $category_id The category ID.
     * @return int The number of articles.
     */
    public function getArticleCount($category_id) {
        $sql = "SELECT COUNT(*) as count FROM articles WHERE category_id = ?";
        $result = $this->executeQuerySingle($sql, [$category_id]);
        return $result['count'];
    }
}
?>
