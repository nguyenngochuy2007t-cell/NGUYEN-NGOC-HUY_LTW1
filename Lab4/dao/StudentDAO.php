<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAO
{
    private mysqli $conn;
    private ?string $codeColumn = null;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    private function getCodeColumn(array $sampleRow = []): string
    {
        if ($this->codeColumn !== null) {
            return $this->codeColumn;
        }

        $known = ["id", "fullname", "fullName", "full_name", "phone", "gender", "created_at", "createdAt"];
        $columns = array_keys($sampleRow);

        if (!$columns) {
            $res = $this->conn->query("SHOW COLUMNS FROM students");
            while ($col = $res->fetch_assoc()) {
                $columns[] = $col["Field"];
            }
        }

        foreach (["student_code", "studentCode", "studentcode", "ma_sv", "masv", "code"] as $candidate) {
            if (in_array($candidate, $columns, true)) {
                return $this->codeColumn = $candidate;
            }
        }

        foreach ($columns as $col) {
            if (!in_array($col, $known, true)) {
                return $this->codeColumn = $col;
            }
        }

        throw new RuntimeException("Không tìm thấy cột mã sinh viên trong bảng students.");
    }

    private function mapRow(array $row): Student
    {
        $codeCol = $this->getCodeColumn($row);

        $student = new Student(
            (string)($row[$codeCol] ?? ""),
            (string)($row["fullname"] ?? $row["fullName"] ?? $row["full_name"] ?? ""),
            $row["phone"] ?? null,
            (string)($row["gender"] ?? "")
        );
        $student->id = isset($row["id"]) ? (int)$row["id"] : null;
        $student->createdAt = $row["created_at"] ?? $row["createdAt"] ?? null;

        return $student;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = $this->mapRow($row);
        }

        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Student $student): bool
    {
        $codeCol = $this->getCodeColumn();
        $sql = "INSERT INTO students(`{$codeCol}`, fullname, phone, gender) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender
        );

        try {
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                return false;
            }
            throw $e;
        }
    }

    public function update(Student $student): bool
    {
        $codeCol = $this->getCodeColumn();
        $sql = "UPDATE students SET `{$codeCol}`=?, fullname=?, phone=?, gender=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender,
            $student->id
        );

        try {
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                return false;
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
