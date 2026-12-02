<?php
class Student
{
    // Properties
    public $studentId;
    public $fullName;
    public $gender;
    public $birthYear;
    public $scoreHtml;
    public $scoreCss;
    public $scorePhp;

    // Constructor
    public function __construct(
        $studentId,
        $fullName,
        $gender,
        $birthYear,
        $scoreHtml,
        $scoreCss,
        $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    // Methods
    public function getTotalScore()
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge()
    {
        return date("Y") - $this->birthYear;
    }

    public function getAverage()
    {
        return $this->getTotalScore() / 3;
    }

    public function getRank()
    {
        $avg = $this->getAverage();
        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        } else {
            return "Yếu";
        }
    }

    public function getScholarship()
    {
        $rank = $this->getRank();
        if ($rank == "Xuất sắc" || $rank == "Giỏi") {
            return "Có";
        }
        return "";
    }

    public function showInfo()
    {
        $rank = $this->getRank();
        $rowClass = "";
        
        // Tô màu dòng theo xếp loại (phần Làm thêm)
        switch ($rank) {
            case "Xuất sắc":
                $rowClass = "bg-success text-white";
                break;
            case "Giỏi":
                $rowClass = "bg-info text-dark";
                break;
            case "Khá":
                $rowClass = "bg-primary text-white";
                break;
            case "Trung bình":
                $rowClass = "bg-warning text-dark";
                break;
            case "Yếu":
                $rowClass = "bg-danger text-white";
                break;
        }

        echo "<tr class='$rowClass'>";
        echo "<td>{$this->studentId}</td>";
        echo "<td>{$this->fullName}</td>";
        echo "<td>{$this->gender}</td>";
        echo "<td class='text-center'>{$this->birthYear}</td>";
        echo "<td class='text-center'>{$this->getAge()}</td>";
        echo "<td class='text-center'>{$this->scoreHtml}</td>";
        echo "<td class='text-center'>{$this->scoreCss}</td>";
        echo "<td class='text-center'>{$this->scorePhp}</td>";
        echo "<td class='text-center fw-bold'>" . number_format($this->getTotalScore(), 1) . "</td>";
        echo "<td class='text-center fw-bold'>" . number_format($this->getAverage(), 2) . "</td>";
        echo "<td>{$rank}</td>";
        echo "<td class='text-center'>{$this->getScholarship()}</td>";
        echo "</tr>";
    }
}
?>