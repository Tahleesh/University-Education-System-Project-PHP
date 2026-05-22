<?php
class Question {
    private $conn;
    private $table = 'questions';

    public function __construct($db) {
        $this->conn = $db;
    }

   
    public function add($exercise_id, $question_text, $question_type, $options_count, $correct_answer) {
        $query = "INSERT INTO " . $this->table . " 
                  SET exercise_id = :exercise_id, 
                      question_text = :question_text, 
                      question_type = :question_type, 
                      options_count = :options_count, 
                      correct_answer = :correct_answer";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':exercise_id', $exercise_id);
        $stmt->bindParam(':question_text', $question_text);
        $stmt->bindParam(':question_type', $question_type);
        $stmt->bindParam(':options_count', $options_count);
        $stmt->bindParam(':correct_answer', $correct_answer);
        
        return $stmt->execute() ? $this->conn->lastInsertId() : false;
    }

  
    public function getByExercise($exercise_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE exercise_id = :exercise_id 
                  ORDER BY id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':exercise_id', $exercise_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

 
    public function update($id, $question_text, $correct_answer) {
        $query = "UPDATE " . $this->table . " 
                  SET question_text = :question_text, 
                      correct_answer = :correct_answer 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':question_text', $question_text);
        $stmt->bindParam(':correct_answer', $correct_answer);
        
        return $stmt->execute();
    }

    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    
    public function deleteByExercise($exercise_id) {
        $query = "DELETE FROM " . $this->table . " WHERE exercise_id = :exercise_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':exercise_id', $exercise_id);
        
        return $stmt->execute();
    }

 
    public function countByExercise($exercise_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE exercise_id = :exercise_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':exercise_id', $exercise_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>