<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // 1. Lấy tất cả sinh viên
    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"] ?? null;
            $students[] = $student;
        }
        return $students;
    }

    // 2. Lấy sinh viên theo ID
    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"] ?? null;
            return $student;
        }
        return null;
    }

    // 3. Tìm kiếm sinh viên theo họ tên
    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"] ?? null;
            $students[] = $student;
        }
        return $students;
    }

    // 4. Thêm sinh viên mới
    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender) 
                VALUES (:studentcode, :fullname, :phone, :gender)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':studentcode' => $student->studentCode,
            ':fullname'    => $student->fullName,
            ':phone'       => $student->phone,
            ':gender'      => $student->gender
        ]);
    }

    // 5. Cập nhật thông tin sinh viên
    public function update(Student $student): bool
    {
        $sql = "UPDATE students 
                SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':studentcode' => $student->studentCode,
            ':fullname'    => $student->fullName,
            ':phone'       => $student->phone,
            ':gender'      => $student->gender,
            ':id'          => $student->id
        ]);
    }

    // 6. Xóa sinh viên theo ID
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
