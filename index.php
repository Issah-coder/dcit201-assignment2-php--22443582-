<?php

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'functions.php';


require_once 'StudentRecord.php';

// Create student record
$student = new StudentRecord("12345678", "Issah Sani");

echo "STUDENT RECORD\n";
echo "-------------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "ADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 78.0));
var_dump($student->addScore("MATH 221", 69.0));
var_dump($student->addScore("STAT 201", 92.0));

// Test invalid score
echo "\nTESTING INVALID SCORE\n";

var_dump($student->addScore("DCIT 203", 105.0));

// Test duplicate course
echo "\nTESTING DUPLICATE COURSE\n";

var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\nTESTING BAD COURSE CODE\n";

var_dump($student->addScore("dcit201", 80.0));

// Display average and course count
echo "\nSTUDENT PERFORMANCE\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";

echo "Average score: " . $student->getAverage() . "\n";

// Display scores and grades
echo "\nCOURSE GRADES\n";

$courseCodes = [
    "DCIT 201",
    "DCIT 202",
    "MATH 221",
    "STAT 201"
];

foreach ($courseCodes as $course) {
    echo $course . " - Score: " .
         $student->getScore($course) .
         " - Grade: " .
         $student->getGrade($course) . "\n";
}

// Test course that does not exist
echo "\nNON-EXISTENT COURSE\n";

echo $student->getGrade("DCIT 301") . "\n";

// Test empty name
echo "\nTESTING EMPTY NAME\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test private scores property
echo "\nTESTING PRIVATE SCORES\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Test readonly studentId
echo "\nTESTING READONLY STUDENT ID\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Create food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-30"
);

$food2 = new FoodItem(
    "Milo 1kg",
    85.00,
    "FD-002",
    "2027-06-30"
);

// Create electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S24",
    6500.00,
    "SP-001",
    12,
    256
);

// Print summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------------\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry
echo "\nFOOD EXPIRY CHECK\n";

$today = "2026-12-28";

echo "Jasmine Rice: ";
var_dump($food1->isExpired($today));

echo "Milo: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "\nPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Test instanceof
echo "\nINHERITANCE TEST\n";

echo "Is Smartphone a Product? ";

var_dump($phone instanceof Product);

echo "Is Smartphone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Is Smartphone a SmartPhone? ";

var_dump($phone instanceof SmartPhone);

// Test parent class
echo "\nPARENT CLASS TEST\n";

echo "Immediate parent: " .
    get_parent_class($phone) . "\n";

echo "Is Product in inheritance hierarchy? ";

var_dump(is_subclass_of($phone, Product::class));

declare(strict_types=1);

// Include all files
require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(
    PaymentMethod $method,
    float $amount
): string {

    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return
        "Payment Method: " . $method->getName() . "\n" .
        "Amount: GHS " . number_format($amount, 2) . "\n" .
        "Fee: GHS " . number_format($fee, 2) . "\n" .
        "Total: GHS " . number_format($total, 2) . "\n";
}


// Create payment objects
$payments = [

    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567812345678"),

    new CashPayment(),

    new BankTransfer("GCB Bank")

];


// Test checkout
$amount = 200.00;

$totalFees = 0.0;

echo "CAMPUS SHOP CHECKOUT\n";
echo "========================\n\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount);

    echo "------------------------\n";

    $totalFees += $payment->getFee($amount);
}


// Display total fees
echo "\nTOTAL PAYMENT FEES\n";

echo "GHS " . number_format($totalFees, 2) . "\n";


// Test invalid mobile money number
echo "\nTESTING INVALID PHONE NUMBER\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

} catch (InvalidArgumentException $e) {

    echo "Rejected: " . $e->getMessage() . "\n";

}

declare(strict_types=1);

// Include all files
require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'functions.php';


// Create student score records
$students = [
    [
        "Student ID" => "12345678",
        "Name" => "Issah Sani",
        "Course" => "DCIT 201",
        "Score" => 85
    ],

    [
        "Student ID" => "23456789",
        "Name" => "Salamatu Issah",
        "Course" => "DCIT 202",
        "Score" => 78
    ],

    [
        "Student ID" => "34567890",
        "Name" => "Abdul Rahman",
        "Course" => "DCIT 203",
        "Score" => 92
    ]
];


// Create exporter objects
$csv = new CsvExporter(
    "Student Scores",
    "2026-12-28"
);

$markdown = new MarkdownExporter(
    "Student Scores",
    "2026-12-28"
);


// Export as CSV
echo "CSV REPORT\n";
echo "========================\n";

echo $csv->export($students);


// Export as Markdown
echo "\n\nMARKDOWN REPORT\n";
echo "========================\n";

echo $markdown->export($students);


// Save both reports
echo "\n\nSAVING REPORTS\n";
echo "========================\n";

$csvPath = saveReport(
    $csv,
    $students,
    "student_scores"
);

$markdownPath = saveReport(
    $markdown,
    $students,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " . $markdownPath . "\n";


// Test abstract class
echo "\nTESTING ABSTRACT CLASS\n";
echo "========================\n";

try {
    $report = new ReportExporter(
        "Student Scores",
        "2026-12-28"
    );

} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}



?>
// Your testing code goes here
