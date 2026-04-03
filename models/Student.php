<?php
require_once __DIR__ . '/../config/Database.php';

class Student {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    private function capitalizeName($name) {
        return ucwords(strtolower(trim($name)));
    }

    public function create($name, $email, $course) {
        $name = $this->capitalizeName($name);
        $stmt = $this->conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $course);
        if ($stmt->execute()) {
            return ["success" => true, "id" => $this->conn->insert_id];
        }
        return ["success" => false, "error" => $this->conn->error];
    }

    public function getAll($page = 1, $limit = 10, $search = "") {
        $offset = ($page - 1) * $limit;
        
        if ($search) {
            $searchTerm = "%$search%";
            $total = $this->conn->query("SELECT COUNT(*) as c FROM students WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR course LIKE '%$search%'")->fetch_assoc()['c'];
            $stmt = $this->conn->prepare("SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY id ASC LIMIT ? OFFSET ?");
            $stmt->bind_param("sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
        } else {
            $total = $this->conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
            $stmt = $this->conn->prepare("SELECT * FROM students ORDER BY id ASC LIMIT ? OFFSET ?");
            $stmt->bind_param("ii", $limit, $offset);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        return [
            "success" => true,
            "data" => $students,
            "total" => $total,
            "page" => $page,
            "limit" => $limit,
            "total_pages" => ceil($total / $limit)
        ];
    }

    public function update($id, $name, $email, $course) {
        $name = $this->capitalizeName($name);
        $stmt = $this->conn->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $course, $id);
        if ($stmt->execute()) {
            return ["success" => true];
        }
        return ["success" => false, "error" => $this->conn->error];
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            return ["success" => true];
        }
        return ["success" => false, "error" => $this->conn->error];
    }

    public function importCSV($file) {
        $errors = [];
        $success = 0;
        $handle = fopen($file, "r");
        $rowNumber = 0;
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $rowNumber++;
            if ($rowNumber == 1) continue;
            
            $name = trim($data[0]);
            $email = trim($data[1]);
            $course = trim($data[2]);
            
            if (empty($name) || empty($email) || empty($course)) {
                $errors[] = "Row $rowNumber: Missing fields";
                continue;
            }
            
            $result = $this->create($name, $email, $course);
            if ($result['success']) {
                $success++;
            } else {
                $errors[] = "Row $rowNumber: " . $result['error'];
            }
        }
        fclose($handle);
        return ["success" => true, "imported" => $success, "errors" => $errors];
    }
}
?>