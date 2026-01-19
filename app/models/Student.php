<?php

class Student {
    private $db;

    // Dependency Injection
    public function __construct($db) {
        $this->db = $db;
    }

    public function all() {
        $stmt = $this->db->prepare("SELECT * FROM students");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($first_name, $last_name, $grade_level) {
        $stmt = $this->db->prepare(
            "INSERT INTO students (first_name, last_name, grade_level) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $first_name, $last_name, $grade_level);
        return $stmt->execute();
    }

    public function update($id, $first_name, $last_name, $grade_level) {
        $stmt = $this->db->prepare(
            "UPDATE students SET first_name=?, last_name=?, grade_level=? WHERE student_id=?"
        );
        $stmt->bind_param("ssii", $first_name, $last_name, $grade_level, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE student_id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
