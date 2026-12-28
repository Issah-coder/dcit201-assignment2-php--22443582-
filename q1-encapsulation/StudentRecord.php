
<?php
//NAME: Issah Issah Sani
//STUDENT ID: 22443582
//QUESTION 1
declare(strict_types=1);
class StudentRecord
{
    // 1. Properties and constructor property promotion
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must be exactly 8 digits."
            );
        }

        $this->setName($name);
    }

    // 2. Store course scores
    private array $scores = [];

    // 3. Set and get student name
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Name cannot be empty."
            );
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    // 4. Add course score
    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    // 5. Get score
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    // Get number of courses
    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    // Calculate average
    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    // 6. Get grade using match expression
    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}
?>