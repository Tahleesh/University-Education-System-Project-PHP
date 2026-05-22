<?php
class StudentAnswer {
    private $conn;
    private $table = 'student_answers';

    public function __construct($db) {
        $this->conn = $db;
    }

    
    public function save($attempt_id, $question_id, $student_answer, $is_correct) {
        $query = "INSERT INTO " . $this->table . " 
                  SET attempt_id = :attempt_id, 
                      question_id = :question_id, 
                      student_answer = :student_answer, 
                      is_correct = :is_correct 
                  ON DUPLICATE KEY UPDATE 
                      student_answer = :student_answer, 
                      is_correct = :is_correct";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        $stmt->bindParam(':question_id', $question_id);
        $stmt->bindParam(':student_answer', $student_answer);
        $stmt->bindParam(':is_correct', $is_correct, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function getByAttempt($attempt_id) {
        $query = "SELECT sa.*, q.question_text, q.correct_answer, q.question_type 
                  FROM " . $this->table . " sa
                  JOIN questions q ON sa.question_id = q.id
                  WHERE sa.attempt_id = :attempt_id
                  ORDER BY sa.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   
    public function getAnswer($attempt_id, $question_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE attempt_id = :attempt_id 
                  AND question_id = :question_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        $stmt->bindParam(':question_id', $question_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   
    public function calculateScore($attempt_id) {
        $query = "SELECT COUNT(*) as correct_answers 
                  FROM " . $this->table . " 
                  WHERE attempt_id = :attempt_id 
                  AND is_correct = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['correct_answers'];
    }

   
    public function deleteByAttempt($attempt_id) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE attempt_id = :attempt_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        
        return $stmt->execute();
    }
}
?>