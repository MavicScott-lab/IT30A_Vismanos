<?php
// Database Connection
$host = 'localhost';
$db = 'it30a_lab_db';
$user ='root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host; dbname=$db; charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
];

try{
    $pdo = new PDO($dsn,$user,$pass,$options);
}catch(PDOException $e){
    die("Database connection failed" . $e->getMessage());
}

// Session
session_start();

// Determin current section
$section = $_GET['section'] ?? 'students';

// CRUD Operations
$action = $_GET['action'] ?? '';

//-----------------------------------------------------------
// Students
//-----------------------------------------------------------

// Fetch students
if($section === 'students'){
    $stmt = $pdo->query("
        SELECT * 
        FROM students
        ORDER by student_id DESC
    ");

    $students = $stmt->fetchAll();
}

// Create Student
if($section==='students' && $action==='create'){

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $firstName = trim($_POST['student_first_name'] ?? '');
        $lastName = trim($_POST['student_last_name'] ?? '');
        $course = trim($_POST['student_course'] ?? '');

        if($firstName !== '' && $lastName !=='' && $course!==''){

            $sql=("
                INSERT INTO students (
                    student_first_name,
                    student_last_name,
                    student_course
                )
                VALUES (?,?,?)
            ");

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $firstName,
                $lastName,
                $course
            ]);

            //$_SESSION['alert'] = 'Student Saved Successfully';

            header("Location: index.php?section=students");
            exit;

        }
    }

}

// Update Student
if($section==='students'&& $action==='update'){
    
    $studentId = (int) ($_GET['id'] ?? 0);

    // Retrieve Student Information
    $stmt =  $pdo->prepare("
        SELECT *
        FROM students
        WHERE student_id =? 
        ");