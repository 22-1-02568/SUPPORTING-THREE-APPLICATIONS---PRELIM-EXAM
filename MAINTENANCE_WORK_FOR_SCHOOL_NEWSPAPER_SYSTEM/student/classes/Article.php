<?php  

require_once 'Database.php';
require_once 'User.php';

class Article extends Database {
 
    public function createArticle($title, $content, $author_id, $category_id = null, $image_path = null) {
        $sql = "INSERT INTO articles (title, content, author_id, category_id, image_path, is_active) VALUES (?, ?, ?, ?, ?, 1)";
        return $this->executeNonQuery($sql, [$title, $content, $author_id, $category_id, $image_path]);
    }

  
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name 
                    FROM articles a
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN article_categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id 
                LEFT JOIN article_categories c ON a.category_id = c.category_id
                ORDER BY a.created_at DESC";

        return $this->executeQuery($sql);
    }

    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name 
                    FROM articles a
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN article_categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id 
                LEFT JOIN article_categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1 
                ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN article_categories c ON a.category_id = c.category_id
                WHERE a.author_id = ? 
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    
    public function updateArticle($id, $title, $content, $category_id = null, $image_path = null) {
        if ($image_path) {
            $sql = "UPDATE articles SET title = ?, content = ?, category_id = ?, image_path = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $category_id, $image_path, $id]);
        } else {
            $sql = "UPDATE articles SET title = ?, content = ?, category_id = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
        }
    }
    
   
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$is_active, $id]);
    }


    
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    
    public function deleteArticleAndNotify($id, $admin_id) {
        
        $article = $this->getArticles($id);
        if (!$article) {
            return false;
        }

        
        $userObj = new User();
        $admin = $userObj->getUsers($admin_id);
        
       
        $message = "Your article '{$article['title']}' was deleted by admin {$admin['username']}.";
        
        
        $this->pdo->beginTransaction();
        
        try {
            
            $this->deleteArticle($id);
            
            
            $this->createNotification($article['author_id'], $message);
            
           
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            
            $this->pdo->rollBack();
            return false;
        }
    }

    
    public function createNotification($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $message]);
    }

    
    public function getNotifications($user_id, $unread_only = false) {
        if ($unread_only) {
            $sql = "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC";
        } else {
            $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
        }
        return $this->executeQuery($sql, [$user_id]);
    }

    
    public function markNotificationAsRead($notification_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE notification_id = ?";
        return $this->executeNonQuery($sql, [$notification_id]);
    }

    
    public function createEditRequest($article_id, $requester_id) {
        
        $sql = "SELECT * FROM edit_requests WHERE article_id = ? AND requester_id = ? AND status = 'pending'";
        $existing = $this->executeQuerySingle($sql, [$article_id, $requester_id]);
        
        if ($existing) {
            return false; 
        }
        
       
        $article = $this->getArticles($article_id);
        if (!$article) {
            return false;
        }
        
        
        $userObj = new User();
        $requester = $userObj->getUsers($requester_id);
        
        
        $message = "User {$requester['username']} has requested edit access to your article '{$article['title']}'.";
        
       
        $this->pdo->beginTransaction();
        
        try {
           
            $sql = "INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)";
            $this->executeNonQuery($sql, [$article_id, $requester_id]);
            
            
            $this->createNotification($article['author_id'], $message);
            
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            
            $this->pdo->rollBack();
            return false;
        }
    }

   
    public function getEditRequests($article_id, $status = null) {
        if ($status) {
            $sql = "SELECT er.*, u.username FROM edit_requests er
                    JOIN school_publication_users u ON er.requester_id = u.user_id
                    WHERE er.article_id = ? AND er.status = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$article_id, $status]);
        } else {
            $sql = "SELECT er.*, u.username FROM edit_requests er
                    JOIN school_publication_users u ON er.requester_id = u.user_id
                    WHERE er.article_id = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$article_id]);
        }
    }

   
    public function getEditRequestsByUser($user_id, $status = null) {
        if ($status) {
            $sql = "SELECT er.*, a.title, u.username as author_name FROM edit_requests er
                    JOIN articles a ON er.article_id = a.article_id
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    WHERE er.requester_id = ? AND er.status = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$user_id, $status]);
        } else {
            $sql = "SELECT er.*, a.title, u.username as author_name FROM edit_requests er
                    JOIN articles a ON er.article_id = a.article_id
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    WHERE er.requester_id = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$user_id]);
        }
    }

  
    public function getEditRequestsForAuthor($author_id, $status = null) {
        if ($status) {
            $sql = "SELECT er.*, a.title, u.username as requester_name FROM edit_requests er
                    JOIN articles a ON er.article_id = a.article_id
                    JOIN school_publication_users u ON er.requester_id = u.user_id
                    WHERE a.author_id = ? AND er.status = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$author_id, $status]);
        } else {
            $sql = "SELECT er.*, a.title, u.username as requester_name FROM edit_requests er
                    JOIN articles a ON er.article_id = a.article_id
                    JOIN school_publication_users u ON er.requester_id = u.user_id
                    WHERE a.author_id = ?
                    ORDER BY er.created_at DESC";
            return $this->executeQuery($sql, [$author_id]);
        }
    }

  
    public function updateEditRequestStatus($request_id, $status) {
       
        $sql = "SELECT er.*, a.title, a.author_id, u.username as requester_name 
                FROM edit_requests er
                JOIN articles a ON er.article_id = a.article_id
                JOIN school_publication_users u ON er.requester_id = u.user_id
                WHERE er.request_id = ?";
        $request = $this->executeQuerySingle($sql, [$request_id]);
        
        if (!$request) {
            return false;
        }
        
        
        $this->pdo->beginTransaction();
        
        try {
            
            $sql = "UPDATE edit_requests SET status = ? WHERE request_id = ?";
            $this->executeNonQuery($sql, [$status, $request_id]);
            
           
            $message = "Your edit request for article '{$request['title']}' has been {$status}.";
            
            
            $this->createNotification($request['requester_id'], $message);
            
            
            if ($status === 'approved') {
                $sql = "INSERT INTO article_editors (article_id, editor_id) VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE created_at = CURRENT_TIMESTAMP";
                $this->executeNonQuery($sql, [$request['article_id'], $request['requester_id']]);
            }
            
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            
            $this->pdo->rollBack();
            return false;
        }
    }

    
    public function getSharedArticles($user_id) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                JOIN article_editors ae ON a.article_id = ae.article_id
                LEFT JOIN article_categories c ON a.category_id = c.category_id
                WHERE ae.editor_id = ? AND a.author_id != ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id, $user_id]);
    }

    
    public function hasEditAccess($article_id, $user_id) {
        
        $sql = "SELECT * FROM articles WHERE article_id = ? AND author_id = ?";
        $isAuthor = $this->executeQuerySingle($sql, [$article_id, $user_id]);
        
        if ($isAuthor) {
            return true;
        }
        
        
        $sql = "SELECT * FROM article_editors WHERE article_id = ? AND editor_id = ?";
        $isEditor = $this->executeQuerySingle($sql, [$article_id, $user_id]);
        
        return $isEditor ? true : false;
    }
}
?>
