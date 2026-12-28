<?php
//NAME: Issah Issah Sani
//STUDENT ID: 22443582
//QUESTION 4
declare(strict_types=1);


// 1. Interface
interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}


// 2. Trait
trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}


// 3. Abstract class
abstract class ReportExporter implements Exportable {
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date) {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string {
        return "\nTotal records: " . $count . "\n" .
               $this->stamp($this->date);
    }

    // 4. Final export method
    final public function export(array $rows): string {

        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}


// 5. CSV Exporter
class CsvExporter extends ReportExporter {

    protected function formatHeader(array $columns): string {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string {
        return implode(",", $row);
    }

    public function getFileExtension(): string {
        return "csv";
    }
}


// 6. Markdown Exporter
class MarkdownExporter extends ReportExporter {

    protected function formatHeader(array $columns): string {

        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| " .
                   implode(" | ", array_fill(0, count($columns), "---")) .
                   " |";

        return $header;
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string {
        return "md";
    }
}


// 7. Save report function
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $filepath = "output/" . $basename . "." .
                $e->getFileExtension();

    file_put_contents($filepath, $e->export($rows));

    return $filepath;
}


// TESTING

$students = [
    ["Name" => "Issah", "Score" => 85],
    ["Name" => "Salamatu", "Score" => 90],
    ["Name" => "Abdul", "Score" => 78]
];

$csv = new CsvExporter("Student Scores", "2026-12-28");

$markdown = new MarkdownExporter(
    "Student Scores",
    "2026-12-28"
);

echo saveReport($csv, $students, "students_csv");

echo "\n";

echo saveReport($markdown, $students, "students_markdown");

?>