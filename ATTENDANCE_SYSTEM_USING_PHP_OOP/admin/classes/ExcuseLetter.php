<?php

class ExcuseLetter extends Database {

    public function submitExcuseLetter($student_id, $attendance_date, $reason) {
        $sql = "INSERT INTO excuse_letters (student_id, attendance_date, reason) VALUES (?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$student_id, $attendance_date, $reason]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function getExcuseLetterById($letter_id) {
        $sql = "SELECT el.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                FROM excuse_letters el 
                JOIN students s ON el.student_id = s.student_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE el.letter_id = ?";
        return $this->executeQuerySingle($sql, [$letter_id]);
    }

    public function getExcuseLettersByStudentId($student_id) {
        $sql = "SELECT * FROM excuse_letters WHERE student_id = ? ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$student_id]);
    }

    public function getExcuseLettersByStatus($status = null) {
        if ($status) {
            $sql = "SELECT el.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                    FROM excuse_letters el 
                    JOIN students s ON el.student_id = s.student_id 
                    JOIN courses c ON s.course_id = c.course_id 
                    WHERE el.status = ? 
                    ORDER BY el.created_at DESC";
            return $this->executeQuery($sql, [$status]);
        } else {
            $sql = "SELECT el.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                    FROM excuse_letters el 
                    JOIN students s ON el.student_id = s.student_id 
                    JOIN courses c ON s.course_id = c.course_id 
                    ORDER BY el.created_at DESC";
            return $this->executeQuery($sql);
        }
    }

    public function getExcuseLettersByCourse($course_id, $status = null) {
        $sql = "SELECT el.*, s.first_name, s.last_name, s.student_number, c.course_name, c.course_code 
                FROM excuse_letters el 
                JOIN students s ON el.student_id = s.student_id 
                JOIN courses c ON s.course_id = c.course_id 
                WHERE s.course_id = ?";
        
        $params = [$course_id];
        
        if ($status) {
            $sql .= " AND el.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY el.created_at DESC";
        
        return $this->executeQuery($sql, $params);
    }

    public function updateExcuseLetterStatus($letter_id, $status, $admin_remarks = '') {
        $sql = "UPDATE excuse_letters SET status = ?, admin_remarks = ? WHERE letter_id = ?";
        try {
            $this->executeNonQuery($sql, [$status, $admin_remarks, $letter_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function deleteExcuseLetter($letter_id) {
        $sql = "DELETE FROM excuse_letters WHERE letter_id = ?";
        try {
            $this->executeNonQuery($sql, [$letter_id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function hasExcuseLetterForDate($student_id, $attendance_date) {
        $sql = "SELECT COUNT(*) as count FROM excuse_letters WHERE student_id = ? AND attendance_date = ?";
        $count = $this->executeQuerySingle($sql, [$student_id, $attendance_date]);
        return $count['count'] > 0;
    }
}

?>
